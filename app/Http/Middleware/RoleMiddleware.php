<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class RoleMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next, string ...$roles): Response
    {
        $user = $request->user();

        if (! $user) {
            return redirect()->route('login');
        }

        if (! in_array($user->role, $roles, true)) {
            if ($request->expectsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Anda tidak memiliki akses untuk fitur ini.',
                ], 403);
            }

            return redirect()->to(match ($user->role) {
                'admin' => route('admin.dashboard'),
                'mentor' => route('mentor.dashboard'),
                'parent' => route('parent.dashboard'),
                default => route('login'),
            })->with('error', 'Anda tidak memiliki izin mengakses halaman tersebut.');
        }

        return $next($request);
    }
}
