<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Attendance;
use App\Models\ClassSession;
use App\Models\Course;
use App\Models\Guardian;
use App\Models\Mentor;
use App\Models\Student;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $today = now()->toDateString();

        $stats = [
            'students_active' => Student::query()->where('status', 'active')->count(),
            'guardians_total' => Guardian::query()->count(),
            'mentors_total' => Mentor::query()->count(),
            'courses_active' => Course::query()->where('is_active', true)->count(),
            'sessions_today' => ClassSession::query()->whereDate('session_date', $today)->count(),
            'attendances_today' => Attendance::query()
                ->whereHas('classSession', fn ($q) => $q->whereDate('session_date', $today))
                ->whereNotNull('check_in_at')
                ->count(),
        ];

        $todaySessions = ClassSession::query()
            ->with(['course.subject', 'mentor', 'attendances'])
            ->withCount([
                'attendances as checked_in_count' => fn ($q) => $q->whereNotNull('check_in_at'),
                'attendances as checked_out_count' => fn ($q) => $q->whereNotNull('check_out_at'),
            ])
            ->whereDate('session_date', $today)
            ->orderBy('start_time')
            ->get();

        $recentAttendances = Attendance::query()
            ->with(['student', 'classSession.course'])
            ->whereHas('classSession', fn ($q) => $q->whereDate('session_date', $today))
            ->latest('updated_at')
            ->limit(10)
            ->get();

        return view('admin.dashboard', compact('stats', 'todaySessions', 'recentAttendances'));
    }
}
