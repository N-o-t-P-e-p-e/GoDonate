<?php

namespace App\Http\Controllers\Foundation;

use App\Enums\EventStatus;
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

        $events = $foundation->events()->with(['location', 'requirements', 'volunteerOpportunities'])->latest()->get();

        $shipments = Shipment::query()
            ->whereHas('allocation', fn ($q) => $q->where('foundation_id', $foundation->id))
            ->with(['allocation.event', 'items.inventoryItem'])
            ->latest()
            ->get();

        $pendingVolunteerApps = VolunteerApplication::query()
            ->whereHas('opportunity.event', fn ($q) => $q->where('foundation_id', $foundation->id))
            ->where('status', VolunteerApplicationStatus::APPLIED->value)
            ->count();

        $stats = [
            'active_events' => $events->where('status', EventStatus::PUBLISHED)->count(),
            'total_events' => $events->count(),
            'pending_volunteers' => $pendingVolunteerApps,
            'incoming_shipments' => $shipments->whereIn('status', ['preparing', 'ready_to_ship', 'shipped', 'in_transit', 'delivered'])->count(),
            'completed_distributions' => $shipments->whereIn('status', ['confirmed_received', 'completed'])->count(),
        ];

        return view('pages.foundation.dashboard', compact('foundation', 'events', 'shipments', 'stats'));
    }

    public function profile(Request $request): View
    {
        $foundation = $request->user()->activeFoundation();
        $foundation->load(['documents', 'members.user']);

        return view('pages.foundation.profile', compact('foundation'));
    }
}

