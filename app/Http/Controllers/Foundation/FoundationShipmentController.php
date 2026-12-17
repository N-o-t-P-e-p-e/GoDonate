<?php

namespace App\Http\Controllers\Foundation;

use App\Http\Controllers\Controller;
use App\Models\Shipment;
use App\Services\ShipmentService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class FoundationShipmentController extends Controller
{
    public function __construct(private ShipmentService $shipmentService) {}

    public function index(Request $request): View
    {
        $foundation = $request->user()->activeFoundation();

        $shipments = Shipment::query()
            ->whereHas('allocation', fn ($q) => $q->where('foundation_id', $foundation->id))
            ->with(['allocation.event', 'warehouse', 'items.inventoryItem', 'events'])
            ->latest()
            ->paginate(10);

        return view('pages.foundation.shipments.index', compact('foundation', 'shipments'));
    }

    public function confirmDelivery(Request $request, Shipment $shipment): RedirectResponse
    {
        Gate::authorize('confirmDelivery', $shipment);

        $validated = $request->validate([
            'has_discrepancy' => ['nullable', 'boolean'],
            'discrepancy_notes' => ['nullable', 'string', 'max:2000'],
            'received_quantities' => ['nullable', 'array'],
            'received_quantities.*' => ['integer', 'min:0'],
            'receipt_evidence' => ['nullable', 'file', 'mimes:jpg,jpeg,png,webp,pdf', 'max:5120'],
        ]);

        $this->shipmentService->confirmDelivery(
            $shipment,
            $validated,
            $request->user(),
            $request->file('receipt_evidence')
        );

        return back()->with('success', 'Konfirmasi penerimaan pengiriman berhasil dicatat.');
    }
}

