<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureFoundationAccess
{
    public function handle(Request $request, Closure $next, string $requireApproved = 'false'): Response
    {
        $user = $request->user();

        if (! $user) {
            return redirect()->route('login');
        }

        $foundation = $user->activeFoundation();

        if (! $foundation) {
            return redirect()->route('foundation.register')
                ->with('warning', 'Silakan daftarkan organisasi yayasan Anda terlebih dahulu.');
        }

        if ($requireApproved === 'true' && ! $foundation->isApproved()) {
            return redirect()->route('foundation.dashboard')
                ->with('warning', 'Yayasan Anda harus berstatus Terverifikasi sebelum mengakses fitur ini.');
        }

        $request->attributes->set('currentFoundation', $foundation);

        return $next($request);
    }
}

