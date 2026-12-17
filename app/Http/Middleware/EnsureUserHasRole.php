<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureUserHasRole
{
    public function handle(Request $request, Closure $next, string ...$roles): Response
    {
        $user = $request->user();

        if (! $user) {
            return redirect()->route('login');
        }

        if ($user->status !== 'active') {
            abort(403, 'Akun Anda sedang tidak aktif.');
        }

        if (! $user->hasAnyRole($roles)) {
            abort(403, 'Anda tidak memiliki izin peran untuk mengakses halaman ini.');
        }

        return $next($request);
    }
}

