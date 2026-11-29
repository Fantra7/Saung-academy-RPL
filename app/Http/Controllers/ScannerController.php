<?php

namespace App\Http\Controllers;

use App\Models\Attendance;
use App\Models\ClassSession;
use App\Models\IdCard;
use App\Models\Student;
use App\Services\AttendanceService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class ScannerController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user();
        $today = now()->toDateString();

        $sessions = ClassSession::query()
            ->with(['course.subject', 'mentor'])
            ->withCount([
                'attendances as checked_in_count' => fn ($q) => $q->whereNotNull('check_in_at'),
                'attendances as checked_out_count' => fn ($q) => $q->whereNotNull('check_out_at'),
            ])
            ->whereDate('session_date', $today)
            ->when($user->isMentor() && $user->mentor, fn ($q) => $q->where('mentor_id', $user->mentor->id))
            ->orderBy('start_time')
            ->get();

        $selectedSessionId = $request->integer('session_id') ?: null;

        $recentLogs = Attendance::query()
            ->with(['student', 'classSession.course'])
            ->whereHas('classSession', function ($q) use ($today, $user) {
                $q->whereDate('session_date', $today)
                    ->when($user->isMentor() && $user->mentor, fn ($mq) => $mq->where('mentor_id', $user->mentor->id));
            })
            ->latest('updated_at')
            ->limit(15)
            ->get();

        return view('scanner.index', compact('sessions', 'selectedSessionId', 'recentLogs'));
    }

    public function scan(Request $request, AttendanceService $attendanceService): JsonResponse
    {
        $validated = $request->validate([
            'code' => ['required', 'string', 'max:255'],
            'mode' => ['required', Rule::in(['check_in', 'check_out'])],
            'scan_method' => ['required', Rule::in(['qr_camera', 'barcode_scanner', 'manual'])],
            'class_session_id' => ['nullable', 'integer', 'exists:class_sessions,id'],
        ]);

        $code = trim($validated['code']);

        // Support scanning physical QR cards that encode the public /cek-siswa/{uuid} URL
        if (preg_match('/([0-9a-f]{8}-[0-9a-f]{4}-[0-9a-f]{4}-[0-9a-f]{4}-[0-9a-f]{12})/i', $code, $matches)) {
            $code = $matches[1];
        }

        $mode = $validated['mode'];
        $scanMethod = $validated['scan_method'];
        $user = $request->user();

        $idCard = null;
        $student = null;

        if (Str::isUuid($code)) {
            $idCard = IdCard::query()
                ->with('student.guardians')
                ->where('qr_code', $code)
                ->first();

            if (! $idCard) {
                return response()->json([
                    'success' => false,
                    'status' => 'error',
                    'message' => 'QR Code tidak terdaftar di sistem Saung Academy.',
                ], 404);
            }

            if ($idCard->status !== 'active') {
                $statusLabel = match ($idCard->status) {
                    'lost' => 'dilaporkan hilang',
                    'replaced' => 'sudah diganti dengan kartu baru',
                    default => 'tidak aktif',
                };

                return response()->json([
                    'success' => false,
                    'status' => 'error',
                    'message' => "Kartu ID untuk {$idCard->student?->full_name} sudah {$statusLabel}. Silakan gunakan kartu terbaru.",
                ], 422);
            }

            $student = $idCard->student;
        } else {
            $student = Student::query()
                ->with(['guardians', 'activeIdCard'])
                ->where('nis', $code)
                ->first();

            if (! $student) {
                return response()->json([
                    'success' => false,
                    'status' => 'error',
                    'message' => "Kode QR / NIS \"{$code}\" tidak ditemukan.",
                ], 404);
            }

            $idCard = $student->activeIdCard;
        }

        if (! $student || $student->status !== 'active') {
            return response()->json([
                'success' => false,
                'status' => 'error',
                'message' => 'Status siswa tidak aktif atau data siswa tidak ditemukan.',
            ], 422);
        }

        $enrolledCourseIds = $student->enrollments()
            ->where('status', 'active')
            ->pluck('course_id');

        if ($enrolledCourseIds->isEmpty()) {
            return response()->json([
                'success' => false,
                'status' => 'error',
                'message' => "Siswa {$student->full_name} belum terdaftar aktif di kelas mana pun.",
            ], 422);
        }

        $today = now()->toDateString();
        $allowedStatuses = $mode === 'check_in'
            ? ['ongoing', 'scheduled']
            : ['ongoing', 'scheduled', 'completed'];

        $candidateSessions = ClassSession::query()
            ->with(['course.subject', 'mentor'])
            ->whereDate('session_date', $today)
            ->whereIn('course_id', $enrolledCourseIds)
            ->whereIn('status', $allowedStatuses)
            ->when($user->isMentor() && $user->mentor, fn ($q) => $q->where('mentor_id', $user->mentor->id))
            ->orderByRaw("CASE WHEN status = 'ongoing' THEN 0 WHEN status = 'scheduled' THEN 1 ELSE 2 END")
            ->orderBy('start_time')
            ->get();

        if ($candidateSessions->isEmpty()) {
            return response()->json([
                'success' => false,
                'status' => 'error',
                'message' => "Tidak ada jadwal sesi kelas hari ini untuk {$student->full_name}.",
            ], 422);
        }

        $selectedSession = null;
        if (! empty($validated['class_session_id'])) {
            $selectedSession = $candidateSessions->firstWhere('id', (int) $validated['class_session_id']);
            if (! $selectedSession) {
                return response()->json([
                    'success' => false,
                    'status' => 'error',
                    'message' => "Sesi kelas yang dipilih tidak sesuai dengan kelas terdaftar {$student->full_name} hari ini.",
                ], 422);
            }
        } elseif ($candidateSessions->count() > 1) {
            return response()->json([
                'success' => true,
                'status' => 'select_session',
                'message' => "{$student->full_name} memiliki lebih dari satu jadwal sesi hari ini. Silakan pilih sesi.",
                'student' => $this->formatStudentPayload($student),
                'sessions' => $candidateSessions->map(fn (ClassSession $session) => [
                    'id' => $session->id,
                    'course_name' => $session->course->name,
                    'subject_name' => $session->course->subject->name,
                    'mentor_name' => $session->mentor->full_name,
                    'topic' => $session->topic ?: 'Pertemuan Reguler',
                    'time_range' => substr($session->start_time, 0, 5).' - '.substr($session->end_time, 0, 5).' WIB',
                    'status' => $session->status,
                ])->values(),
            ]);
        } else {
            $selectedSession = $candidateSessions->first();
        }

        if ($mode === 'check_in') {
            $result = $attendanceService->checkIn($student, $selectedSession, $scanMethod, $idCard);
            $attendance = $result['attendance'];

            if ($result['already_checked_in']) {
                return response()->json([
                    'success' => true,
                    'status' => 'warning',
                    'mode' => 'check_in',
                    'message' => "{$student->full_name} sudah melakukan Check-In pukul {$attendance->check_in_at->format('H:i')} WIB.",
                    'student' => $this->formatStudentPayload($student),
                    'session' => $this->formatSessionPayload($selectedSession),
                    'attendance' => [
                        'status' => $attendance->status,
                        'check_in_at' => $attendance->check_in_at?->format('H:i'),
                        'check_out_at' => $attendance->check_out_at?->format('H:i'),
                        'scan_method' => $attendance->scan_method,
                    ],
                    'notified_count' => 0,
                ]);
            }

            return response()->json([
                'success' => true,
                'status' => 'success',
                'mode' => 'check_in',
                'message' => "Check-In berhasil! {$student->full_name} tercatat hadir dan notifikasi telah dikirim ke {$result['notified_count']} orang tua/wali.",
                'student' => $this->formatStudentPayload($student),
                'session' => $this->formatSessionPayload($selectedSession),
                'attendance' => [
                    'status' => $attendance->status,
                    'check_in_at' => $attendance->check_in_at?->format('H:i'),
                    'check_out_at' => null,
                    'scan_method' => $attendance->scan_method,
                ],
                'notified_count' => $result['notified_count'],
            ]);
        }

        // Check-Out mode
        $result = $attendanceService->checkOut($student, $selectedSession, $scanMethod);
        $attendance = $result['attendance'];

        if ($result['not_checked_in']) {
            return response()->json([
                'success' => false,
                'status' => 'error',
                'mode' => 'check_out',
                'message' => "{$student->full_name} belum melakukan Check-In di kelas {$selectedSession->course->name} hari ini.",
                'student' => $this->formatStudentPayload($student),
                'session' => $this->formatSessionPayload($selectedSession),
            ], 422);
        }

        if ($result['already_checked_out']) {
            return response()->json([
                'success' => true,
                'status' => 'warning',
                'mode' => 'check_out',
                'message' => "{$student->full_name} sudah melakukan Check-Out pukul {$attendance->check_out_at->format('H:i')} WIB.",
                'student' => $this->formatStudentPayload($student),
                'session' => $this->formatSessionPayload($selectedSession),
                'attendance' => [
                    'status' => $attendance->status,
                    'check_in_at' => $attendance->check_in_at?->format('H:i'),
                    'check_out_at' => $attendance->check_out_at?->format('H:i'),
                    'scan_method' => $attendance->scan_method,
                ],
                'notified_count' => 0,
            ]);
        }

        return response()->json([
            'success' => true,
            'status' => 'success',
            'mode' => 'check_out',
            'message' => "Check-Out berhasil! Orang tua {$student->full_name} telah diberitahu bahwa ananda siap dijemput.",
            'student' => $this->formatStudentPayload($student),
            'session' => $this->formatSessionPayload($selectedSession->fresh(['course.subject', 'mentor'])),
            'attendance' => [
                'status' => $attendance->status,
                'check_in_at' => $attendance->check_in_at?->format('H:i'),
                'check_out_at' => $attendance->check_out_at?->format('H:i'),
                'scan_method' => $attendance->scan_method,
            ],
            'notified_count' => $result['notified_count'],
            'session_completed' => $result['session_completed'],
        ]);
    }

    public function completeSession(
        Request $request,
        ClassSession $classSession,
        AttendanceService $attendanceService,
    ): JsonResponse|RedirectResponse {
        $user = $request->user();

        if ($user->isMentor() && $user->mentor && $classSession->mentor_id !== $user->mentor->id) {
            abort(403, 'Anda tidak berwenang menyelesaikan sesi mentor lain.');
        }

        $result = $attendanceService->completeSession($classSession);

        $message = "Sesi {$classSession->course->name} selesai! {$result['checked_out_count']} siswa di-check-out dan {$result['notified_count']} notifikasi terkirim ke orang tua.";

        if ($request->expectsJson()) {
            return response()->json([
                'success' => true,
                'message' => $message,
                'data' => $result,
            ]);
        }

        return redirect()->back()->with('success', $message);
    }

    private function formatStudentPayload(Student $student): array
    {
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
                ->map(fn ($word) => mb_strtoupper(mb_substr($word, 0, 1)))
                ->implode(''),
        ];
    }

    private function formatSessionPayload(ClassSession $session): array
    {
        return [
            'id' => $session->id,
            'course_name' => $session->course->name,
            'subject_name' => $session->course->subject->name,
            'mentor_name' => $session->mentor->full_name,
            'topic' => $session->topic ?: 'Pertemuan Reguler',
            'time_range' => substr($session->start_time, 0, 5).' - '.substr($session->end_time, 0, 5).' WIB',
            'status' => $session->status,
        ];
    }
}
