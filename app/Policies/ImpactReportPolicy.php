<?php

namespace App\Policies;

use App\Enums\RoleName;
use App\Models\Event;
use App\Models\ImpactReport;
use App\Models\User;

class ImpactReportPolicy
{
    public function create(User $user, Event $event): bool
    {
        return $event->foundation !== null && $event->foundation->hasActiveMember($user);
    }

    public function manage(User $user, ImpactReport $report): bool
    {
        if ($user->hasRole(RoleName::PLATFORM_ADMIN)) {
            return true;
        }

        return $report->foundation !== null && $report->foundation->hasActiveMember($user);
    }
}

