<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Models\Enrollment;
use App\Models\Guardian;
use App\Models\IdCard;
use App\Models\Mentor;
use App\Models\Student;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class RegisterController extends Controller
{
    private const PUBLIC_ROLES = ['student', 'parent', 'mentor'];

    public function showRegistrationForm(Request $request): View
    {
        $requestedRole = old('role', $request->query('role', 'student'));
        $role = in_array($requestedRole, self::PUBLIC_ROLES, true) ? $requestedRole : 'student';
        $courses = Course::active()->orderBy('name')->get(['id', 'name', 'education_level']);

        return view('auth.register', compact('courses', 'role'));
    }

    public function register(Request $request): RedirectResponse
    {
        $role = (string) $request->input('role');
        $rules = [
            'role' => ['required', Rule::in(self::PUBLIC_ROLES)],
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', Rule::unique('users', 'email')],
            'phone' => ['required', 'string', 'max:30'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ];

        if ($role === 'student') {
            $rules += [
                'education_level' => ['required', Rule::in(['TK', 'SD', 'SMP', 'SMA/SMK'])],
                'school_name' => ['required', 'string', 'max:255'],
                'course_id' => ['nullable', Rule::exists('courses', 'id')->where('is_active', true)->whereNull('deleted_at')],
                'parent_name' => ['nullable', 'string', 'max:255'],
                'parent_phone' => ['nullable', 'required_with:parent_name', 'string', 'max:30'],
            ];
        } elseif ($role === 'parent') {
            $rules += [
                'relationship' => ['required', Rule::in(['Ayah', 'Ibu', 'Wali'])],
                'student_nis' => ['nullable', Rule::exists('students', 'nis')->whereNull('deleted_at')],
            ];
        } elseif ($role === 'mentor') {
            $rules += [
                'specialization' => ['required', 'string', 'max:255'],
                'education' => ['nullable', 'string', 'max:255'],
            ];
        }

        $validated = $request->validate($rules, [
            'role.in' => 'Pilih jenis akun yang tersedia.',
            'name.required' => 'Nama lengkap perlu diisi.',
            'name.string' => 'Nama lengkap harus berupa teks.',
            'name.max' => 'Nama lengkap maksimal 255 karakter.',
            'email.required' => 'Email perlu diisi.',
            'email.string' => 'Email harus berupa teks.',
            'email.email' => 'Masukkan alamat email yang valid.',
            'email.max' => 'Email maksimal 255 karakter.',
            'email.unique' => 'Email ini sudah digunakan. Coba masuk atau gunakan email lain.',
            'phone.required' => 'Nomor HP perlu diisi.',
            'phone.string' => 'Nomor HP harus berupa teks.',
            'phone.max' => 'Nomor HP maksimal 30 karakter.',
            'password.required' => 'Kata sandi perlu diisi.',
            'password.string' => 'Kata sandi harus berupa teks.',
            'password.min' => 'Kata sandi minimal 8 karakter.',
            'password.confirmed' => 'Konfirmasi kata sandi belum sama.',
            'education_level.required' => 'Pilih jenjang sekolah.',
            'education_level.in' => 'Pilih jenjang sekolah yang tersedia.',
            'school_name.required' => 'Nama sekolah perlu diisi.',
            'school_name.string' => 'Nama sekolah harus berupa teks.',
            'school_name.max' => 'Nama sekolah maksimal 255 karakter.',
            'course_id.exists' => 'Kelas yang dipilih sudah tidak tersedia.',
            'parent_name.string' => 'Nama orang tua harus berupa teks.',
            'parent_name.max' => 'Nama orang tua maksimal 255 karakter.',
            'parent_phone.required_with' => 'Isi nomor HP orang tua jika nama orang tua dicantumkan.',
            'parent_phone.string' => 'Nomor HP orang tua harus berupa teks.',
            'parent_phone.max' => 'Nomor HP orang tua maksimal 30 karakter.',
            'relationship.required' => 'Pilih hubungan Anda dengan siswa.',
            'relationship.in' => 'Pilih Ayah, Ibu, atau Wali.',
            'student_nis.exists' => 'NIS tidak ditemukan. Periksa kembali nomor tersebut.',
            'specialization.required' => 'Bidang yang diajarkan perlu diisi.',
            'specialization.string' => 'Bidang yang diajarkan harus berupa teks.',
            'specialization.max' => 'Bidang yang diajarkan maksimal 255 karakter.',
            'education.string' => 'Pendidikan terakhir harus berupa teks.',
            'education.max' => 'Pendidikan terakhir maksimal 255 karakter.',
        ], [
            'name' => 'nama lengkap',
            'email' => 'email',
            'phone' => 'nomor HP',
            'password' => 'kata sandi',
            'password_confirmation' => 'konfirmasi kata sandi',
            'school_name' => 'nama sekolah',
            'course_id' => 'kelas',
            'parent_name' => 'nama orang tua',
            'parent_phone' => 'nomor HP orang tua',
            'student_nis' => 'NIS siswa',
            'specialization' => 'bidang keahlian',
            'education' => 'pendidikan terakhir',
        ]);

        $user = DB::transaction(function () use ($validated, $role): User {
            $user = User::create([
                'name' => $validated['name'],
                'email' => $validated['email'],
                'phone' => $validated['phone'],
                'password' => $validated['password'],
                'role' => $role,
            ]);

            if ($role === 'student') {
                $student = Student::create([
                    'user_id' => $user->id,
                    'nis' => $this->generateNis(),
                    'full_name' => $validated['name'],
                    'education_level' => $validated['education_level'],
                    'school_name' => $validated['school_name'],
                    'status' => 'active',
                ]);

                IdCard::create([
                    'student_id' => $student->id,
                    'qr_code' => Str::uuid()->toString(),
                    'status' => 'active',
                    'issued_at' => now(),
                ]);

                if (! empty($validated['course_id'])) {
                    Enrollment::create([
                        'student_id' => $student->id,
                        'course_id' => $validated['course_id'],
                        'enrolled_at' => now(),
                        'status' => 'active',
                    ]);
                }

                if (! empty($validated['parent_name'])) {
                    $guardian = Guardian::create([
                        'user_id' => null,
                        'full_name' => $validated['parent_name'],
                        'phone' => $validated['parent_phone'],
                        'relationship' => 'Wali',
                    ]);

                    $student->guardians()->attach($guardian->id, ['is_primary' => true]);
                }
            } elseif ($role === 'parent') {
                $guardian = Guardian::create([
                    'user_id' => $user->id,
                    'full_name' => $validated['name'],
                    'phone' => $validated['phone'],
                    'relationship' => $validated['relationship'],
                ]);

                if (! empty($validated['student_nis'])) {
                    $student = Student::query()->where('nis', $validated['student_nis'])->firstOrFail();
                    $student->guardians()->syncWithoutDetaching([
                        $guardian->id => ['is_primary' => $student->guardians()->doesntExist()],
                    ]);
                }
            } else {
                Mentor::create([
                    'user_id' => $user->id,
                    'full_name' => $validated['name'],
                    'specialty' => $validated['specialization'],
                    'phone' => $validated['phone'],
                    'education' => $validated['education'] ?? null,
                ]);
            }

            return $user;
        });

        Auth::login($user);
        $request->session()->regenerate();

        $dashboard = match ($role) {
            'student' => 'student.dashboard',
            'parent' => 'parent.dashboard',
            default => 'mentor.dashboard',
        };

        return redirect()->route($dashboard)->with('success', "Selamat datang, {$user->name}! Akun Anda sudah siap.");
    }

    private function generateNis(): string
    {
        do {
            $nis = 'SA'.now()->format('Y').random_int(1000, 9999);
        } while (Student::withTrashed()->where('nis', $nis)->exists());

        return $nis;
    }
}
