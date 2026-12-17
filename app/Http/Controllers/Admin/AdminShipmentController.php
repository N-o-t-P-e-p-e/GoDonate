<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Allocation;
use App\Models\Shipment;
use App\Services\ShipmentService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AdminShipmentController extends Controller
{
    public function __construct(private ShipmentService $shipmentService) {}

    public function index(): View
    {
        $pendingAllocations = Allocation::with(['event.location', 'foundation', 'items.inventoryItem'])
            ->whereDoesntHave('shipments')
            ->latest('allocated_at')
            ->get();

        $shipments = Shipment::with(['allocation.event', 'allocation.foundation', 'warehouse', 'items.inventoryItem', 'events'])
            ->latest()
            ->paginate(15);

        return view('pages.admin.shipments.index', compact('pendingAllocations', 'shipments'));
    }

    public function store(Request $request, Allocation $allocation): RedirectResponse
    {
        $validated = $request->validate([
            'destination_address' => ['nullable', 'string', 'max:1000'],
            'courier_name' => ['nullable', 'string', 'max:120'],
            'tracking_number' => ['nullable', 'string', 'max:120'],
        ]);

        $shipment = $this->shipmentService->createFromAllocation($allocation, $validated, $request->user());

        return back()->with('success', "Pengiriman {$shipment->shipment_code} berhasil dibuat dan siap dikemas gudang.");
    }
}

