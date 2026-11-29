<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Guardian;
use App\Models\Student;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class GuardianController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('search', ''));

        $guardians = Guardian::query()
            ->with(['user', 'students'])
            ->when($search !== '', function ($query) use ($search) {
                $needle = '%'.mb_strtolower($search).'%';
                $query->where(function ($q) use ($needle) {
                    $q->whereRaw('LOWER(full_name) LIKE ?', [$needle])
                        ->orWhereRaw('LOWER(phone) LIKE ?', [$needle])
                        ->orWhereHas('user', fn ($uq) => $uq->whereRaw('LOWER(email) LIKE ?', [$needle]));
                });
            })
            ->latest()
            ->paginate(12)
            ->withQueryString();

        return view('admin.guardians.index', compact('guardians', 'search'));
    }

    public function create(): View
    {
        $students = Student::query()->orderBy('full_name')->get();

        return view('admin.guardians.create', compact('students'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'full_name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', Rule::unique('users', 'email')],
            'password' => ['required', 'string', 'min:6'],
            'phone' => ['required', 'string', 'max:30'],
            'relationship' => ['required', Rule::in(['Ayah', 'Ibu', 'Wali'])],
            'student_ids' => ['nullable', 'array'],
            'student_ids.*' => ['integer', 'exists:students,id'],
            'is_primary' => ['nullable', 'boolean'],
        ]);

        $guardian = DB::transaction(function () use ($validated, $request) {
            $user = User::create([
                'name' => $validated['full_name'],
                'email' => $validated['email'],
                'email_verified_at' => now(),
                'password' => $validated['password'],
                'role' => 'parent',
                'phone' => $validated['phone'],
            ]);

            $guardian = Guardian::create([
                'user_id' => $user->id,
                'full_name' => $validated['full_name'],
                'phone' => $validated['phone'],
                'relationship' => $validated['relationship'],
            ]);

            if (! empty($validated['student_ids'])) {
                $isPrimary = $request->boolean('is_primary', true);
                $syncData = [];
                foreach ($validated['student_ids'] as $studentId) {
                    $syncData[$studentId] = ['is_primary' => $isPrimary];
                }
                $guardian->students()->sync($syncData);
            }

            return $guardian;
        });

        return redirect()
            ->route('admin.guardians.index')
            ->with('success', "Akun & data Orang Tua {$guardian->full_name} berhasil ditambahkan.");
    }

    public function edit(Guardian $guardian): View
    {
        $guardian->load(['user', 'students']);
        $students = Student::query()->orderBy('full_name')->get();
        $selectedStudentIds = $guardian->students->pluck('id')->all();

        return view('admin.guardians.edit', compact('guardian', 'students', 'selectedStudentIds'));
    }

    public function update(Request $request, Guardian $guardian): RedirectResponse
    {
        $guardian->load('user');

        $validated = $request->validate([
            'full_name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', Rule::unique('users', 'email')->ignore($guardian->user_id)],
            'password' => ['nullable', 'string', 'min:6'],
            'phone' => ['required', 'string', 'max:30'],
            'relationship' => ['required', Rule::in(['Ayah', 'Ibu', 'Wali'])],
            'student_ids' => ['nullable', 'array'],
            'student_ids.*' => ['integer', 'exists:students,id'],
            'is_primary' => ['nullable', 'boolean'],
        ]);

        DB::transaction(function () use ($guardian, $validated, $request) {
            if ($guardian->user) {
                $userData = [
                    'name' => $validated['full_name'],
                    'email' => $validated['email'],
                    'phone' => $validated['phone'],
                ];
                if (! empty($validated['password'])) {
                    $userData['password'] = $validated['password'];
                }
                $guardian->user->update($userData);
            }

            $guardian->update([
                'full_name' => $validated['full_name'],
                'phone' => $validated['phone'],
                'relationship' => $validated['relationship'],
            ]);

            $isPrimary = $request->boolean('is_primary');
            $syncData = [];
            foreach ($validated['student_ids'] ?? [] as $studentId) {
                $syncData[$studentId] = ['is_primary' => $isPrimary];
            }
            $guardian->students()->sync($syncData);
        });

        return redirect()
            ->route('admin.guardians.index')
            ->with('success', "Data Orang Tua {$guardian->full_name} berhasil diperbarui.");
    }

    public function destroy(Guardian $guardian): RedirectResponse
    {
        $name = $guardian->full_name;
        DB::transaction(function () use ($guardian) {
            $user = $guardian->user;
            $guardian->delete();
            $user?->delete();
        });

        return redirect()
            ->route('admin.guardians.index')
            ->with('success', "Data Orang Tua {$name} telah dihapus.");
    }
}
