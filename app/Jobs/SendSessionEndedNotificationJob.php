<?php

namespace App\Jobs;

use App\Models\Attendance;
use App\Models\ClassSession;
use App\Models\Notification;
use App\Models\Student;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class SendSessionEndedNotificationJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public function __construct(public ClassSession $session)
    {
    }

    public function handle(): void
    {
        $summary = DB::transaction(function (): array {
            $session = ClassSession::query()
                ->lockForUpdate()
                ->findOrFail($this->session->getKey());

            $session->loadMissing('course');
            $now = now();

            $checkedOutCount = Attendance::query()
                ->where('class_session_id', $session->id)
                ->whereNotNull('check_in_at')
                ->whereNull('check_out_at')
                ->update(['check_out_at' => $now]);

            $enrolledStudentIds = $session->course
                ->enrollments()
                ->where('status', 'active')
                ->whereHas('student', fn ($query) => $query->where('status', 'active'))
                ->pluck('student_id');

            $attendingStudentIds = Attendance::query()
                ->where('class_session_id', $session->id)
                ->whereNotNull('check_in_at')
                ->pluck('student_id');

            $students = Student::query()
                ->with(['guardians' => fn ($query) => $query->whereNotNull('user_id')])
                ->whereIn('id', $enrolledStudentIds->merge($attendingStudentIds)->unique())
                ->get();

            $notificationCount = 0;
            $title = 'Kelas Selesai — Ananda Siap Dijemput';
            $endTime = substr((string) $session->end_time, 0, 5);

            foreach ($students as $student) {
                $message = sprintf(
                    'Sesi %s untuk %s telah berakhir pada pukul %s WIB. Ananda sudah siap dijemput.',
                    $session->course->name,
                    $student->full_name,
                    $endTime,
                );

                foreach ($student->guardians as $guardian) {
                    $notification = Notification::withTrashed()->firstOrCreate(
                        [
                            'guardian_id' => $guardian->id,
                            'student_id' => $student->id,
                            'class_session_id' => $session->id,
                            'type' => 'check_out',
                            'title' => $title,
                        ],
                        [
                            'message' => $message,
                            'is_read' => false,
                            'sent_at' => $now,
                        ],
                    );

                    $notificationCount += (int) $notification->wasRecentlyCreated;
                }
            }

            $session->update(['status' => 'completed']);

            return [
                'session_id' => $session->id,
                'checked_out_count' => $checkedOutCount,
                'student_count' => $students->count(),
                'notification_count' => $notificationCount,
            ];
        });

        Log::info('Session-ended notifications processed.', $summary);
    }
}
