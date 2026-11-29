<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Models\Enrollment;
use App\Models\Student;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class EnrollmentController extends Controller
{
    public function index(Request $request): View
    {
        $courseId = (string) $request->query('course_id', '');
        $status = (string) $request->query('status', '');

        $enrollments = Enrollment::query()
            ->with(['student', 'course.subject', 'course.mentor'])
            ->when($courseId !== '', fn ($q) => $q->where('course_id', $courseId))
            ->when($status !== '', fn ($q) => $q->where('status', $status))
            ->latest('enrolled_at')
            ->paginate(15)
            ->withQueryString();

        $courses = Course::query()->where('is_active', true)->orderBy('name')->get();
        $students = Student::query()->where('status', 'active')->orderBy('full_name')->get();

        return view('admin.enrollments.index', compact('enrollments', 'courses', 'students', 'courseId', 'status'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'student_id' => ['required', 'integer', 'exists:students,id'],
            'course_id' => ['required', 'integer', 'exists:courses,id'],
            'status' => ['required', Rule::in(['active', 'completed', 'dropped'])],
        ]);

        $existing = Enrollment::withTrashed()
            ->where('student_id', $validated['student_id'])
            ->where('course_id', $validated['course_id'])
            ->first();

        if ($existing) {
            if ($existing->trashed()) {
                $existing->restore();
            }
            $existing->update([
                'status' => $validated['status'],
                'enrolled_at' => now(),
            ]);

            return redirect()
                ->route('admin.enrollments.index')
                ->with('success', 'Pendaftaran siswa ke kelas berhasil diperbarui.');
        }

        Enrollment::create([
            'student_id' => $validated['student_id'],
            'course_id' => $validated['course_id'],
            'enrolled_at' => now(),
            'status' => $validated['status'],
        ]);

        return redirect()
            ->route('admin.enrollments.index')
            ->with('success', 'Siswa berhasil didaftarkan ke kelas.');
    }

    public function update(Request $request, Enrollment $enrollment): RedirectResponse
    {
        $validated = $request->validate([
            'status' => ['required', Rule::in(['active', 'completed', 'dropped'])],
        ]);

        $enrollment->update($validated);

        return redirect()
            ->route('admin.enrollments.index')
            ->with('success', 'Status pendaftaran berhasil diperbarui.');
    }

    public function destroy(Enrollment $enrollment): RedirectResponse
    {
        $enrollment->delete();

        return redirect()
            ->route('admin.enrollments.index')
            ->with('success', 'Pendaftaran siswa telah dihapus.');
    }
}
