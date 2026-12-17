<?php

namespace App\Services;

use App\Enums\AllocationStatus;
use App\Enums\InventoryTransactionType;
use App\Enums\ShipmentStatus;
use App\Models\Allocation;
use App\Models\Complaint;
use App\Models\InventoryItem;
use App\Models\InventoryTransaction;
use App\Models\Shipment;
use App\Models\ShipmentEvent;
use App\Models\ShipmentItem;
use App\Models\User;
use DomainException;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class ShipmentService
{
    public function __construct(
        private AuditLogService $auditLog,
        private NotificationService $notifications
    ) {}

    public function createFromAllocation(Allocation $allocation, array $data, User $actor): Shipment
    {
        return DB::transaction(function () use ($allocation, $data, $actor): Shipment {
            $allocation->loadMissing(['items.inventoryItem', 'event.location', 'foundation']);

            $firstItem = $allocation->items->first()?->inventoryItem;
            $warehouseId = $data['warehouse_id'] ?? $firstItem?->warehouse_id;
            $location = $allocation->event->location;
            $defaultAddress = $location
                ? collect([$location->address, $location->village, $location->district, $location->regency, $location->province])->filter()->implode(', ')
                : $allocation->foundation->address;

            $shipment = Shipment::create([
                'shipment_code' => $this->generateShipmentCode(),
                'allocation_id' => $allocation->id,
                'warehouse_id' => $warehouseId,
                'destination_address' => $data['destination_address'] ?? $defaultAddress,
                'courier_name' => $data['courier_name'] ?? null,
                'tracking_number' => $data['tracking_number'] ?? null,
                'status' => ShipmentStatus::PREPARING,
            ]);

            foreach ($allocation->items as $allocItem) {
                ShipmentItem::create([
                    'shipment_id' => $shipment->id,
                    'inventory_item_id' => $allocItem->inventory_item_id,
                    'quantity' => $allocItem->quantity,
                ]);
            }

            ShipmentEvent::create([
                'shipment_id' => $shipment->id,
                'status' => ShipmentStatus::PREPARING->value,
                'description' => 'Pengiriman dibuat dan barang sedang dikemas di Donation Hub.',
                'location' => $shipment->warehouse?->name,
                'recorded_by' => $actor->id,
                'recorded_at' => now(),
            ]);

            $allocation->update(['status' => AllocationStatus::PREPARING]);

            $this->auditLog->record('shipment.created', $shipment, null, [
                'shipment_code' => $shipment->shipment_code,
                'allocation_id' => $allocation->id,
            ], $actor);

            return $shipment->fresh(['items.inventoryItem', 'events']);
        });
    }

    public function dispatch(Shipment $shipment, array $data, User $operator, ?UploadedFile $evidence = null): Shipment
    {
        return DB::transaction(function () use ($shipment, $data, $operator, $evidence): Shipment {
            $shipment->loadMissing(['items', 'allocation.event', 'allocation.foundation.owner']);

            if (in_array($shipment->status, [ShipmentStatus::SHIPPED, ShipmentStatus::CONFIRMED_RECEIVED, ShipmentStatus::COMPLETED], true)) {
                throw new DomainException('Pengiriman ini sudah dikirim sebelumnya.');
            }

            foreach ($shipment->items as $shipItem) {
                /** @var InventoryItem $inventory */
                $inventory = InventoryItem::whereKey($shipItem->inventory_item_id)->lockForUpdate()->firstOrFail();

                if ($inventory->quantity_reserved < $shipItem->quantity) {
                    throw new DomainException("Stok reservasi {$inventory->item_name} tidak mencukupi untuk pengiriman.");
                }

                $inventory->quantity_reserved -= $shipItem->quantity;
                $inventory->quantity_dispatched += $shipItem->quantity;
                $inventory->refreshDerivedStatus();
                $inventory->save();

                InventoryTransaction::create([
                    'inventory_item_id' => $inventory->id,
                    'transaction_type' => InventoryTransactionType::DISPATCH,
                    'quantity' => $shipItem->quantity,
                    'reference_type' => 'shipment',
                    'reference_id' => $shipment->id,
                    'performed_by' => $operator->id,
                    'notes' => "Dikirim melalui {$shipment->shipment_code}",
                    'created_at' => now(),
                ]);
            }

            $evidencePath = $evidence ? $evidence->store('shipments/dispatch', 'public') : $shipment->dispatch_evidence_path;

            $shipment->update([
                'courier_name' => $data['courier_name'] ?? $shipment->courier_name,
                'tracking_number' => $data['tracking_number'] ?? $shipment->tracking_number,
                'dispatch_evidence_path' => $evidencePath,
                'status' => ShipmentStatus::SHIPPED,
                'shipped_at' => now(),
            ]);

            $shipment->allocation->update(['status' => AllocationStatus::SHIPPED]);

            ShipmentEvent::create([
                'shipment_id' => $shipment->id,
                'status' => ShipmentStatus::SHIPPED->value,
                'description' => "Dikirim ke yayasan penerima via {$shipment->courier_name}".($shipment->tracking_number ? " (Resi: {$shipment->tracking_number})" : ''),
                'location' => $shipment->warehouse?->city,
                'evidence_path' => $evidencePath,
                'recorded_by' => $operator->id,
                'recorded_at' => now(),
            ]);

            $this->auditLog->record('shipment.dispatched', $shipment, null, [
                'courier_name' => $shipment->courier_name,
                'tracking_number' => $shipment->tracking_number,
            ], $operator);

            $this->notifications->send(
                $shipment->allocation->foundation->owner,
                'shipment_dispatched',
                'Pengiriman Barang Telah Berangkat',
                "Pengiriman {$shipment->shipment_code} untuk event \"{$shipment->allocation->event->title}\" sedang dalam perjalanan.",
                ['shipment_id' => $shipment->id]
            );

            return $shipment->fresh(['items.inventoryItem', 'events']);
        });
    }

    public function confirmDelivery(Shipment $shipment, array $data, User $foundationUser, ?UploadedFile $receipt = null): Shipment
    {
        return DB::transaction(function () use ($shipment, $data, $foundationUser, $receipt): Shipment {
            $hasDiscrepancy = (bool) ($data['has_discrepancy'] ?? false);
            $receiptPath = $receipt ? $receipt->store('shipments/receipts', 'public') : $shipment->receipt_evidence_path;

            $receivedMap = $data['received_quantities'] ?? [];
            foreach ($shipment->items as $item) {
                $qtyRec = isset($receivedMap[$item->id]) ? (int) $receivedMap[$item->id] : $item->quantity;
                $item->update(['quantity_received' => $qtyRec]);
            }

            $newStatus = $hasDiscrepancy ? ShipmentStatus::DISCREPANCY_REPORTED : ShipmentStatus::CONFIRMED_RECEIVED;

            $shipment->update([
                'receipt_evidence_path' => $receiptPath,
                'discrepancy_notes' => $data['discrepancy_notes'] ?? null,
                'status' => $newStatus,
                'delivered_at' => $shipment->delivered_at ?? now(),
                'confirmed_at' => now(),
                'received_by' => $foundationUser->id,
            ]);

            if (! $hasDiscrepancy) {
                $shipment->allocation->update(['status' => AllocationStatus::COMPLETED]);
            } else {
                Complaint::create([
                    'reporter_id' => $foundationUser->id,
                    'entity_type' => 'Shipment',
                    'entity_id' => $shipment->id,
                    'category' => 'discrepancy',
                    'subject' => "Laporan Selisih Pengiriman {$shipment->shipment_code}",
                    'description' => $data['discrepancy_notes'] ?? 'Jumlah atau kondisi barang diterima tidak sesuai daftar pengiriman.',
                    'status' => 'open',
                ]);
            }

            ShipmentEvent::create([
                'shipment_id' => $shipment->id,
                'status' => $newStatus->value,
                'description' => $hasDiscrepancy
                    ? 'Yayasan melaporkan selisih penerimaan: '.($data['discrepancy_notes'] ?? '')
                    : 'Yayasan mengonfirmasi seluruh barang telah diterima dengan baik.',
                'evidence_path' => $receiptPath,
                'recorded_by' => $foundationUser->id,
                'recorded_at' => now(),
            ]);

            $this->auditLog->record('shipment.delivery_confirmed', $shipment, null, [
                'status' => $newStatus->value,
                'has_discrepancy' => $hasDiscrepancy,
            ], $foundationUser);

            return $shipment->fresh(['items.inventoryItem', 'events']);
        });
    }

    private function generateShipmentCode(): string
    {
        do {
            $code = 'SHP-'.now()->format('Ymd').'-'.strtoupper(Str::random(4));
        } while (Shipment::where('shipment_code', $code)->exists());

        return $code;
    }
}

