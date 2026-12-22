<?php

namespace App\Http\Controllers\Admin;

use App\Enums\EventStatus;
use App\Http\Controllers\Controller;
use App\Models\Allocation;
use App\Models\Event;
use App\Services\AllocationService;
use App\Services\ShipmentService;
use DomainException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AllocationController extends Controller
{
    public function __construct(
        private AllocationService $allocationService,
        private ShipmentService $shipmentService
    ) {}

    public function index(): View
    {
        $events = Event::query()
            ->with(['foundation', 'location', 'requirements.category'])
            ->where('status', EventStatus::PUBLISHED->value)
            ->latest('published_at')
            ->get();

        $recommendations = [];
        foreach ($events as $event) {
            foreach ($event->requirements as $req) {
                if ($req->remainingQuantity() > 0) {
                    $recommendations[$req->id] = $this->allocationService->recommendInventoryForRequirement($req);
                }
            }
        }

        $allocations = Allocation::with(['event', 'foundation', 'items.inventoryItem', 'shipments'])
            ->latest('allocated_at')
            ->limit(15)
            ->get();

        return view('pages.admin.allocations.index', compact('events', 'recommendations', 'allocations'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'event_id' => ['required', 'uuid', 'exists:events,id'],
            'event_requirement_id' => ['required', 'uuid', 'exists:event_requirements,id'],
            'inventory_item_id' => ['required', 'uuid', 'exists:inventory_items,id'],
            'quantity' => ['required', 'integer', 'min:1'],
            'notes' => ['nullable', 'string', 'max:1000'],
            'auto_create_shipment' => ['nullable', 'boolean'],
            'destination_address' => ['nullable', 'string', 'max:1000'],
        ]);

        $event = Event::with('foundation.owner')->findOrFail($validated['event_id']);

        try {
            $allocation = $this->allocationService->allocate(
                $event,
                [[
                    'inventory_item_id' => $validated['inventory_item_id'],
                    'event_requirement_id' => $validated['event_requirement_id'],
                    'quantity' => $validated['quantity'],
                ]],
                $request->user(),
                $validated['notes'] ?? null
            );

            if ($request->boolean('auto_create_shipment')) {
                $shipment = $this->shipmentService->createFromAllocation(
                    $allocation,
                    ['destination_address' => $validated['destination_address'] ?? null],
                    $request->user()
                );

                return back()->with('success', "Alokasi {$allocation->allocation_code} & instruksi kirim {$shipment->shipment_code} berhasil dibuat — siap dikemas Donation Hub.");
            }
        } catch (DomainException $e) {
            return back()->with('error', $e->getMessage());
        }

        return back()->with('success', "Alokasi {$allocation->allocation_code} berhasil dibuat dan stok direservasi secara atomik.");
    }
}

