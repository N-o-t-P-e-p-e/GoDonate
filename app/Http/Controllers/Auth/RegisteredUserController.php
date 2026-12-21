<?php

namespace App\Http\Controllers\Auth;

use App\Enums\RoleName;
use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\UserProfile;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rules\Password;
use Illuminate\View\View;

class RegisteredUserController extends Controller
{
    public function create(): View
    {
        return view('pages.auth.register');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:users,email'],
            'phone' => ['nullable', 'string', 'max:40'],
            'password' => ['required', 'confirmed', Password::defaults()],
            'primary_intent' => ['nullable', 'in:donor,volunteer,foundation'],
        ]);

        $user = DB::transaction(function () use ($validated): User {
            $user = User::create([
                'name' => $validated['name'],
                'email' => $validated['email'],
                'phone' => $validated['phone'] ?? null,
                'password' => $validated['password'],
                'status' => 'active',
                'email_verified_at' => now(),
            ]);

            UserProfile::create([
                'user_id' => $user->id,
                'skills' => [],
                'notification_preferences' => ['in_app' => true, 'email' => true],
            ]);

            $user->assignRole(RoleName::DONOR);
            if (($validated['primary_intent'] ?? 'donor') === 'volunteer') {
                $user->assignRole(RoleName::VOLUNTEER);
            }

            return $user;
        });

        event(new Registered($user));
        Auth::login($user);
        $request->session()->regenerate();

        // Send people back to the page they were trying to reach (e.g. the donation form)
        // before the intent-based default.
        if (($validated['primary_intent'] ?? 'donor') === 'foundation') {
            return redirect()->intended(route('foundation.register'));
        }
        if (($validated['primary_intent'] ?? 'donor') === 'volunteer') {
            return redirect()->intended(route('volunteer.dashboard'));
        }

        return redirect()->intended(route('donor.dashboard'));
    }
}

