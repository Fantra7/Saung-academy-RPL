<?php

namespace App\Http\Controllers;

use App\Models\IdCard;
use App\Services\StudentStatusService;
use Illuminate\Support\Str;
use Illuminate\View\View;

class PublicStudentCheckController extends Controller
{
    public function show(string $qrCode, StudentStatusService $statusService): View
    {
        if (! Str::isUuid($qrCode)) {
            return view('public.check-student', [
                'found' => false,
                'inactiveCard' => false,
                'reason' => 'Format kode QR tidak valid atau tidak dikenali.',
            ]);
        }

        $idCard = IdCard::query()
            ->with([
                'student.enrollments' => fn ($q) => $q->where('status', 'active')->with(['course.subject', 'course.mentor']),
            ])
            ->where('qr_code', $qrCode)
            ->first();

        if (! $idCard || ! $idCard->student) {
            return view('public.check-student', [
                'found' => false,
                'inactiveCard' => false,
                'reason' => 'Kartu ID Siswa tidak ditemukan di sistem Saung Academy.',
            ]);
        }

        if ($idCard->status !== 'active' || $idCard->student->status !== 'active') {
            return view('public.check-student', [
                'found' => true,
                'inactiveCard' => true,
                'reason' => 'Kartu ID ini sudah tidak aktif (diganti atau dilaporkan hilang). Silakan gunakan kartu terbaru atau hubungi admin.',
            ]);
        }

        $student = $idCard->student;
        $liveStatus = $statusService->resolveLiveStatus($student);
        $recentHistory = $statusService->getAttendanceHistory($student, 5);

        // Mask sensitive details (no phone, no guardian info, masked NIS, first/nickname display)
        $maskedNis = strlen($student->nis) > 4
            ? substr($student->nis, 0, 2).str_repeat('*', strlen($student->nis) - 4).substr($student->nis, -2)
            : '***';

        $displayName = $this->maskStudentName($student->full_name, $student->nickname);

        $schedules = $student->enrollments->map(fn ($e) => [
            'course_name' => $e->course->name,
            'subject_name' => $e->course->subject->name,
            'schedule_info' => $e->course->schedule_info ?: 'Sesuai jadwal kelas',
        ])->values()->all();

        return view('public.check-student', [
            'found' => true,
            'inactiveCard' => false,
            'displayName' => $displayName,
            'maskedNis' => $maskedNis,
            'educationLevel' => $student->education_level,
            'grade' => $student->grade,
            'initials' => collect(explode(' ', $student->full_name))
                ->filter()
                ->take(2)
                ->map(fn ($w) => mb_strtoupper(mb_substr($w, 0, 1)))
                ->implode(''),
            'liveStatus' => $liveStatus,
            'recentHistory' => $recentHistory,
            'schedules' => $schedules,
        ]);
    }

    private function maskStudentName(string $fullName, ?string $nickname): string
    {
        $parts = array_values(array_filter(explode(' ', trim($fullName))));
        if (count($parts) <= 1) {
            return $nickname ?: $fullName;
        }

        $first = $parts[0];
        $restInitials = collect(array_slice($parts, 1))
            ->map(fn ($p) => mb_strtoupper(mb_substr($p, 0, 1)).'.')
            ->implode(' ');

        return $nickname
            ? "{$first} {$restInitials} ({$nickname})"
            : "{$first} {$restInitials}";
    }
}
