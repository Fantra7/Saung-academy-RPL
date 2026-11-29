<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Guardian;
use App\Models\IdCard;
use App\Models\Student;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use SimpleSoftwareIO\QrCode\Facades\QrCode;

class StudentController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('search', ''));
        $level = (string) $request->query('education_level', '');
        $status = (string) $request->query('status', '');

        $students = Student::query()
            ->with(['guardians', 'activeIdCard'])
            ->when($search !== '', function ($query) use ($search) {
                $needle = '%'.mb_strtolower($search).'%';
                $query->where(function ($q) use ($needle) {
                    $q->whereRaw('LOWER(full_name) LIKE ?', [$needle])
                        ->orWhereRaw('LOWER(nickname) LIKE ?', [$needle])
                        ->orWhereRaw('LOWER(nis) LIKE ?', [$needle]);
                });
            })
            ->when($level !== '', fn ($q) => $q->where('education_level', $level))
            ->when($status !== '', fn ($q) => $q->where('status', $status))
            ->latest()
            ->paginate(12)
            ->withQueryString();

        return view('admin.students.index', compact('students', 'search', 'level', 'status'));
    }

    public function create(): View
    {
        $guardians = Guardian::query()->orderBy('full_name')->get();
        $suggestedNis = $this->generateNextNis();

        return view('admin.students.create', compact('guardians', 'suggestedNis'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'nis' => ['required', 'string', 'max:30', Rule::unique('students', 'nis')],
            'full_name' => ['required', 'string', 'max:255'],
            'nickname' => ['nullable', 'string', 'max:100'],
            'education_level' => ['required', Rule::in(['TK', 'SD', 'SMP', 'SMA/SMK'])],
            'grade' => ['nullable', 'string', 'max:20'],
            'status' => ['required', Rule::in(['active', 'inactive'])],
            'guardian_ids' => ['nullable', 'array'],
            'guardian_ids.*' => ['integer', 'exists:guardians,id'],
            'primary_guardian_id' => ['nullable', 'integer', 'exists:guardians,id'],
        ]);

        $student = DB::transaction(function () use ($validated) {
            $student = Student::create([
                'nis' => $validated['nis'],
                'full_name' => $validated['full_name'],
                'nickname' => $validated['nickname'] ?? null,
                'education_level' => $validated['education_level'],
                'grade' => $validated['grade'] ?? null,
                'status' => $validated['status'],
            ]);

            $this->syncGuardians(
                $student,
                $validated['guardian_ids'] ?? [],
                $validated['primary_guardian_id'] ?? null,
            );

            $this->ensureActiveIdCard($student);

            return $student;
        });

        return redirect()
            ->route('admin.students.index')
            ->with('success', "Siswa {$student->full_name} berhasil ditambahkan beserta ID Card QR aktif.");
    }

    public function edit(Student $student): View
    {
        $student->load(['guardians', 'idCards' => fn ($q) => $q->latest('issued_at')]);
        $guardians = Guardian::query()->orderBy('full_name')->get();
        $selectedGuardianIds = $student->guardians->pluck('id')->all();
        $primaryGuardianId = $student->guardians->firstWhere('pivot.is_primary', true)?->id;

        return view('admin.students.edit', compact(
            'student',
            'guardians',
            'selectedGuardianIds',
            'primaryGuardianId',
        ));
    }

    public function update(Request $request, Student $student): RedirectResponse
    {
        $validated = $request->validate([
            'nis' => ['required', 'string', 'max:30', Rule::unique('students', 'nis')->ignore($student->id)],
            'full_name' => ['required', 'string', 'max:255'],
            'nickname' => ['nullable', 'string', 'max:100'],
            'education_level' => ['required', Rule::in(['TK', 'SD', 'SMP', 'SMA/SMK'])],
            'grade' => ['nullable', 'string', 'max:20'],
            'status' => ['required', Rule::in(['active', 'inactive'])],
            'guardian_ids' => ['nullable', 'array'],
            'guardian_ids.*' => ['integer', 'exists:guardians,id'],
            'primary_guardian_id' => ['nullable', 'integer', 'exists:guardians,id'],
        ]);

        DB::transaction(function () use ($student, $validated) {
            $student->update([
                'nis' => $validated['nis'],
                'full_name' => $validated['full_name'],
                'nickname' => $validated['nickname'] ?? null,
                'education_level' => $validated['education_level'],
                'grade' => $validated['grade'] ?? null,
                'status' => $validated['status'],
            ]);

            $this->syncGuardians(
                $student,
                $validated['guardian_ids'] ?? [],
                $validated['primary_guardian_id'] ?? null,
            );

            $this->ensureActiveIdCard($student);
        });

        return redirect()
            ->route('admin.students.index')
            ->with('success', "Data siswa {$student->full_name} berhasil diperbarui.");
    }

    public function destroy(Student $student): RedirectResponse
    {
        $name = $student->full_name;
        $student->delete();

        return redirect()
            ->route('admin.students.index')
            ->with('success', "Data siswa {$name} telah dihapus.");
    }

    /**
     * Deactivate current active ID card (lost/replaced) and issue a new active QR ID card.
     */
    public function reissueCard(Request $request, Student $student): RedirectResponse
    {
        $validated = $request->validate([
            'reason' => ['nullable', Rule::in(['lost', 'replaced'])],
        ]);

        $reason = $validated['reason'] ?? 'replaced';

        DB::transaction(function () use ($student, $reason) {
            $student->idCards()
                ->where('status', 'active')
                ->update(['status' => $reason]);

            IdCard::create([
                'student_id' => $student->id,
                'qr_code' => Str::uuid()->toString(),
                'status' => 'active',
                'issued_at' => now(),
            ]);
        });

        return redirect()
            ->back()
            ->with('success', "ID Card baru dengan QR Code unik berhasil diterbitkan untuk {$student->full_name}.");
    }

    /**
     * Render printable Student ID Card page with SVG QR Code (no GD required).
     */
    public function printCard(Student $student): View
    {
        $idCard = $this->ensureActiveIdCard($student);
        $student->load('guardians');

        $qrPayload = route('public.check-student', $idCard->qr_code);

        $qrSvg = QrCode::format('svg')
            ->size(170)
            ->margin(1)
            ->errorCorrection('M')
            ->generate($qrPayload);

        return view('admin.students.id-card', compact('student', 'idCard', 'qrSvg'));
    }

    private function syncGuardians(Student $student, array $guardianIds, ?int $primaryGuardianId): void
    {
        $guardianIds = array_values(array_unique(array_map('intval', $guardianIds)));

        if ($primaryGuardianId && ! in_array((int) $primaryGuardianId, $guardianIds, true)) {
            $guardianIds[] = (int) $primaryGuardianId;
        }

        if (! $primaryGuardianId && count($guardianIds) > 0) {
            $primaryGuardianId = $guardianIds[0];
        }

        $syncPayload = [];
        foreach ($guardianIds as $id) {
            $syncPayload[$id] = ['is_primary' => $id === (int) $primaryGuardianId];
        }

        $student->guardians()->sync($syncPayload);
    }

    private function ensureActiveIdCard(Student $student): IdCard
    {
        $activeCard = $student->idCards()->where('status', 'active')->latest('issued_at')->first();

        if ($activeCard) {
            return $activeCard;
        }

        return IdCard::create([
            'student_id' => $student->id,
            'qr_code' => Str::uuid()->toString(),
            'status' => 'active',
            'issued_at' => now(),
        ]);
    }

    private function generateNextNis(): string
    {
        $prefix = now()->format('Y');
        $latestNis = Student::withTrashed()
            ->where('nis', 'like', "{$prefix}%")
            ->orderByDesc('nis')
            ->value('nis');

        if ($latestNis && is_numeric($latestNis)) {
            return (string) ((int) $latestNis + 1);
        }

        return $prefix.'001';
    }
}
