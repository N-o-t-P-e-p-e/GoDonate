<?php

namespace App\Http\Controllers\Donor;

use App\Enums\DonationSubmissionStatus;
use App\Enums\EventStatus;
use App\Http\Controllers\Controller;
use App\Models\Event;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DonorDashboardController extends Controller
{
    public function __invoke(Request $request): View
    {
        $user = $request->user();

        $donations = $user->donations()
            ->with(['items.category', 'event.foundation', 'warehouse'])
            ->latest('created_at')
            ->get();

        $stats = [
            'total_donations' => $donations->count(),
            'approved_donations' => $donations->where('submission_status', DonationSubmissionStatus::APPROVED)->count(),
            'total_items_declared' => $donations->flatMap->items->sum('quantity_declared'),
            'total_items_actual' => $donations->flatMap->items->sum('quantity_actual'),
        ];

        $savedEventIds = $user->savedItems()->where('saveable_type', 'event')->pluck('saveable_id');
        $savedEvents = Event::with(['foundation', 'location'])->whereIn('id', $savedEventIds)->limit(3)->get();

        $recommendedEvents = Event::query()
            ->with(['foundation', 'location', 'requirements'])
            ->where('status', EventStatus::PUBLISHED->value)
            ->latest('published_at')
            ->limit(3)
            ->get();

        $recentNotifications = $user->appNotifications()->limit(5)->get();

        return view('pages.donor.dashboard', compact(
            'donations',
            'stats',
            'savedEvents',
            'recommendedEvents',
            'recentNotifications'
        ));
    }
}

