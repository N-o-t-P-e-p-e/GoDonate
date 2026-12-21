<?php

namespace App\Policies;

use App\Enums\DonationSubmissionStatus;
use App\Enums\RoleName;
use App\Enums\ShippingStatus;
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

    /**
     * Donors may only enter shipping details once the donation is approved and
     * before the hub has received it. Allowing it later would move an already
     * received/inspected donation back to "in transit".
     */
    public function submitTracking(User $user, Donation $donation): bool
    {
        return $donation->donor_id === $user->id
            && $donation->submission_status === DonationSubmissionStatus::APPROVED
            && in_array($donation->shipping_status, [
                ShippingStatus::NOT_SHIPPED,
                ShippingStatus::WAITING_SHIPMENT,
                ShippingStatus::IN_TRANSIT,
            ], true);
    }
}

