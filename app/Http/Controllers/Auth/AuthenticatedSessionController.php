<?php

namespace App\Http\Controllers\Auth;

use App\Enums\RoleName;
use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class AuthenticatedSessionController extends Controller
{
    public function create(): View
    {
        return view('pages.auth.login');
    }

    public function store(Request $request): RedirectResponse
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);

        if (! Auth::attempt($credentials, $request->boolean('remember'))) {
            return back()->withErrors([
                'email' => 'Email atau kata sandi tidak cocok.',
            ])->onlyInput('email');
        }

        $request->session()->regenerate();
        $user = $request->user();

        if ($user->hasRole(RoleName::PLATFORM_ADMIN)) {
            return redirect()->intended(route('admin.dashboard'));
        }
        if ($user->hasRole(RoleName::WAREHOUSE_OPERATOR)) {
            return redirect()->intended(route('warehouse.dashboard'));
        }
        if ($user->hasRole(RoleName::FOUNDATION_ADMIN) || $user->activeFoundation()) {
            return redirect()->intended(route('foundation.dashboard'));
        }
        if ($user->hasRole(RoleName::VOLUNTEER) && ! $user->hasRole(RoleName::DONOR)) {
            return redirect()->intended(route('volunteer.dashboard'));
        }

        return redirect()->intended(route('donor.dashboard'));
    }

    public function destroy(Request $request): RedirectResponse
    {
        Auth::guard('web')->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('home');
    }
}

