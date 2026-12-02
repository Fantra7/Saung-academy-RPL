<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\Student;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class AuthenticatedSessionController extends Controller
{
    public function create(): View|RedirectResponse
    {
        if (Auth::check()) {
            return redirect()->intended($this->redirectPathFor(Auth::user()));
        }

        $role = request()->query('role', 'student');
        $role = in_array($role, ['student', 'parent', 'mentor', 'admin'], true) ? $role : 'student';

        return view('auth.login', compact('role'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'email' => ['required', 'string'],
            'password' => ['required', 'string'],
        ], [
            'email.required' => 'Email atau NIS wajib diisi.',
            'password.required' => 'Kata sandi wajib diisi.',
        ]);

        $loginInput = trim($validated['email']);
        $resolvedEmail = $loginInput;

        if (! filter_var($loginInput, FILTER_VALIDATE_EMAIL)) {
            $student = Student::query()
                ->with('user')
                ->where('nis', $loginInput)
                ->first();

            if ($student?->user) {
                $resolvedEmail = $student->user->email;
            }
        }

        if (! Auth::attempt(['email' => $resolvedEmail, 'password' => $validated['password']], $request->boolean('remember'))) {
            return back()
                ->withInput($request->only('email', 'remember'))
                ->withErrors([
                    'email' => 'Email/NIS atau kata sandi belum sesuai.',
                ]);
        }

        $request->session()->regenerate();

        return redirect()->intended($this->redirectPathFor(Auth::user()));
    }

    public function destroy(Request $request): RedirectResponse
    {
        Auth::guard('web')->logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login')->with('status', 'Sesi Anda telah berakhir.');
    }

    private function redirectPathFor(?User $user): string
    {
        return match ($user?->role) {
            'admin' => route('admin.dashboard'),
            'mentor' => route('mentor.dashboard'),
            'parent' => route('parent.dashboard'),
            'student' => route('student.dashboard'),
            default => route('login'),
        };
    }
}
