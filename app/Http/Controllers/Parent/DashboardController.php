<?php

namespace App\Http\Controllers\Parent;

use App\Http\Controllers\Controller;
use App\Models\Guardian;
use App\Models\Notification;
use App\Models\SessionNote;
use App\Models\Student;
use App\Services\StudentStatusService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(Request $request, StudentStatusService $statusService): View
    {
        $guardian = $request->user()->guardian;
        $payload = $this->buildDashboardData($guardian, $statusService);

        $initialStudentId = $request->integer('student_id') ?: ($payload['students'][0]['id'] ?? null);
        $initialTab = in_array($request->query('tab'), ['home', 'history', 'notifications', 'profile'], true)
            ? $request->query('tab')
            : 'home';

        return view('parent.dashboard', [
            'guardian' => $guardian,
            'initialData' => $payload,
            'initialStudentId' => $initialStudentId,
            'initialTab' => $initialTab,
        ]);
    }

    public function liveStatus(Request $request, StudentStatusService $statusService): JsonResponse
    {
        $guardian = $request->user()->guardian;

        return response()->json($this->buildDashboardData($guardian, $statusService));
    }

    public function transcript(Request $request, Student $student): View
    {
        $guardian = $request->user()->guardian;
        abort_if(! $guardian, 403, 'Profil wali tidak ditemukan.');

        $isLinked = $guardian->students()->where('students.id', $student->id)->exists();
        abort_if(! $isLinked, 403, 'Anda tidak memiliki akses ke transcript siswa ini.');

        $student->load([
            'activeIdCard',
            'enrollments' => fn ($q) => $q->where('status', 'active')->with(['course.subject', 'course.mentor']),
        ]);

        $notes = SessionNote::query()
            ->with(['classSession.course.subject', 'mentor'])
            ->where('student_id', $student->id)
            ->latest('created_at')
            ->get();

        $attendanceSummary = [
            'present' => $student->attendances()->where('status', 'present')->count(),
            'late' => $student->attendances()->where('status', 'late')->count(),
            'excused' => $student->attendances()->where('status', 'excused')->count(),
            'total' => $student->attendances()->count(),
        ];

        $averageScore = $notes->count() > 0 ? round($notes->avg('skor_pemahaman'), 1) : null;
        $remedialCount = $notes->where('need_remedial', true)->count();

        return view('parent.transcript', compact(
            'guardian',
            'student',
            'notes',
            'attendanceSummary',
            'averageScore',
            'remedialCount',
        ));
    }

    public function markNotificationRead(Request $request, Notification $notification): JsonResponse|RedirectResponse
    {
        $guardian = $request->user()->guardian;
        abort_if(! $guardian || $notification->guardian_id !== $guardian->id, 403);

        if (! $notification->is_read) {
            $notification->update(['is_read' => true]);
        }

        if ($request->expectsJson()) {
            return response()->json([
                'success' => true,
                'unread_count' => $guardian->notifications()->where('is_read', false)->count(),
            ]);
        }

        return redirect()->back();
    }

    public function markAllNotificationsRead(Request $request): JsonResponse|RedirectResponse
    {
        $guardian = $request->user()->guardian;
        abort_if(! $guardian, 403);

        $guardian->notifications()->where('is_read', false)->update(['is_read' => true]);

        if ($request->expectsJson()) {
            return response()->json([
                'success' => true,
                'unread_count' => 0,
            ]);
        }

        return redirect()->back()->with('success', 'Semua notifikasi ditandai sudah dibaca.');
    }

    private function buildDashboardData(?Guardian $guardian, StudentStatusService $statusService): array
    {
        if (! $guardian) {
            return [
                'students' => [],
                'notifications' => [],
                'unread_count' => 0,
                'server_time' => now()->format('H:i:s'),
            ];
        }

        $students = $guardian->students()
            ->with(['activeIdCard', 'enrollments' => fn ($q) => $q->where('status', 'active')->with(['course.subject', 'course.mentor'])])
            ->orderByDesc('student_guardian.is_primary')
            ->orderBy('full_name')
            ->get()
            ->map(function (Student $student) use ($statusService) {
                $notes = SessionNote::query()
                    ->with(['classSession.course.subject', 'mentor'])
                    ->where('student_id', $student->id)
                    ->latest('created_at')
                    ->get();

                $transcriptNotes = $notes->map(fn (SessionNote $note) => [
                    'id' => $note->id,
                    'date' => $note->classSession?->session_date?->translatedFormat('d M Y')
                        ?? $note->created_at?->translatedFormat('d M Y')
                        ?? '-',
                    'course_name' => $note->classSession?->course?->name ?? 'Kelas Reguler',
                    'subject_name' => $note->classSession?->course?->subject?->name ?? '-',
                    'topic' => $note->classSession?->topic ?: 'Pertemuan Reguler',
                    'mentor_name' => $note->mentor?->full_name ?? '-',
                    'materi_dikuasai' => $note->materi_dikuasai,
                    'area_perbaikan' => $note->area_perbaikan,
                    'skor_pemahaman' => $note->skor_pemahaman,
                    'need_remedial' => (bool) $note->need_remedial,
                    'remedial_note' => $note->remedial_note,
                ])->values()->all();

                return [
                    'id' => $student->id,
                    'nis' => $student->nis,
                    'full_name' => $student->full_name,
                    'nickname' => $student->nickname ?: $student->full_name,
                    'education_level' => $student->education_level,
                    'grade' => $student->grade,
                    'initials' => collect(explode(' ', $student->full_name))
                        ->filter()
                        ->take(2)
                        ->map(fn ($w) => mb_strtoupper(mb_substr($w, 0, 1)))
                        ->implode(''),
                    'qr_code' => $student->activeIdCard?->qr_code,
                    'quick_check_url' => $student->activeIdCard
                        ? route('public.check-student', $student->activeIdCard->qr_code)
                        : null,
                    'transcript_url' => route('parent.students.transcript', $student),
                    'average_score' => $notes->count() > 0 ? round($notes->avg('skor_pemahaman'), 1) : null,
                    'remedial_count' => $notes->where('need_remedial', true)->count(),
                    'transcript_notes' => $transcriptNotes,
                    'live_status' => $statusService->resolveLiveStatus($student),
                    'history' => $statusService->getAttendanceHistory($student, 20),
                    'courses' => $student->enrollments->map(fn ($e) => [
                        'name' => $e->course->name,
                        'subject' => $e->course->subject->name,
                        'mentor' => $e->course->mentor->full_name,
                        'schedule_info' => $e->course->schedule_info ?: 'Jadwal fleksibel',
                    ])->values()->all(),
                ];
            })
            ->values()
            ->all();

        $notifications = $guardian->notifications()
            ->with(['student', 'classSession.course'])
            ->latest('sent_at')
            ->limit(30)
            ->get()
            ->map(fn (Notification $n) => [
                'id' => $n->id,
                'student_id' => $n->student_id,
                'student_name' => $n->student?->nickname ?: $n->student?->full_name,
                'type' => $n->type,
                'title' => $n->title,
                'message' => $n->message,
                'is_read' => (bool) $n->is_read,
                'sent_at_human' => $n->sent_at?->diffForHumans() ?? '',
                'sent_at_formatted' => $n->sent_at?->translatedFormat('d M Y, H:i') ?? '',
            ])
            ->values()
            ->all();

        $unreadCount = $guardian->notifications()->where('is_read', false)->count();

        return [
            'students' => $students,
            'notifications' => $notifications,
            'unread_count' => $unreadCount,
            'server_time' => now()->format('H:i:s'),
        ];
    }
}