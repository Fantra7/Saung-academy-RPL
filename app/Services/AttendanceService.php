<?php

namespace App\Services;

use App\Models\Attendance;
use App\Models\ClassSession;
use App\Models\IdCard;
use App\Models\Notification;
use App\Models\Student;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class AttendanceService
{
    /**
     * Process a student check-in for a class session and notify all guardians.
     */
    public function checkIn(
        Student $student,
        ClassSession $session,
        string $scanMethod = 'manual',
        ?IdCard $idCard = null,
        ?string $status = null,
    ): array {
        $session->loadMissing(['course', 'mentor']);
        $student->loadMissing('guardians');

        $existing = Attendance::query()
            ->where('student_id', $student->id)
            ->where('class_session_id', $session->id)
            ->first();

        if ($existing && $existing->check_in_at) {
            return [
                'already_checked_in' => true,
                'attendance' => $existing,
                'notified_count' => 0,
            ];
        }

        $now = now();
        $resolvedStatus = $status ?? $this->resolveCheckInStatus($session, $now);

        $attendance = DB::transaction(function () use ($existing, $student, $session, $idCard, $now, $scanMethod, $resolvedStatus) {
            if ($session->status === 'scheduled') {
                $session->update(['status' => 'ongoing']);
            }

            if ($existing) {
                $existing->update([
                    'id_card_id' => $idCard?->id ?? $existing->id_card_id,
                    'check_in_at' => $now,
                    'scan_method' => $scanMethod,
                    'status' => $resolvedStatus,
                ]);

                return $existing->fresh();
            }

            return Attendance::create([
                'student_id' => $student->id,
                'class_session_id' => $session->id,
                'id_card_id' => $idCard?->id,
                'check_in_at' => $now,
                'check_out_at' => null,
                'scan_method' => $scanMethod,
                'status' => $resolvedStatus,
            ]);
        });

        $notifiedCount = 0;
        if ($resolvedStatus !== 'excused') {
            $notifiedCount = $this->notifyGuardians(
                student: $student,
                session: $session,
                type: 'check_in',
                title: "{$student->full_name} Hadir di Kelas",
                message: sprintf(
                    '%s telah hadir dan sedang aktif belajar di kelas %s (Materi: %s) pukul %s WIB.',
                    $student->full_name,
                    $session->course->name,
                    $session->topic ?: 'Pertemuan Reguler',
                    $now->format('H:i'),
                ),
                sentAt: $now,
            );
        }

        return [
            'already_checked_in' => false,
            'attendance' => $attendance,
            'notified_count' => $notifiedCount,
        ];
    }

    /**
     * Process a student check-out for a class session and notify all guardians.
     */
    public function checkOut(
        Student $student,
        ClassSession $session,
        string $scanMethod = 'manual',
    ): array {
        $session->loadMissing(['course', 'mentor']);
        $student->loadMissing('guardians');

        $attendance = Attendance::query()
            ->where('student_id', $student->id)
            ->where('class_session_id', $session->id)
            ->first();

        if (! $attendance || ! $attendance->check_in_at) {
            return [
                'not_checked_in' => true,
                'already_checked_out' => false,
                'attendance' => $attendance,
                'notified_count' => 0,
                'session_completed' => false,
            ];
        }

        if ($attendance->check_out_at) {
            return [
                'not_checked_in' => false,
                'already_checked_out' => true,
                'attendance' => $attendance,
                'notified_count' => 0,
                'session_completed' => $session->status === 'completed',
            ];
        }

        $now = now();

        $sessionCompleted = DB::transaction(function () use ($attendance, $session, $now) {
            $attendance->update([
                'check_out_at' => $now,
            ]);

            return $this->completeSessionIfAllCheckedOut($session);
        });

        $notifiedCount = $this->notifyGuardians(
            student: $student,
            session: $session,
            type: 'check_out',
            title: "Kelas {$session->course->name} Selesai",
            message: sprintf(
                'Kelas %s untuk %s telah selesai pukul %s WIB. Ananda sudah siap dijemput.',
                $session->course->name,
                $student->full_name,
                $now->format('H:i'),
            ),
            sentAt: $now,
        );

        return [
            'not_checked_in' => false,
            'already_checked_out' => false,
            'attendance' => $attendance->fresh(),
            'notified_count' => $notifiedCount,
            'session_completed' => $sessionCompleted,
        ];
    }

    /**
     * Mark a student as excused (izin) without check-in/out timestamps.
     */
    public function markExcused(Student $student, ClassSession $session): Attendance
    {
        return Attendance::updateOrCreate(
            [
                'student_id' => $student->id,
                'class_session_id' => $session->id,
            ],
            [
                'scan_method' => 'manual',
                'status' => 'excused',
            ],
        );
    }

    /**
     * Complete a class session, check out all remaining present students, and notify guardians.
     */
    public function completeSession(ClassSession $session): array
    {
        $session->loadMissing(['course', 'attendances.student.guardians']);
        $now = now();
        $checkedOutStudents = 0;
        $notifiedCount = 0;

        DB::transaction(function () use ($session, $now, &$checkedOutStudents, &$notifiedCount) {
            $pendingAttendances = $session->attendances
                ->filter(fn (Attendance $attendance) => $attendance->check_in_at !== null && $attendance->check_out_at === null);

            foreach ($pendingAttendances as $attendance) {
                $attendance->update([
                    'check_out_at' => $now,
                ]);

                $checkedOutStudents++;

                $notifiedCount += $this->notifyGuardians(
                    student: $attendance->student,
                    session: $session,
                    type: 'check_out',
                    title: "Kelas {$session->course->name} Selesai",
                    message: sprintf(
                        'Kelas %s untuk %s telah selesai pukul %s WIB. Ananda sudah siap dijemput.',
                        $session->course->name,
                        $attendance->student->full_name,
                        $now->format('H:i'),
                    ),
                    sentAt: $now,
                );
            }

            $session->update([
                'status' => 'completed',
            ]);
        });

        return [
            'checked_out_count' => $checkedOutStudents,
            'notified_count' => $notifiedCount,
        ];
    }

    private function resolveCheckInStatus(ClassSession $session, Carbon $now): string
    {
        $sessionStart = Carbon::parse($session->session_date->format('Y-m-d').' '.$session->start_time);

        return $now->greaterThan($sessionStart->copy()->addMinutes(15)) ? 'late' : 'present';
    }

    private function completeSessionIfAllCheckedOut(ClassSession $session): bool
    {
        $enrolledStudentIds = $session->course
            ->enrollments()
            ->where('status', 'active')
            ->pluck('student_id');

        if ($enrolledStudentIds->isEmpty()) {
            return false;
        }

        $checkedOutCount = Attendance::query()
            ->where('class_session_id', $session->id)
            ->whereIn('student_id', $enrolledStudentIds)
            ->whereNotNull('check_out_at')
            ->count();

        if ($checkedOutCount >= $enrolledStudentIds->count() && $session->status !== 'completed') {
            $session->update(['status' => 'completed']);

            return true;
        }

        return false;
    }

    private function notifyGuardians(
        Student $student,
        ClassSession $session,
        string $type,
        string $title,
        string $message,
        Carbon $sentAt,
    ): int {
        $count = 0;

        foreach ($student->guardians as $guardian) {
            Notification::create([
                'guardian_id' => $guardian->id,
                'student_id' => $student->id,
                'class_session_id' => $session->id,
                'type' => $type,
                'title' => $title,
                'message' => $message,
                'is_read' => false,
                'sent_at' => $sentAt,
            ]);

            $count++;
        }

        return $count;
    }
}
