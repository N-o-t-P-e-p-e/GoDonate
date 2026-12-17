<?php

namespace App\Policies;

use App\Enums\RoleName;
use App\Models\Foundation;
use App\Models\User;

class FoundationPolicy
{
    public function manage(User $user, Foundation $foundation): bool
    {
        return $foundation->owner_user_id === $user->id
            || $foundation->hasActiveMember($user)
            || $user->hasRole(RoleName::PLATFORM_ADMIN);
    }

    public function viewDocument(User $user, Foundation $foundation): bool
    {
        return $this->manage($user, $foundation);
    }
}

