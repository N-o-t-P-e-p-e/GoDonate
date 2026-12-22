<?php

namespace App\Http\Controllers\Foundation;

use App\Enums\EventStatus;
use App\Enums\ShipmentStatus;
use App\Enums\VolunteerApplicationStatus;
use App\Http\Controllers\Controller;
use App\Models\Shipment;
use App\Models\VolunteerApplication;
use Illuminate\Http\Request;
use Illuminate\View\View;

class FoundationDashboardController extends Controller
{
    public function __invoke(Request $request): View
    {
        $foundation = $request->user()->activeFoundation();
        $foundation->load(['documents', 'events.requirements']);

        $events = $foundation->events()
            ->with(['location', 'requirements', 'volunteerOpportunities', 'impactReport'])
            ->latest()
            ->get();

        $shipments = Shipment::query()
            ->whereHas('allocation', fn ($q) => $q->where('foundation_id', $foundation->id))
            ->with(['allocation.event', 'items.inventoryItem'])
            ->latest()
            ->get();

        $actionableShipments = $shipments->filter(fn ($s) => in_array(
            $s->status,
            [ShipmentStatus::SHIPPED, ShipmentStatus::IN_TRANSIT, ShipmentStatus::DELIVERED],
            true
        ))->values();

        $pendingVolunteerApps = VolunteerApplication::query()
            ->whereHas('opportunity.event', fn ($q) => $q->where('foundation_id', $foundation->id))
            ->whereIn('status', [VolunteerApplicationStatus::APPLIED->value, VolunteerApplicationStatus::UNDER_REVIEW->value])
            ->with(['user', 'opportunity.event'])
            ->latest('applied_at')
            ->get();

        $eventsNeedingReport = $events->filter(fn ($ev) => $ev->status === EventStatus::PUBLISHED && $ev->impactReport === null)->values();
        $draftOrRevisionEvents = $events->filter(fn ($ev) => in_array($ev->status, [EventStatus::DRAFT, EventStatus::REVISION_REQUIRED], true))->values();

        $stats = [
            'active_events' => $events->where('status', EventStatus::PUBLISHED)->count(),
            'total_events' => $events->count(),
            'draft_or_revision' => $draftOrRevisionEvents->count(),
            'pending_volunteers' => $pendingVolunteerApps->count(),
            'incoming_shipments' => $shipments->filter(fn ($s) => in_array(
                $s->status,
                [ShipmentStatus::PREPARING, ShipmentStatus::READY_TO_SHIP, ShipmentStatus::SHIPPED, ShipmentStatus::IN_TRANSIT, ShipmentStatus::DELIVERED],
                true
            ))->count(),
            'awaiting_confirmation' => $actionableShipments->count(),
            'events_needing_report' => $eventsNeedingReport->count(),
            'completed_distributions' => $shipments->filter(fn ($s) => in_array(
                $s->status,
                [ShipmentStatus::CONFIRMED_RECEIVED, ShipmentStatus::COMPLETED],
                true
            ))->count(),
        ];

        return view('pages.foundation.dashboard', compact(
            'foundation',
            'events',
            'shipments',
            'actionableShipments',
            'pendingVolunteerApps',
            'eventsNeedingReport',
            'draftOrRevisionEvents',
            'stats'
        ));
    }

    public function profile(Request $request): View
    {
        $foundation = $request->user()->activeFoundation();
        $foundation->load(['documents', 'members.user']);

        return view('pages.foundation.profile', compact('foundation'));
    }
}
