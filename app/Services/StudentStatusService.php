<?php

namespace App\Services;

use App\Models\Attendance;
use App\Models\ClassSession;
use App\Models\Student;
use Carbon\Carbon;

class StudentStatusService
{
    /**
     * Resolve the real-time learning status and next schedule for a student.
     *
     * Status states:
     * - active_learning (Hijau): currently checked in and not checked out yet
     * - ready_for_pickup (Biru): checked out today and no active learning session right now
     * - idle (Abu-abu): no active session right now, shows next upcoming class schedule
     */
    public function resolveLiveStatus(Student $student): array
    {
        $now = now();
        $today = $now->toDateString();

        $enrolledCourseIds = $student->enrollments()
            ->where('status', 'active')
            ->pluck('course_id');

        // 1. Check if student is currently checked-in (active learning today)
        $activeAttendance = Attendance::query()
            ->with(['classSession.course.subject', 'classSession.mentor'])
            ->where('student_id', $student->id)
            ->whereNotNull('check_in_at')
            ->whereNull('check_out_at')
            ->whereHas('classSession', function ($q) use ($today) {
                $q->whereDate('session_date', $today)
                    ->whereIn('status', ['ongoing', 'scheduled']);
            })
            ->latest('check_in_at')
            ->first();

        if ($activeAttendance) {
            $session = $activeAttendance->classSession;

            return [
                'state' => 'active_learning',
                'color' => 'green',
                'badge' => 'Sedang Aktif Belajar',
                'course_name' => $session->course->name,
                'subject_name' => $session->course->subject->name,
                'mentor_name' => $session->mentor->full_name,
                'topic' => $session->topic ?: 'Pertemuan Reguler',
                'check_in_at' => $activeAttendance->check_in_at->format('H:i'),
                'estimated_end_time' => substr($session->end_time, 0, 5),
                'check_out_at' => null,
                'attendance_status' => $activeAttendance->status,
                'next_schedule' => null,
            ];
        }

        // 2. Check if student completed / checked out from a session today (ready for pickup)
        $completedAttendanceToday = Attendance::query()
            ->with(['classSession.course.subject', 'classSession.mentor'])
            ->where('student_id', $student->id)
            ->whereNotNull('check_out_at')
            ->whereHas('classSession', fn ($q) => $q->whereDate('session_date', $today))
            ->latest('check_out_at')
            ->first();

        if ($completedAttendanceToday) {
            $session = $completedAttendanceToday->classSession;

            return [
                'state' => 'ready_for_pickup',
                'color' => 'blue',
                'badge' => 'Kelas Selesai / Siap Dijemput',
                'course_name' => $session->course->name,
                'subject_name' => $session->course->subject->name,
                'mentor_name' => $session->mentor->full_name,
                'topic' => $session->topic ?: 'Pertemuan Reguler',
                'check_in_at' => $completedAttendanceToday->check_in_at?->format('H:i'),
                'estimated_end_time' => substr($session->end_time, 0, 5),
                'check_out_at' => $completedAttendanceToday->check_out_at->format('H:i'),
                'attendance_status' => $completedAttendanceToday->status,
                'next_schedule' => $this->resolveNextSchedule($student, $enrolledCourseIds, $now),
            ];
        }

        // 3. Otherwise idle: show next upcoming schedule
        return [
            'state' => 'idle',
            'color' => 'gray',
            'badge' => 'Tidak Ada Sesi Berlangsung',
            'course_name' => null,
            'subject_name' => null,
            'mentor_name' => null,
            'topic' => null,
            'check_in_at' => null,
            'estimated_end_time' => null,
            'check_out_at' => null,
            'attendance_status' => null,
            'next_schedule' => $this->resolveNextSchedule($student, $enrolledCourseIds, $now),
        ];
    }

    /**
     * Build attendance & learning history rows for a student.
     */
    public function getAttendanceHistory(Student $student, int $limit = 20): array
    {
        return Attendance::query()
            ->with(['classSession.course.subject', 'classSession.mentor'])
            ->where('student_id', $student->id)
            ->orderByDesc('created_at')
            ->limit($limit)
            ->get()
            ->map(function (Attendance $att) {
                $session = $att->classSession;

                return [
                    'id' => $att->id,
                    'date' => $session?->session_date?->translatedFormat('d M Y') ?? '-',
                    'is_today' => $session?->session_date?->isToday() ?? false,
                    'subject_name' => $session?->course?->subject?->name ?? '-',
                    'course_name' => $session?->course?->name ?? '-',
                    'mentor_name' => $session?->mentor?->full_name ?? '-',
                    'topic' => $session?->topic ?: 'Pertemuan Reguler',
                    'check_in_at' => $att->check_in_at?->format('H:i'),
                    'check_out_at' => $att->check_out_at?->format('H:i'),
                    'status' => $att->status,
                    'scan_method' => $att->scan_method,
                ];
            })
            ->values()
            ->all();
    }

    /**
     * Find the nearest upcoming scheduled session (today or future), or fallback to enrolled course schedule info.
     */
    public function resolveNextSchedule(Student $student, $enrolledCourseIds, Carbon $now): ?array
    {
        if ($enrolledCourseIds->isEmpty()) {
            return null;
        }

        $today = $now->toDateString();

        $nextSession = ClassSession::query()
            ->with(['course.subject', 'mentor'])
            ->whereIn('course_id', $enrolledCourseIds)
            ->whereIn('status', ['scheduled', 'ongoing'])
            ->where(function ($q) use ($today) {
                $q->whereDate('session_date', '>=', $today);
            })
            ->whereDoesntHave('attendances', function ($aq) use ($student) {
                $aq->where('student_id', $student->id)
                    ->whereNotNull('check_out_at');
            })
            ->orderBy('session_date')
            ->orderBy('start_time')
            ->first();

        if ($nextSession) {
            $isToday = $nextSession->session_date->isToday();

            return [
                'type' => 'session',
                'course_name' => $nextSession->course->name,
                'subject_name' => $nextSession->course->subject->name,
                'mentor_name' => $nextSession->mentor->full_name,
                'topic' => $nextSession->topic ?: 'Pertemuan Terjadwal',
                'date_label' => $isToday ? 'Hari Ini' : $nextSession->session_date->translatedFormat('D, d M Y'),
                'time_range' => substr($nextSession->start_time, 0, 5).' - '.substr($nextSession->end_time, 0, 5).' WIB',
                'status' => $nextSession->status,
            ];
        }

        // Fallback to active enrolled course schedule_info
        $enrollment = $student->enrollments()
            ->with(['course.subject', 'course.mentor'])
            ->where('status', 'active')
            ->first();

        if ($enrollment && $enrollment->course) {
            return [
                'type' => 'course',
                'course_name' => $enrollment->course->name,
                'subject_name' => $enrollment->course->subject->name,
                'mentor_name' => $enrollment->course->mentor->full_name,
                'topic' => 'Jadwal Rutin Kelas',
                'date_label' => 'Jadwal Rutin',
                'time_range' => $enrollment->course->schedule_info ?: 'Sesuai jadwal kelas',
                'status' => 'scheduled',
            ];
        }

        return null;
    }
}
