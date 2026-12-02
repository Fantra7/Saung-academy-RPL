<?php

namespace Tests\Feature;

use App\Models\Course;
use App\Models\Enrollment;
use App\Models\Guardian;
use App\Models\IdCard;
use App\Models\Mentor;
use App\Models\Student;
use App\Models\Subject;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Str;
use Tests\TestCase;

class SelfServiceRegistrationTest extends TestCase
{
    use RefreshDatabase;

    public function test_new_student_registration_creates_a_qr_card_enrollment_and_parent_contact(): void
    {
        $course = $this->createCourse();

        $this->post(route('register'), [
            'role' => 'student',
            'name' => 'Nadia Putri',
            'email' => 'nadia@example.test',
            'phone' => '081234567890',
            'education_level' => 'SD',
            'school_name' => 'SD Harapan',
            'course_id' => $course->id,
            'parent_name' => 'Budi Putra',
            'parent_phone' => '081298765432',
            'password' => 'rahasia123',
            'password_confirmation' => 'rahasia123',
        ])->assertRedirect(route('student.dashboard'))
            ->assertSessionHas('success');

        $user = User::where('email', 'nadia@example.test')->firstOrFail();
        $this->assertAuthenticatedAs($user);
        $this->assertSame('student', $user->role);

        $student = Student::where('user_id', $user->id)->firstOrFail();
        $this->assertSame('Nadia Putri', $student->full_name);
        $this->assertSame('SD Harapan', $student->school_name);
        $this->assertMatchesRegularExpression('/^SA\d{8}$/', $student->nis);
        $this->assertSame(1, IdCard::where('student_id', $student->id)->where('status', 'active')->count());
        $this->assertTrue(Str::isUuid($student->activeIdCard->qr_code));
        $this->assertTrue(Enrollment::where('student_id', $student->id)->where('course_id', $course->id)->exists());

        $guardian = Guardian::where('full_name', 'Budi Putra')->firstOrFail();
        $this->assertNull($guardian->user_id);
        $this->assertTrue($student->guardians()->whereKey($guardian->id)->exists());
    }

    public function test_parent_registration_can_link_to_a_student_by_nis(): void
    {
        $studentUser = User::create([
            'name' => 'Dimas',
            'email' => 'dimas@example.test',
            'password' => 'rahasia123',
            'role' => 'student',
        ]);
        $student = Student::create([
            'user_id' => $studentUser->id,
            'nis' => 'SA20261234',
            'full_name' => 'Dimas',
            'education_level' => 'SMP',
            'school_name' => 'SMP Harapan',
            'status' => 'active',
        ]);

        $this->post(route('register'), [
            'role' => 'parent',
            'name' => 'Sari Putri',
            'email' => 'sari@example.test',
            'phone' => '081211122233',
            'relationship' => 'Ibu',
            'student_nis' => $student->nis,
            'password' => 'rahasia123',
            'password_confirmation' => 'rahasia123',
        ])->assertRedirect(route('parent.dashboard'));

        $parent = User::where('email', 'sari@example.test')->firstOrFail();
        $this->assertAuthenticatedAs($parent);
        $guardian = Guardian::where('user_id', $parent->id)->firstOrFail();
        $this->assertSame('Ibu', $guardian->relationship);
        $this->assertTrue($student->guardians()->whereKey($guardian->id)->exists());
    }

    public function test_mentor_registration_creates_a_mentor_profile(): void
    {
        $this->post(route('register'), [
            'role' => 'mentor',
            'name' => 'Rina Guru',
            'email' => 'rina@example.test',
            'phone' => '081233344455',
            'specialization' => 'Matematika',
            'education' => 'S1 Pendidikan Matematika',
            'password' => 'rahasia123',
            'password_confirmation' => 'rahasia123',
        ])->assertRedirect(route('mentor.dashboard'));

        $mentorUser = User::where('email', 'rina@example.test')->firstOrFail();
        $this->assertAuthenticatedAs($mentorUser);
        $this->assertSame('mentor', $mentorUser->role);
        $this->assertSame('Matematika', Mentor::where('user_id', $mentorUser->id)->value('specialty'));
        $this->assertSame('S1 Pendidikan Matematika', Mentor::where('user_id', $mentorUser->id)->value('education'));
    }

    public function test_admin_role_is_rejected_by_public_registration(): void
    {
        $this->from(route('register'))->post(route('register'), [
            'role' => 'admin',
            'name' => 'Calon Admin',
            'email' => 'admin@example.test',
            'phone' => '081200000000',
            'password' => 'rahasia123',
            'password_confirmation' => 'rahasia123',
        ])->assertRedirect(route('register'))
            ->assertSessionHasErrors('role');

        $this->assertDatabaseMissing('users', ['email' => 'admin@example.test']);
    }

    private function createCourse(): Course
    {
        $mentorUser = User::create([
            'name' => 'Mentor',
            'email' => 'mentor-course@example.test',
            'password' => 'rahasia123',
            'role' => 'mentor',
        ]);
        $mentor = Mentor::create([
            'user_id' => $mentorUser->id,
            'full_name' => 'Mentor',
            'specialty' => 'Matematika',
            'phone' => '081200000001',
        ]);
        $subject = Subject::create(['name' => 'Matematika']);

        return Course::create([
            'subject_id' => $subject->id,
            'mentor_id' => $mentor->id,
            'name' => 'Matematika SD',
            'education_level' => 'SD',
            'is_active' => true,
        ]);
    }
}
