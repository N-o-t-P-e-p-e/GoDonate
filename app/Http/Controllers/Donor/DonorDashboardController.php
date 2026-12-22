<?php

namespace App\Http\Controllers\Donor;

use App\Enums\DonationSubmissionStatus;
use App\Enums\EventStatus;
use App\Enums\ShippingStatus;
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
            ->with([
                'items.category',
                'items.inventoryItems.allocationItems.allocation.shipments',
                'event.foundation',
                'warehouse',
            ])
            ->latest('created_at')
            ->get();

        $pendingReviewCount = $donations->filter(fn ($d) => in_array(
            $d->submission_status,
            [DonationSubmissionStatus::PENDING_REVIEW, DonationSubmissionStatus::UNDER_REVIEW],
            true
        ))->count();

        $needsTrackingDonations = $donations->filter(fn ($d) => $d->submission_status === DonationSubmissionStatus::APPROVED
            && in_array($d->shipping_status, [ShippingStatus::NOT_SHIPPED, ShippingStatus::WAITING_SHIPMENT], true)
            && blank($d->tracking_number));

        $needsRevisionDonations = $donations->filter(fn ($d) => $d->submission_status === DonationSubmissionStatus::REVISION_REQUIRED);

        $inProgressCount = $donations->filter(fn ($d) => $d->submission_status === DonationSubmissionStatus::APPROVED
            && in_array($d->shipping_status, [ShippingStatus::IN_TRANSIT, ShippingStatus::RECEIVED_AT_HUB, ShippingStatus::INSPECTED], true))->count();

        $stats = [
            'total_donations' => $donations->count(),
            'approved_donations' => $donations->where('submission_status', DonationSubmissionStatus::APPROVED)->count(),
            'pending_review' => $pendingReviewCount,
            'needs_tracking' => $needsTrackingDonations->count(),
            'in_progress' => $inProgressCount,
            'total_items_declared' => $donations->flatMap->items->sum('quantity_declared'),
            'total_items_actual' => $donations->flatMap->items->sum('quantity_actual'),
        ];

        $recommendedEvents = Event::query()
            ->with(['foundation', 'location', 'requirements'])
            ->where('status', EventStatus::PUBLISHED->value)
            ->latest('published_at')
            ->limit(3)
            ->get();

        $recentNotifications = $user->appNotifications()->limit(4)->get();

        return view('pages.donor.dashboard', compact(
            'donations',
            'needsTrackingDonations',
            'needsRevisionDonations',
            'stats',
            'recommendedEvents',
            'recentNotifications'
        ));
    }
}
