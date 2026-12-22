<?php

namespace App\Http\Controllers\Warehouse;

use App\Enums\DonationSubmissionStatus;
use App\Enums\InspectionStatus;
use App\Enums\ShipmentStatus;
use App\Enums\ShippingStatus;
use App\Http\Controllers\Controller;
use App\Models\Donation;
use App\Models\DonationItem;
use App\Models\InventoryItem;
use App\Models\Shipment;
use Illuminate\View\View;

class WarehouseDashboardController extends Controller
{
    public function __invoke(): View
    {
        $actionableIncoming = Donation::with(['donor', 'items', 'warehouse'])
            ->where('submission_status', DonationSubmissionStatus::APPROVED->value)
            ->where('shipping_status', '!=', ShippingStatus::INSPECTED->value)
            ->latest('approved_at')
            ->limit(6)
            ->get();

        $pendingShipments = Shipment::with(['allocation.event', 'allocation.foundation', 'items.inventoryItem'])
            ->whereIn('status', [ShipmentStatus::PREPARING->value, ShipmentStatus::READY_TO_SHIP->value])
            ->latest()
            ->limit(6)
            ->get();

        $stats = [
            'incoming_transit' => Donation::where('submission_status', DonationSubmissionStatus::APPROVED->value)
                ->whereIn('shipping_status', [ShippingStatus::NOT_SHIPPED->value, ShippingStatus::WAITING_SHIPMENT->value, ShippingStatus::IN_TRANSIT->value])
                ->count(),
            'pending_inspection' => DonationItem::where('inspection_status', InspectionStatus::PENDING->value)
                ->whereHas('donation', fn ($q) => $q->where('submission_status', DonationSubmissionStatus::APPROVED->value))
                ->count(),
            'needs_receive_or_inspect' => Donation::where('submission_status', DonationSubmissionStatus::APPROVED->value)
                ->where('shipping_status', '!=', ShippingStatus::INSPECTED->value)
                ->count(),
            'available_stock' => (int) InventoryItem::sum('quantity_available'),
            'reserved_stock' => (int) InventoryItem::sum('quantity_reserved'),
            'dispatched_stock' => (int) InventoryItem::sum('quantity_dispatched'),
            'preparing_shipments' => Shipment::whereIn('status', [ShipmentStatus::PREPARING->value, ShipmentStatus::READY_TO_SHIP->value])->count(),
        ];

        $recentIncoming = $actionableIncoming;

        return view('pages.warehouse.dashboard', compact('stats', 'recentIncoming', 'pendingShipments'));
    }
}
