<?php

namespace Database\Seeders;

use App\Models\ClassSession;
use App\Models\SessionNote;
use Illuminate\Database\Seeder;

class SessionNoteSeeder extends Seeder
{
    public function run(): void
    {
        $sessions = ClassSession::with(['course.enrollments.student'])->get();

        foreach ($sessions as $index => $session) {
            foreach ($session->course->enrollments as $enrollIdx => $enrollment) {
                $student = $enrollment->student;
                if (! $student) {
                    continue;
                }

                $isRemedialCase = ($index + $enrollIdx) % 2 === 1;

                SessionNote::updateOrCreate(
                    [
                        'class_session_id' => $session->id,
                        'student_id' => $student->id,
                    ],
                    [
                        'mentor_id' => $session->mentor_id,
                        'materi_dikuasai' => $isRemedialCase
                            ? "Memahami konsep dasar {$session->course->name} dan mampu mengikuti latihan terbimbing bersama mentor."
                            : "Menguasai materi {$session->course->name} dengan sangat baik serta menyelesaikan latihan mandiri dengan akurat.",
                        'area_perbaikan' => $isRemedialCase
                            ? 'Perlu penguatan pada latihan soal aplikasi bertingkat dan manajemen waktu pengerjaan.'
                            : 'Tingkatkan variasi latihan soal tingkat lanjut untuk persiapan evaluasi bulanan.',
                        'skor_pemahaman' => $isRemedialCase ? 66 : 88,
                        'need_remedial' => $isRemedialCase,
                        'remedial_note' => $isRemedialCase
                            ? 'Direkomendasikan mengikuti klinik belajar tambahan selama 30 menit pada pertemuan berikutnya.'
                            : null,
                    ],
                );
            }
        }
    }
}