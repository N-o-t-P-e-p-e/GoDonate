<?php

namespace App\Policies;

use App\Enums\RoleName;
use App\Models\Shipment;
use App\Models\User;

class ShipmentPolicy
{
    public function confirmDelivery(User $user, Shipment $shipment): bool
    {
        $foundation = $shipment->allocation?->foundation;

        return ($foundation !== null && $foundation->hasActiveMember($user))
            || $user->hasRole(RoleName::PLATFORM_ADMIN);
    }
}

