<?php

namespace Database\Seeders;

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
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // ═══════════════════════════════════════════════════════
        // 1. USERS
        // ═══════════════════════════════════════════════════════

        // Admin
        $adminUser = User::create([
            'name'              => 'Admin Saung',
            'email'             => 'admin@saungacademy.test',
            'email_verified_at' => now(),
            'password'          => 'password',
            'role'              => 'admin',
            'phone'             => '081200000001',
        ]);

        // Mentors
        $mentorUser1 = User::create([
            'name'              => 'Pak Budi Santoso',
            'email'             => 'mentor@saungacademy.test',
            'email_verified_at' => now(),
            'password'          => 'password',
            'role'              => 'mentor',
            'phone'             => '081300000001',
        ]);

        $mentorUser2 = User::create([
            'name'              => 'Bu Siti Rahma',
            'email'             => 'mentor2@saungacademy.test',
            'email_verified_at' => now(),
            'password'          => 'password',
            'role'              => 'mentor',
            'phone'             => '081300000002',
        ]);

        // Parents
        $parentUser1 = User::create([
            'name'              => 'Hendra Wijaya',
            'email'             => 'ortu@saungacademy.test',
            'email_verified_at' => now(),
            'password'          => 'password',
            'role'              => 'parent',
            'phone'             => '081400000001',
        ]);

        $parentUser2 = User::create([
            'name'              => 'Rina Marlina',
            'email'             => 'ortu2@saungacademy.test',
            'email_verified_at' => now(),
            'password'          => 'password',
            'role'              => 'parent',
            'phone'             => '081400000002',
        ]);

        // ═══════════════════════════════════════════════════════
        // 2. MENTORS
        // ═══════════════════════════════════════════════════════

        $mentor1 = Mentor::create([
            'user_id'   => $mentorUser1->id,
            'full_name' => 'Budi Santoso, S.Pd.',
            'specialty' => 'Matematika & Logika',
            'phone'     => '081300000001',
            'bio'       => 'Pengajar Matematika berpengalaman 10 tahun, spesialis olimpiade.',
        ]);

        $mentor2 = Mentor::create([
            'user_id'   => $mentorUser2->id,
            'full_name' => 'Siti Rahma, S.Kom.',
            'specialty' => 'Komputer & Coding',
            'phone'     => '081300000002',
            'bio'       => 'Software Engineer dan pengajar coding untuk anak-anak dan remaja.',
        ]);

        // ═══════════════════════════════════════════════════════
        // 3. GUARDIANS
        // ═══════════════════════════════════════════════════════

        $guardian1 = Guardian::create([
            'user_id'      => $parentUser1->id,
            'full_name'    => 'Hendra Wijaya',
            'phone'        => '081400000001',
            'relationship' => 'Ayah',
        ]);

        $guardian2 = Guardian::create([
            'user_id'      => $parentUser2->id,
            'full_name'    => 'Rina Marlina',
            'phone'        => '081400000002',
            'relationship' => 'Ibu',
        ]);

        // ═══════════════════════════════════════════════════════
        // 4. STUDENTS (SD, SMP, SMK)
        // ═══════════════════════════════════════════════════════

        $student1 = Student::create([
            'nis'             => '2026001',
            'full_name'       => 'Ahmad Fauzan Wijaya',
            'nickname'        => 'Fauzan',
            'education_level' => 'SD',
            'grade'           => '5',
            'status'          => 'active',
        ]);

        $student2 = Student::create([
            'nis'             => '2026002',
            'full_name'       => 'Nabila Putri Wijaya',
            'nickname'        => 'Nabila',
            'education_level' => 'SMP',
            'grade'           => '8',
            'status'          => 'active',
        ]);

        $student3 = Student::create([
            'nis'             => '2026003',
            'full_name'       => 'Rizky Aditya Pratama',
            'nickname'        => 'Rizky',
            'education_level' => 'SMA/SMK',
            'grade'           => '11',
            'status'          => 'active',
        ]);

        // ═══════════════════════════════════════════════════════
        // 5. STUDENT ↔ GUARDIAN (Pivot)
        // ═══════════════════════════════════════════════════════

        // Guardian 1 (Ayah) → anak 1 & 2 (saudara kandung)
        $guardian1->students()->attach($student1->id, ['is_primary' => true]);
        $guardian1->students()->attach($student2->id, ['is_primary' => true]);

        // Guardian 2 (Ibu) → anak 2 & 3
        $guardian2->students()->attach($student2->id, ['is_primary' => false]);
        $guardian2->students()->attach($student3->id, ['is_primary' => true]);

        // ═══════════════════════════════════════════════════════
        // 6. ID CARDS (QR Code)
        // ═══════════════════════════════════════════════════════

        $idCard1 = IdCard::create([
            'student_id' => $student1->id,
            'qr_code'    => Str::uuid()->toString(),
            'status'     => 'active',
            'issued_at'  => now()->subMonths(3),
        ]);

        $idCard2 = IdCard::create([
            'student_id' => $student2->id,
            'qr_code'    => Str::uuid()->toString(),
            'status'     => 'active',
            'issued_at'  => now()->subMonths(2),
        ]);

        $idCard3 = IdCard::create([
            'student_id' => $student3->id,
            'qr_code'    => Str::uuid()->toString(),
            'status'     => 'active',
            'issued_at'  => now()->subMonth(),
        ]);

        // ═══════════════════════════════════════════════════════
        // 7. SUBJECTS
        // ═══════════════════════════════════════════════════════

        $subjectMath = Subject::create([
            'name'        => 'Matematika',
            'description' => 'Pelajaran matematika dasar hingga lanjutan meliputi aritmatika, aljabar, geometri, dan statistika.',
        ]);

        $subjectEnglish = Subject::create([
            'name'        => 'Bahasa Inggris',
            'description' => 'Kursus bahasa Inggris untuk komunikasi sehari-hari, grammar, reading, dan writing.',
        ]);

        $subjectCoding = Subject::create([
            'name'        => 'Komputer & Coding',
            'description' => 'Pengenalan komputer, pemrograman dasar (Scratch, Python), hingga web development.',
        ]);

        // ═══════════════════════════════════════════════════════
        // 8. COURSES (Kelas)
        // ═══════════════════════════════════════════════════════

        $course1 = Course::create([
            'subject_id'      => $subjectMath->id,
            'mentor_id'       => $mentor1->id,
            'name'            => 'Matematika SD Kelas 5',
            'education_level' => 'SD',
            'price'           => 50000,
            'total_sessions'  => 12,
            'schedule_info'   => 'Sabtu, 09:00 - 10:30 WIB',
            'is_active'       => true,
        ]);

        $course2 = Course::create([
            'subject_id'      => $subjectEnglish->id,
            'mentor_id'       => $mentor1->id,
            'name'            => 'English Conversation SMP',
            'education_level' => 'SMP',
            'price'           => 60000,
            'total_sessions'  => 12,
            'schedule_info'   => 'Sabtu, 11:00 - 12:30 WIB',
            'is_active'       => true,
        ]);

        $course3 = Course::create([
            'subject_id'      => $subjectCoding->id,
            'mentor_id'       => $mentor2->id,
            'name'            => 'Web Development SMK',
            'education_level' => 'SMA/SMK',
            'price'           => 75000,
            'total_sessions'  => 16,
            'schedule_info'   => 'Sabtu, 13:00 - 15:00 WIB',
            'is_active'       => true,
        ]);

        // ═══════════════════════════════════════════════════════
        // 9. ENROLLMENTS
        // ═══════════════════════════════════════════════════════

        Enrollment::create([
            'student_id'  => $student1->id,
            'course_id'   => $course1->id,
            'enrolled_at' => now()->subMonths(2),
            'status'      => 'active',
        ]);

        Enrollment::create([
            'student_id'  => $student2->id,
            'course_id'   => $course2->id,
            'enrolled_at' => now()->subMonths(2),
            'status'      => 'active',
        ]);

        Enrollment::create([
            'student_id'  => $student3->id,
            'course_id'   => $course3->id,
            'enrolled_at' => now()->subMonth(),
            'status'      => 'active',
        ]);

        // ═══════════════════════════════════════════════════════
        // 10. CLASS SESSIONS — HARI INI
        // ═══════════════════════════════════════════════════════

        $today = now()->toDateString();

        // Session 1: Ongoing (sedang berlangsung)
        $session1 = ClassSession::create([
            'course_id'    => $course1->id,
            'mentor_id'    => $mentor1->id,
            'session_date' => $today,
            'start_time'   => '09:00',
            'end_time'     => '10:30',
            'topic'        => 'Pecahan dan Desimal - Latihan Soal',
            'status'       => 'ongoing',
        ]);

        // Session 2: Scheduled (akan datang)
        $session2 = ClassSession::create([
            'course_id'    => $course2->id,
            'mentor_id'    => $mentor1->id,
            'session_date' => $today,
            'start_time'   => '11:00',
            'end_time'     => '12:30',
            'topic'        => 'Daily Conversation - At the Restaurant',
            'status'       => 'scheduled',
        ]);

        // Session 3: Scheduled (sore)
        $session3 = ClassSession::create([
            'course_id'    => $course3->id,
            'mentor_id'    => $mentor2->id,
            'session_date' => $today,
            'start_time'   => '13:00',
            'end_time'     => '15:00',
            'topic'        => 'HTML & CSS Layouting - Flexbox',
            'status'       => 'scheduled',
        ]);

        // ═══════════════════════════════════════════════════════
        // 11. ATTENDANCES (untuk sesi ongoing)
        // ═══════════════════════════════════════════════════════

        Attendance::create([
            'student_id'       => $student1->id,
            'class_session_id' => $session1->id,
            'id_card_id'       => $idCard1->id,
            'check_in_at'      => now()->setTime(8, 55),
            'check_out_at'     => null,
            'scan_method'      => 'qr_camera',
            'status'           => 'present',
        ]);

        // ═══════════════════════════════════════════════════════
        // 12. NOTIFICATIONS (sample)
        // ═══════════════════════════════════════════════════════

        Notification::create([
            'guardian_id'      => $guardian1->id,
            'student_id'       => $student1->id,
            'class_session_id' => $session1->id,
            'type'             => 'check_in',
            'title'            => 'Fauzan sudah hadir ✅',
            'message'          => 'Ahmad Fauzan Wijaya telah check-in di kelas Matematika SD Kelas 5 pada pukul 08:55 WIB.',
            'is_read'          => false,
            'sent_at'          => now()->setTime(8, 55),
        ]);

        Notification::create([
            'guardian_id'      => $guardian1->id,
            'student_id'       => $student1->id,
            'class_session_id' => null,
            'type'             => 'info',
            'title'            => 'Selamat Datang di Saung Academy 🎓',
            'message'          => 'Halo Pak Hendra, terima kasih telah mendaftarkan putra Anda di Saung Academy. Pantau kehadiran anak Anda secara real-time melalui aplikasi ini.',
            'is_read'          => true,
            'sent_at'          => now()->subWeek(),
        ]);
    }
}
