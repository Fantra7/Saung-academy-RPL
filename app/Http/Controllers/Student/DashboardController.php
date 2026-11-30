<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\ClassSession;
use App\Models\SessionNote;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(Request $request): View
    {
        $student = $request->user()->student;
        abort_if(! $student, 403, 'Data siswa belum terhubung dengan akun ini.');

        $student->load([
            'activeIdCard',
            'enrollments' => fn ($q) => $q->where('status', 'active')->with(['course.subject', 'course.mentor']),
        ]);

        $courseIds = $student->enrollments->pluck('course_id');
        $today = now()->toDateString();

        $todaySessions = ClassSession::query()
            ->with([
                'course.subject',
                'course.mentor',
                'attendances' => fn ($q) => $q->where('student_id', $student->id),
            ])
            ->whereIn('course_id', $courseIds)
            ->whereDate('session_date', $today)
            ->orderBy('start_time')
            ->get();

        $upcomingSessions = ClassSession::query()
            ->with(['course.subject', 'course.mentor'])
            ->whereIn('course_id', $courseIds)
            ->whereDate('session_date', '>', $today)
            ->whereIn('status', ['scheduled', 'ongoing'])
            ->orderBy('session_date')
            ->orderBy('start_time')
            ->limit(4)
            ->get();

        $notes = SessionNote::query()
            ->with(['classSession.course.subject', 'mentor'])
            ->where('student_id', $student->id)
            ->latest('created_at')
            ->limit(10)
            ->get();

        $recentAttendances = $student->attendances()
            ->with(['classSession.course.subject'])
            ->latest('id')
            ->limit(10)
            ->get();

        $averageScore = $notes->count() > 0 ? round($notes->avg('skor_pemahaman'), 1) : null;

        return view('student.dashboard', compact(
            'student',
            'todaySessions',
            'upcomingSessions',
            'notes',
            'recentAttendances',
            'averageScore',
        ));
    }
}