<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Models\Mentor;
use App\Models\Subject;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class CourseController extends Controller
{
    public function index(Request $request): View
    {
        $level = (string) $request->query('education_level', '');

        $courses = Course::query()
            ->with(['subject', 'mentor'])
            ->withCount(['enrollments' => fn ($q) => $q->where('status', 'active'), 'classSessions'])
            ->when($level !== '', fn ($q) => $q->where('education_level', $level))
            ->latest()
            ->paginate(12)
            ->withQueryString();

        return view('admin.courses.index', compact('courses', 'level'));
    }

    public function create(): View
    {
        $subjects = Subject::query()->orderBy('name')->get();
        $mentors = Mentor::query()->orderBy('full_name')->get();

        return view('admin.courses.create', compact('subjects', 'mentors'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'subject_id' => ['required', 'integer', 'exists:subjects,id'],
            'mentor_id' => ['required', 'integer', 'exists:mentors,id'],
            'name' => ['required', 'string', 'max:255'],
            'education_level' => ['required', Rule::in(['TK', 'SD', 'SMP', 'SMA/SMK'])],
            'price' => ['required', 'numeric', 'min:0'],
            'total_sessions' => ['required', 'integer', 'min:1', 'max:200'],
            'schedule_info' => ['nullable', 'string', 'max:255'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        $validated['is_active'] = $request->boolean('is_active');

        Course::create($validated);

        return redirect()
            ->route('admin.courses.index')
            ->with('success', 'Kelas / Program berhasil dibuat.');
    }

    public function edit(Course $course): View
    {
        $subjects = Subject::query()->orderBy('name')->get();
        $mentors = Mentor::query()->orderBy('full_name')->get();

        return view('admin.courses.edit', compact('course', 'subjects', 'mentors'));
    }

    public function update(Request $request, Course $course): RedirectResponse
    {
        $validated = $request->validate([
            'subject_id' => ['required', 'integer', 'exists:subjects,id'],
            'mentor_id' => ['required', 'integer', 'exists:mentors,id'],
            'name' => ['required', 'string', 'max:255'],
            'education_level' => ['required', Rule::in(['TK', 'SD', 'SMP', 'SMA/SMK'])],
            'price' => ['required', 'numeric', 'min:0'],
            'total_sessions' => ['required', 'integer', 'min:1', 'max:200'],
            'schedule_info' => ['nullable', 'string', 'max:255'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        $validated['is_active'] = $request->boolean('is_active');

        $course->update($validated);

        return redirect()
            ->route('admin.courses.index')
            ->with('success', 'Data kelas / program berhasil diperbarui.');
    }

    public function destroy(Course $course): RedirectResponse
    {
        $course->delete();

        return redirect()
            ->route('admin.courses.index')
            ->with('success', 'Kelas / program telah dihapus.');
    }
}
