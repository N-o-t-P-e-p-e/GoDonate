<?php

namespace App\Http\Controllers\Admin;

use App\Enums\DonationSubmissionStatus;
use App\Enums\EventStatus;
use App\Enums\FoundationStatus;
use App\Enums\ImpactReportStatus;
use App\Enums\ShipmentStatus;
use App\Http\Controllers\Controller;
use App\Models\Allocation;
use App\Models\Complaint;
use App\Models\Donation;
use App\Models\Event;
use App\Models\Foundation;
use App\Models\ImpactReport;
use App\Models\InventoryItem;
use App\Models\Shipment;
use App\Models\User;
use Illuminate\View\View;

class AdminDashboardController extends Controller
{
    public function __invoke(): View
    {
        $pendingFoundations = Foundation::whereIn('verification_status', [
            FoundationStatus::PENDING->value,
            FoundationStatus::UNDER_REVIEW->value,
        ])->latest()->limit(5)->get();

        $pendingEvents = Event::with('foundation')->whereIn('status', [
            EventStatus::SUBMITTED->value,
            EventStatus::UNDER_REVIEW->value,
        ])->latest()->limit(5)->get();

        $pendingDonations = Donation::with(['donor', 'items'])->whereIn('submission_status', [
            DonationSubmissionStatus::PENDING_REVIEW->value,
            DonationSubmissionStatus::UNDER_REVIEW->value,
        ])->latest()->limit(5)->get();

        $allocationsWithoutShipment = Allocation::whereDoesntHave('shipments')->count();
        $activeShipmentsCount = Shipment::whereIn('status', [
            ShipmentStatus::PREPARING->value,
            ShipmentStatus::READY_TO_SHIP->value,
            ShipmentStatus::SHIPPED->value,
            ShipmentStatus::IN_TRANSIT->value,
        ])->count();

        $stats = [
            'users' => User::count(),
            'pending_foundations' => Foundation::whereIn('verification_status', [FoundationStatus::PENDING->value, FoundationStatus::UNDER_REVIEW->value])->count(),
            'pending_events' => Event::whereIn('status', [EventStatus::SUBMITTED->value, EventStatus::UNDER_REVIEW->value])->count(),
            'pending_donations' => Donation::whereIn('submission_status', [DonationSubmissionStatus::PENDING_REVIEW->value, DonationSubmissionStatus::UNDER_REVIEW->value])->count(),
            'available_stock' => (int) InventoryItem::sum('quantity_available'),
            'dispatched_stock' => (int) InventoryItem::sum('quantity_dispatched'),
            'allocations_without_shipment' => $allocationsWithoutShipment,
            'active_shipments' => $activeShipmentsCount,
            'pending_reports' => ImpactReport::where('status', ImpactReportStatus::SUBMITTED->value)->count(),
            'open_complaints' => Complaint::where('status', 'open')->count(),
        ];

        $stats['total_verifications'] = $stats['pending_foundations'] + $stats['pending_events'] + $stats['pending_donations'];
        $stats['total_governance'] = $stats['pending_reports'] + $stats['open_complaints'];

        $recentShipments = Shipment::with(['allocation.event', 'allocation.foundation'])->latest()->limit(5)->get();

        return view('pages.admin.dashboard', compact(
            'stats',
            'recentShipments',
            'pendingFoundations',
            'pendingEvents',
            'pendingDonations'
        ));
    }
}
