<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\Mentor;
use App\Models\Student;
use App\Models\Subject;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function index(): View
    {
        $courses = Course::query()
            ->with(['subject', 'mentor'])
            ->withCount(['enrollments' => fn ($q) => $q->where('status', 'active')])
            ->where('is_active', true)
            ->orderBy('education_level')
            ->orderBy('price')
            ->get();

        $subjects = Subject::query()
            ->withCount(['courses' => fn ($q) => $q->where('is_active', true)])
            ->orderBy('name')
            ->get();

        $stats = [
            'students' => Student::query()->where('status', 'active')->count(),
            'courses' => $courses->count(),
            'mentors' => Mentor::query()->count(),
            'subjects' => $subjects->count(),
        ];

        $educationLevels = ['Semua', 'TK', 'SD', 'SMP', 'SMA/SMK'];

        return view('welcome', compact('courses', 'subjects', 'stats', 'educationLevels'));
    }
}
