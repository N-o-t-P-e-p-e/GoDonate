<?php

namespace App\Http\Controllers\Warehouse;

use App\Http\Controllers\Controller;
use App\Models\Shipment;
use App\Services\ShipmentService;
use DomainException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class WarehouseShipmentController extends Controller
{
    public function __construct(private ShipmentService $shipmentService) {}

    public function index(): View
    {
        $shipments = Shipment::with(['allocation.event', 'allocation.foundation', 'warehouse', 'items.inventoryItem', 'events'])
            ->latest()
            ->paginate(15);

        return view('pages.warehouse.shipments.index', compact('shipments'));
    }

    public function dispatch(Request $request, Shipment $shipment): RedirectResponse
    {
        $validated = $request->validate([
            'courier_name' => ['required', 'string', 'max:120'],
            'tracking_number' => ['required', 'string', 'max:120'],
            'dispatch_evidence' => ['nullable', 'file', 'mimes:jpg,jpeg,png,webp,pdf', 'max:5120'],
        ]);

        try {
            $this->shipmentService->dispatch(
                $shipment,
                $validated,
                $request->user(),
                $request->file('dispatch_evidence')
            );
        } catch (DomainException $e) {
            return back()->with('error', $e->getMessage());
        }

        return back()->with('success', "Pengiriman {$shipment->shipment_code} telah diberangkatkan.");
    }
}

