<?php

namespace App\Policies;

use App\Enums\RoleName;
use App\Models\User;
use App\Models\VolunteerApplication;

class VolunteerApplicationPolicy
{
    public function view(User $user, VolunteerApplication $application): bool
    {
        if ($application->user_id === $user->id || $user->hasRole(RoleName::PLATFORM_ADMIN)) {
            return true;
        }

        $foundation = $application->opportunity?->event?->foundation;

        return $foundation !== null && $foundation->hasActiveMember($user);
    }

    public function withdraw(User $user, VolunteerApplication $application): bool
    {
        return $application->user_id === $user->id;
    }

    public function review(User $user, VolunteerApplication $application): bool
    {
        if ($user->hasRole(RoleName::PLATFORM_ADMIN)) {
            return true;
        }

        $foundation = $application->opportunity?->event?->foundation;

        return $foundation !== null && $foundation->hasActiveMember($user);
    }
}

