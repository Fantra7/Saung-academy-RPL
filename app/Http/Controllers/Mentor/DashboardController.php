<?php

namespace App\Http\Controllers\Mentor;

use App\Http\Controllers\Controller;
use App\Models\ClassSession;
use App\Models\SessionNote;
use App\Models\Student;
use App\Services\AttendanceService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user();
        $mentor = $user->mentor;
        abort_if(! $mentor, 403, 'Profil mentor tidak ditemukan.');

        $today = now()->toDateString();

        $todaySessions = ClassSession::query()
            ->with([
                'course.subject',
                'course.enrollments' => fn ($q) => $q->where('status', 'active')->with(['student.guardians', 'student.activeIdCard']),
                'attendances.student',
                'sessionNotes',
            ])
            ->where('mentor_id', $mentor->id)
            ->whereDate('session_date', $today)
            ->orderBy('start_time')
            ->get();

        $requestedSessionId = $request->integer('session_id');
        $activeSession = null;

        if ($requestedSessionId) {
            $activeSession = $todaySessions->firstWhere('id', $requestedSessionId);
        }

        if (! $activeSession) {
            $activeSession = $todaySessions->firstWhere('status', 'ongoing')
                ?? $todaySessions->firstWhere('status', 'scheduled')
                ?? $todaySessions->first();
        }

        $upcomingSessions = ClassSession::query()
            ->with(['course.subject'])
            ->where('mentor_id', $mentor->id)
            ->whereDate('session_date', '>', $today)
            ->whereIn('status', ['scheduled', 'ongoing'])
            ->orderBy('session_date')
            ->orderBy('start_time')
            ->limit(5)
            ->get();

        $enrolledRows = collect();
        if ($activeSession) {
            $attendanceByStudent = $activeSession->attendances->keyBy('student_id');
            $noteByStudent = $activeSession->sessionNotes->keyBy('student_id');

            $enrolledRows = $activeSession->course->enrollments
                ->sortBy(fn ($e) => $e->student->full_name)
                ->map(function ($enrollment) use ($attendanceByStudent, $noteByStudent) {
                    return (object) [
                        'student' => $enrollment->student,
                        'attendance' => $attendanceByStudent->get($enrollment->student_id),
                        'note' => $noteByStudent->get($enrollment->student_id),
                    ];
                });
        }

        return view('mentor.dashboard', compact(
            'mentor',
            'todaySessions',
            'activeSession',
            'enrolledRows',
            'upcomingSessions',
        ));
    }

    public function startSession(Request $request, ClassSession $classSession): RedirectResponse
    {
        $mentor = $request->user()->mentor;
        abort_if(! $mentor || $classSession->mentor_id !== $mentor->id, 403);

        if ($classSession->status === 'scheduled') {
            $classSession->update(['status' => 'ongoing']);
        }

        return redirect()
            ->route('mentor.dashboard', ['session_id' => $classSession->id])
            ->with('success', "Sesi kelas {$classSession->course->name} dimulai!");
    }

    public function completeSession(
        Request $request,
        ClassSession $classSession,
        AttendanceService $attendanceService,
    ): RedirectResponse {
        $mentor = $request->user()->mentor;
        abort_if(! $mentor || $classSession->mentor_id !== $mentor->id, 403);

        $result = $attendanceService->completeSession($classSession);

        return redirect()
            ->route('mentor.dashboard', ['session_id' => $classSession->id])
            ->with(
                'success',
                "Sesi {$classSession->course->name} selesai! {$result['checked_out_count']} siswa di-check-out dan {$result['notified_count']} notifikasi terkirim ke orang tua.",
            );
    }

    public function manualAttendance(
        Request $request,
        ClassSession $classSession,
        AttendanceService $attendanceService,
    ): RedirectResponse {
        $mentor = $request->user()->mentor;
        abort_if(! $mentor || $classSession->mentor_id !== $mentor->id, 403);

        $validated = $request->validate([
            'student_id' => ['required', 'integer', 'exists:students,id'],
            'action' => ['required', Rule::in(['check_in', 'late', 'check_out', 'excused'])],
        ]);

        $student = Student::query()->with('guardians')->findOrFail($validated['student_id']);

        $isEnrolled = $classSession->course->enrollments()
            ->where('student_id', $student->id)
            ->where('status', 'active')
            ->exists();

        if (! $isEnrolled) {
            return redirect()
                ->back()
                ->with('error', "{$student->full_name} tidak terdaftar aktif di kelas ini.");
        }

        if ($validated['action'] === 'excused') {
            $attendanceService->markExcused($student, $classSession);

            return redirect()
                ->route('mentor.dashboard', ['session_id' => $classSession->id])
                ->with('success', "{$student->full_name} ditandai Izin (Excused).");
        }

        if (in_array($validated['action'], ['check_in', 'late'], true)) {
            $status = $validated['action'] === 'late' ? 'late' : 'present';
            $result = $attendanceService->checkIn($student, $classSession, 'manual', null, $status);

            if ($result['already_checked_in']) {
                return redirect()
                    ->route('mentor.dashboard', ['session_id' => $classSession->id])
                    ->with('info', "{$student->full_name} sudah Check-In sebelumnya.");
            }

            return redirect()
                ->route('mentor.dashboard', ['session_id' => $classSession->id])
                ->with('success', "Check-In manual {$student->full_name} berhasil & notifikasi terkirim ke {$result['notified_count']} wali.");
        }

        $result = $attendanceService->checkOut($student, $classSession, 'manual');

        if ($result['not_checked_in']) {
            return redirect()
                ->route('mentor.dashboard', ['session_id' => $classSession->id])
                ->with('error', "{$student->full_name} belum Check-In.");
        }

        if ($result['already_checked_out']) {
            return redirect()
                ->route('mentor.dashboard', ['session_id' => $classSession->id])
                ->with('info', "{$student->full_name} sudah Check-Out sebelumnya.");
        }

        return redirect()
            ->route('mentor.dashboard', ['session_id' => $classSession->id])
            ->with('success', "Check-Out manual {$student->full_name} berhasil & notifikasi terkirim ke {$result['notified_count']} wali.");
    }

    public function saveSessionNote(Request $request, ClassSession $classSession): RedirectResponse
    {
        $mentor = $request->user()->mentor;
        abort_if(! $mentor || $classSession->mentor_id !== $mentor->id, 403);

        $validated = $request->validate([
            'student_id' => ['required', 'integer', 'exists:students,id'],
            'materi_dikuasai' => ['required', 'string', 'max:2000'],
            'area_perbaikan' => ['nullable', 'string', 'max:2000'],
            'skor_pemahaman' => ['required', 'integer', 'min:1', 'max:100'],
            'need_remedial' => ['nullable', 'boolean'],
            'remedial_note' => ['nullable', 'string', 'max:2000'],
        ]);

        $hasAttended = $classSession->attendances()
            ->where('student_id', $validated['student_id'])
            ->whereNotNull('check_in_at')
            ->exists();

        if (! $hasAttended) {
            return redirect()
                ->route('mentor.dashboard', ['session_id' => $classSession->id])
                ->with('error', 'Laporan capaian hanya dapat diisi untuk siswa yang sudah hadir di sesi ini.');
        }

        $needRemedial = $request->boolean('need_remedial');

        SessionNote::updateOrCreate(
            [
                'class_session_id' => $classSession->id,
                'student_id' => $validated['student_id'],
            ],
            [
                'mentor_id' => $mentor->id,
                'materi_dikuasai' => $validated['materi_dikuasai'],
                'area_perbaikan' => $validated['area_perbaikan'] ?? null,
                'skor_pemahaman' => $validated['skor_pemahaman'],
                'need_remedial' => $needRemedial,
                'remedial_note' => $needRemedial ? ($validated['remedial_note'] ?? null) : null,
            ],
        );

        $student = Student::find($validated['student_id']);

        return redirect()
            ->route('mentor.dashboard', ['session_id' => $classSession->id])
            ->with('success', "Laporan & capaian belajar {$student?->full_name} berhasil disimpan.");
    }
}