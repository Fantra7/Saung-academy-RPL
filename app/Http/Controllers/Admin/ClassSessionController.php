<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ClassSession;
use App\Models\Course;
use App\Models\Mentor;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class ClassSessionController extends Controller
{
    public function index(Request $request): View
    {
        $date = (string) $request->query('date', '');
        $status = (string) $request->query('status', '');
        $courseId = (string) $request->query('course_id', '');

        $sessions = ClassSession::query()
            ->with(['course.subject', 'mentor'])
            ->withCount([
                'attendances as present_count' => fn ($q) => $q->whereNotNull('check_in_at'),
            ])
            ->when($date !== '', fn ($q) => $q->whereDate('session_date', $date))
            ->when($status !== '', fn ($q) => $q->where('status', $status))
            ->when($courseId !== '', fn ($q) => $q->where('course_id', $courseId))
            ->orderByDesc('session_date')
            ->orderBy('start_time')
            ->paginate(15)
            ->withQueryString();

        $courses = Course::query()->where('is_active', true)->orderBy('name')->get();

        return view('admin.class-sessions.index', compact('sessions', 'courses', 'date', 'status', 'courseId'));
    }

    public function create(): View
    {
        $courses = Course::query()->with('mentor')->where('is_active', true)->orderBy('name')->get();
        $mentors = Mentor::query()->orderBy('full_name')->get();

        return view('admin.class-sessions.create', compact('courses', 'mentors'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'course_id' => ['required', 'integer', 'exists:courses,id'],
            'mentor_id' => ['required', 'integer', 'exists:mentors,id'],
            'session_date' => ['required', 'date'],
            'start_time' => ['required', 'date_format:H:i'],
            'end_time' => ['required', 'date_format:H:i', 'after:start_time'],
            'topic' => ['nullable', 'string', 'max:255'],
            'status' => ['required', Rule::in(['scheduled', 'ongoing', 'completed', 'cancelled'])],
        ]);

        ClassSession::create($validated);

        return redirect()
            ->route('admin.class-sessions.index')
            ->with('success', 'Sesi pertemuan berhasil dijadwalkan.');
    }

    public function edit(ClassSession $classSession): View
    {
        $courses = Course::query()->with('mentor')->where('is_active', true)->orderBy('name')->get();
        $mentors = Mentor::query()->orderBy('full_name')->get();

        return view('admin.class-sessions.edit', compact('classSession', 'courses', 'mentors'));
    }

    public function update(Request $request, ClassSession $classSession): RedirectResponse
    {
        $validated = $request->validate([
            'course_id' => ['required', 'integer', 'exists:courses,id'],
            'mentor_id' => ['required', 'integer', 'exists:mentors,id'],
            'session_date' => ['required', 'date'],
            'start_time' => ['required', 'date_format:H:i'],
            'end_time' => ['required', 'date_format:H:i', 'after:start_time'],
            'topic' => ['nullable', 'string', 'max:255'],
            'status' => ['required', Rule::in(['scheduled', 'ongoing', 'completed', 'cancelled'])],
        ]);

        $classSession->update($validated);

        return redirect()
            ->route('admin.class-sessions.index')
            ->with('success', 'Sesi pertemuan berhasil diperbarui.');
    }

    public function updateStatus(Request $request, ClassSession $classSession): RedirectResponse
    {
        $validated = $request->validate([
            'status' => ['required', Rule::in(['scheduled', 'ongoing', 'completed', 'cancelled'])],
        ]);

        $classSession->update(['status' => $validated['status']]);

        return redirect()
            ->back()
            ->with('success', 'Status sesi berhasil diperbarui.');
    }

    public function destroy(ClassSession $classSession): RedirectResponse
    {
        $classSession->delete();

        return redirect()
            ->route('admin.class-sessions.index')
            ->with('success', 'Sesi pertemuan berhasil dihapus.');
    }
}
