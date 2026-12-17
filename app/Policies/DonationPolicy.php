<?php

namespace App\Policies;

use App\Enums\RoleName;
use App\Models\Donation;
use App\Models\User;

class DonationPolicy
{
    public function view(User $user, Donation $donation): bool
    {
        return $donation->donor_id === $user->id
            || $user->hasAnyRole([RoleName::PLATFORM_ADMIN, RoleName::WAREHOUSE_OPERATOR]);
    }

    public function update(User $user, Donation $donation): bool
    {
        return $donation->donor_id === $user->id;
    }

    public function submitTracking(User $user, Donation $donation): bool
    {
        return $donation->donor_id === $user->id;
    }
}

