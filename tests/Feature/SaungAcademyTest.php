<?php

namespace Tests\Feature;

use App\Models\Attendance;
use App\Models\ClassSession;
use App\Models\Course;
use App\Models\Enrollment;
use App\Models\Guardian;
use App\Models\IdCard;
use App\Models\Mentor;
use App\Models\Notification;
use App\Models\Student;
use App\Models\Subject;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Str;
use Tests\TestCase;

class SaungAcademyTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);
    }

    public function test_unified_login_redirects_each_role_to_their_dashboard(): void
    {
        $this->post('/login', [
            'email' => 'admin@saungacademy.test',
            'password' => 'password',
        ])->assertRedirect(route('admin.dashboard'));

        $this->post('/logout')->assertRedirect(route('login'));

        $this->post('/login', [
            'email' => 'mentor@saungacademy.test',
            'password' => 'password',
        ])->assertRedirect(route('mentor.dashboard'));

        $this->post('/logout')->assertRedirect(route('login'));

        $this->post('/login', [
            'email' => 'ortu@saungacademy.test',
            'password' => 'password',
        ])->assertRedirect(route('parent.dashboard'));
    }

    public function test_role_middleware_blocks_unauthorized_routes(): void
    {
        $mentor = User::where('email', 'mentor@saungacademy.test')->firstOrFail();
        $parent = User::where('email', 'ortu@saungacademy.test')->firstOrFail();

        $this->actingAs($mentor)
            ->get(route('admin.dashboard'))
            ->assertRedirect(route('mentor.dashboard'));

        $this->actingAs($parent)
            ->get(route('scanner.index'))
            ->assertRedirect(route('parent.dashboard'));
    }

    public function test_admin_can_create_student_auto_generate_id_card_reissue_and_print_svg_card(): void
    {
        $admin = User::where('email', 'admin@saungacademy.test')->firstOrFail();
        $guardian = Guardian::firstOrFail();

        $response = $this->actingAs($admin)->post(route('admin.students.store'), [
            'nis' => '2026999',
            'full_name' => 'Siti Aisyah',
            'nickname' => 'Aisyah',
            'education_level' => 'SD',
            'grade' => '6',
            'status' => 'active',
            'guardian_ids' => [$guardian->id],
            'primary_guardian_id' => $guardian->id,
        ]);

        $response->assertRedirect(route('admin.students.index'));

        $student = Student::where('nis', '2026999')->firstOrFail();
        $firstCard = $student->activeIdCard;
        $this->assertNotNull($firstCard);
        $this->assertTrue(Str::isUuid($firstCard->qr_code));

        // Print ID card returns SVG QR code
        $this->actingAs($admin)
            ->get(route('admin.students.print-card', $student))
            ->assertOk()
            ->assertSee('<svg', false)
            ->assertSee($student->full_name)
            ->assertSee($firstCard->qr_code);

        // Reissue card marks old as lost and creates new active card
        $this->actingAs($admin)
            ->post(route('admin.students.reissue-card', $student), ['reason' => 'lost'])
            ->assertRedirect();

        $this->assertEquals('lost', $firstCard->fresh()->status);
        $newCard = $student->fresh()->activeIdCard;
        $this->assertNotNull($newCard);
        $this->assertNotEquals($firstCard->id, $newCard->id);
    }

    public function test_qr_scanner_check_in_and_check_out_flow_with_notifications(): void
    {
        $admin = User::where('email', 'admin@saungacademy.test')->firstOrFail();

        // Nabila (student2) is enrolled in English Conversation (session2 = scheduled today)
        $nabila = Student::where('nis', '2026002')->firstOrFail();
        $nabilaCard = $nabila->activeIdCard;
        $nabila->load('guardians');

        // 1. Invalid QR fails
        $this->actingAs($admin)
            ->postJson(route('scanner.scan'), [
                'code' => Str::uuid()->toString(),
                'mode' => 'check_in',
                'scan_method' => 'qr_camera',
            ])
            ->assertStatus(404)
            ->assertJsonPath('status', 'error');

        // 2. Check-In via QR Code succeeds and notifies all guardians
        $checkInRes = $this->actingAs($admin)
            ->postJson(route('scanner.scan'), [
                'code' => $nabilaCard->qr_code,
                'mode' => 'check_in',
                'scan_method' => 'qr_camera',
            ]);

        $checkInRes->assertOk()
            ->assertJsonPath('status', 'success')
            ->assertJsonPath('mode', 'check_in')
            ->assertJsonPath('student.nis', '2026002')
            ->assertJsonPath('notified_count', $nabila->guardians->count());

        $this->assertDatabaseHas('notifications', [
            'student_id' => $nabila->id,
            'type' => 'check_in',
        ]);

        // 3. Check-Out via manual NIS works cleanly (and verifies non-UUID NIS doesn't crash)
        $checkOutRes = $this->actingAs($admin)
            ->postJson(route('scanner.scan'), [
                'code' => '2026002',
                'mode' => 'check_out',
                'scan_method' => 'manual',
            ]);

        $checkOutRes->assertOk()
            ->assertJsonPath('status', 'success')
            ->assertJsonPath('mode', 'check_out')
            ->assertJsonPath('notified_count', $nabila->guardians->count());

        $this->assertDatabaseHas('notifications', [
            'student_id' => $nabila->id,
            'type' => 'check_out',
        ]);
    }

    public function test_qr_scanner_prompts_session_selection_when_student_has_multiple_sessions_today(): void
    {
        $admin = User::where('email', 'admin@saungacademy.test')->firstOrFail();
        $fauzan = Student::where('nis', '2026001')->firstOrFail();
        $course2 = Course::where('name', 'English Conversation SMP')->firstOrFail();

        // Enroll Fauzan in course2 as well so he has 2 sessions today
        Enrollment::create([
            'student_id' => $fauzan->id,
            'course_id' => $course2->id,
            'enrolled_at' => now(),
            'status' => 'active',
        ]);

        $res = $this->actingAs($admin)
            ->postJson(route('scanner.scan'), [
                'code' => $fauzan->activeIdCard->qr_code,
                'mode' => 'check_in',
                'scan_method' => 'qr_camera',
            ]);

        $res->assertOk()
            ->assertJsonPath('status', 'select_session');
        $this->assertCount(2, $res->json('sessions'));
    }

    public function test_mentor_dashboard_manual_attendance_and_complete_session(): void
    {
        $mentorUser = User::where('email', 'mentor@saungacademy.test')->firstOrFail();
        $nabila = Student::where('nis', '2026002')->firstOrFail();
        $session2 = ClassSession::whereHas('course', fn ($q) => $q->where('name', 'English Conversation SMP'))->firstOrFail();

        $this->actingAs($mentorUser)
            ->get(route('mentor.dashboard'))
            ->assertOk()
            ->assertSee('Matematika SD Kelas 5')
            ->assertSee('English Conversation SMP');

        // Start session 2
        $this->actingAs($mentorUser)
            ->post(route('mentor.sessions.start', $session2))
            ->assertRedirect();

        $this->assertEquals('ongoing', $session2->fresh()->status);

        // Manual check-in for Nabila
        $this->actingAs($mentorUser)
            ->post(route('mentor.sessions.manual-attendance', $session2), [
                'student_id' => $nabila->id,
                'action' => 'check_in',
            ])
            ->assertRedirect();

        $att = Attendance::where('student_id', $nabila->id)
            ->where('class_session_id', $session2->id)
            ->firstOrFail();
        $this->assertNotNull($att->check_in_at);
        $this->assertNull($att->check_out_at);

        // Complete session -> auto checks out Nabila & sends pickup notification
        $this->actingAs($mentorUser)
            ->post(route('mentor.sessions.complete', $session2))
            ->assertRedirect();

        $this->assertEquals('completed', $session2->fresh()->status);
        $this->assertNotNull($att->fresh()->check_out_at);

        $pickupNotif = Notification::where('student_id', $nabila->id)
            ->where('class_session_id', $session2->id)
            ->where('type', 'check_out')
            ->first();

        $this->assertNotNull($pickupNotif);
        $this->assertStringContainsString('siap dijemput', $pickupNotif->message);
    }

    public function test_all_admin_crud_pages_and_scanner_render_successfully(): void
    {
        $admin = User::where('email', 'admin@saungacademy.test')->firstOrFail();
        $student = Student::firstOrFail();
        $guardian = Guardian::firstOrFail();
        $subject = Subject::firstOrFail();
        $course = Course::firstOrFail();
        $session = ClassSession::firstOrFail();

        $this->actingAs($admin)->get(route('admin.dashboard'))->assertOk();
        $this->actingAs($admin)->get(route('scanner.index'))->assertOk();
        $this->actingAs($admin)->get(route('admin.students.index', ['search' => 'Fauzan']))->assertOk();
        $this->actingAs($admin)->get(route('admin.students.create'))->assertOk();
        $this->actingAs($admin)->get(route('admin.students.edit', $student))->assertOk();
        $this->actingAs($admin)->get(route('admin.guardians.index', ['search' => 'Hendra']))->assertOk();
        $this->actingAs($admin)->get(route('admin.guardians.create'))->assertOk();
        $this->actingAs($admin)->get(route('admin.guardians.edit', $guardian))->assertOk();
        $this->actingAs($admin)->get(route('admin.subjects.index'))->assertOk();
        $this->actingAs($admin)->get(route('admin.subjects.create'))->assertOk();
        $this->actingAs($admin)->get(route('admin.subjects.edit', $subject))->assertOk();
        $this->actingAs($admin)->get(route('admin.courses.index'))->assertOk();
        $this->actingAs($admin)->get(route('admin.courses.create'))->assertOk();
        $this->actingAs($admin)->get(route('admin.courses.edit', $course))->assertOk();
        $this->actingAs($admin)->get(route('admin.enrollments.index'))->assertOk();
        $this->actingAs($admin)->get(route('admin.class-sessions.index'))->assertOk();
        $this->actingAs($admin)->get(route('admin.class-sessions.create'))->assertOk();
        $this->actingAs($admin)->get(route('admin.class-sessions.edit', $session))->assertOk();

        // Admin can also create a guardian, subject, course, and class session
        $this->actingAs($admin)->post(route('admin.guardians.store'), [
            'full_name' => 'Dewi Sartika',
            'email' => 'dewi@saungacademy.test',
            'password' => 'password',
            'phone' => '081999888777',
            'relationship' => 'Ibu',
            'student_ids' => [$student->id],
            'is_primary' => '1',
        ])->assertRedirect(route('admin.guardians.index'));

        $this->assertDatabaseHas('users', ['email' => 'dewi@saungacademy.test', 'role' => 'parent']);

        $this->actingAs($admin)->post(route('admin.subjects.store'), [
            'name' => 'IPA Terpadu',
            'description' => 'Sains untuk SD & SMP',
        ])->assertRedirect(route('admin.subjects.index'));

        $newSubject = Subject::where('name', 'IPA Terpadu')->firstOrFail();
        $mentor = Mentor::firstOrFail();

        $this->actingAs($admin)->post(route('admin.courses.store'), [
            'subject_id' => $newSubject->id,
            'mentor_id' => $mentor->id,
            'name' => 'Sains Eksperimen SD',
            'education_level' => 'SD',
            'price' => 55000,
            'total_sessions' => 10,
            'schedule_info' => 'Minggu, 10:00 - 11:30',
            'is_active' => '1',
        ])->assertRedirect(route('admin.courses.index'));

        $newCourse = Course::where('name', 'Sains Eksperimen SD')->firstOrFail();

        $this->actingAs($admin)->post(route('admin.class-sessions.store'), [
            'course_id' => $newCourse->id,
            'mentor_id' => $mentor->id,
            'session_date' => now()->toDateString(),
            'start_time' => '10:00',
            'end_time' => '11:30',
            'topic' => 'Percobaan Energi',
            'status' => 'scheduled',
        ])->assertRedirect(route('admin.class-sessions.index'));
    }

    public function test_parent_dashboard_live_status_states_and_notification_actions(): void
    {
        $parentUser = User::where('email', 'ortu@saungacademy.test')->firstOrFail();
        $parentUser2 = User::where('email', 'ortu2@saungacademy.test')->firstOrFail();

        // ortu@saungacademy.test is guardian of Fauzan (checked in today -> active_learning) and Nabila (not checked in -> idle)
        $this->actingAs($parentUser)
            ->get(route('parent.dashboard'))
            ->assertOk()
            ->assertSee('Saung Academy');

        $liveRes = $this->actingAs($parentUser)
            ->getJson(route('parent.live-status'))
            ->assertOk();

        $students = collect($liveRes->json('students'));
        $fauzanData = $students->firstWhere('nis', '2026001');
        $nabilaData = $students->firstWhere('nis', '2026002');

        $this->assertEquals('active_learning', $fauzanData['live_status']['state']);
        $this->assertEquals('green', $fauzanData['live_status']['color']);
        $this->assertEquals('idle', $nabilaData['live_status']['state']);
        $this->assertEquals('gray', $nabilaData['live_status']['color']);
        $this->assertNotNull($nabilaData['live_status']['next_schedule']);

        // Check out Fauzan -> live status becomes ready_for_pickup (blue)
        $admin = User::where('email', 'admin@saungacademy.test')->firstOrFail();
        $this->actingAs($admin)
            ->postJson(route('scanner.scan'), [
                'code' => $fauzanData['qr_code'],
                'mode' => 'check_out',
                'scan_method' => 'qr_camera',
            ])
            ->assertOk();

        $liveAfterCheckout = $this->actingAs($parentUser)
            ->getJson(route('parent.live-status'))
            ->assertOk();

        $fauzanAfter = collect($liveAfterCheckout->json('students'))->firstWhere('nis', '2026001');
        $this->assertEquals('ready_for_pickup', $fauzanAfter['live_status']['state']);
        $this->assertEquals('blue', $fauzanAfter['live_status']['color']);

        // Notification read + authorization check
        $unreadNotif = Notification::where('guardian_id', $parentUser->guardian->id)
            ->where('is_read', false)
            ->firstOrFail();

        // Another parent cannot mark someone else's notification read
        $this->actingAs($parentUser2)
            ->postJson(route('parent.notifications.read', $unreadNotif))
            ->assertStatus(403);

        // Owning parent can mark single notification read and mark all read
        $this->actingAs($parentUser)
            ->postJson(route('parent.notifications.read', $unreadNotif))
            ->assertOk()
            ->assertJsonPath('success', true);

        $this->assertTrue($unreadNotif->fresh()->is_read);

        $this->actingAs($parentUser)
            ->postJson(route('parent.notifications.read-all'))
            ->assertOk()
            ->assertJsonPath('unread_count', 0);
    }

    public function test_public_qr_check_page_displays_summary_with_privacy_and_scanner_accepts_qr_url(): void
    {
        $fauzan = Student::where('nis', '2026001')->firstOrFail();
        $card = $fauzan->activeIdCard;

        // Public route accessible without login, hides phone/full NIS
        $res = $this->get(route('public.check-student', $card->qr_code));
        $res->assertOk()
            ->assertSee('Sedang Aktif Belajar')
            ->assertDontSee('2026001')
            ->assertDontSee('081400000001');

        // Invalid UUID handled gracefully without PostgreSQL error
        $this->get('/cek-siswa/not-a-uuid')
            ->assertOk()
            ->assertSee('QR Code Tidak Dikenali');

        // ScannerController also accepts the full /cek-siswa/{uuid} URL payload
        $admin = User::where('email', 'admin@saungacademy.test')->firstOrFail();
        $nabila = Student::where('nis', '2026002')->firstOrFail();
        $nabilaUrl = route('public.check-student', $nabila->activeIdCard->qr_code);

        $this->actingAs($admin)
            ->postJson(route('scanner.scan'), [
                'code' => $nabilaUrl,
                'mode' => 'check_in',
                'scan_method' => 'qr_camera',
            ])
            ->assertOk()
            ->assertJsonPath('status', 'success')
            ->assertJsonPath('student.nis', '2026002');
    }

    public function test_landing_page_renders_active_courses_and_switches_navbar_cta_when_authenticated(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertSee('Saung Academy')
            ->assertSee('Matematika SD Kelas 5')
            ->assertSee('English Conversation SMP')
            ->assertSee('Web Development SMK')
            ->assertSee('Masuk (Login)');

        $parent = User::where('email', 'ortu@saungacademy.test')->firstOrFail();

        $this->actingAs($parent)
            ->get('/')
            ->assertOk()
            ->assertSee('Ke Dashboard')
            ->assertSee(route('parent.dashboard'));
    }
}
