<?php

namespace App\Policies;

use App\Enums\RoleName;
use App\Models\Event;
use App\Models\User;

class EventPolicy
{
    public function manage(User $user, Event $event): bool
    {
        if ($user->hasRole(RoleName::PLATFORM_ADMIN)) {
            return true;
        }

        return $event->foundation !== null && $event->foundation->hasActiveMember($user);
    }
}

