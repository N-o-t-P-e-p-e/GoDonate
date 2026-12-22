<?php

namespace App\Services;

use App\Enums\InspectionStatus;
use App\Enums\InventoryStatus;
use App\Enums\InventoryTransactionType;
use App\Enums\ShippingStatus;
use App\Models\Donation;
use App\Models\DonationItem;
use App\Models\DonationItemImage;
use App\Models\InventoryItem;
use App\Models\InventoryTransaction;
use App\Models\User;
use App\Models\Warehouse;
use DomainException;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class InventoryService
{
    public function __construct(
        private AuditLogService $auditLog,
        private NotificationService $notifications
    ) {}

    public function confirmReceiptAtHub(Donation $donation, User $operator, ?Warehouse $warehouse = null): Donation
    {
        return DB::transaction(function () use ($donation, $operator, $warehouse): Donation {
            $targetWarehouse = $warehouse ?? $donation->warehouse ?? Warehouse::where('status', 'active')->firstOrFail();

            $donation->update([
                'warehouse_id' => $targetWarehouse->id,
                'shipping_status' => ShippingStatus::RECEIVED_AT_HUB,
                'received_at' => now(),
            ]);

            $this->auditLog->record('donation.received_at_hub', $donation, null, [
                'warehouse_id' => $targetWarehouse->id,
                'warehouse_name' => $targetWarehouse->name,
            ], $operator);

            $this->notifications->send(
                $donation->donor,
                'donation_received',
                'Barang Diterima di Donation Hub',
                "Donasi {$donation->reference_code} telah diterima di {$targetWarehouse->name} dan menunggu inspeksi fisik.",
                ['donation_id' => $donation->id]
            );

            return $donation->fresh();
        });
    }

    public function inspectDonationItem(DonationItem $item, array $data, User $operator, ?UploadedFile $photo = null): DonationItem
    {
        return DB::transaction(function () use ($item, $data, $operator, $photo): DonationItem {
            $status = $data['inspection_status'] instanceof InspectionStatus
                ? $data['inspection_status']
                : InspectionStatus::from($data['inspection_status']);

            $qtyActual = (int) ($data['quantity_actual'] ?? 0);
            if ($status === InspectionStatus::REJECTED) {
                $qtyActual = 0;
            }

            if ($photo instanceof UploadedFile) {
                $path = $photo->store('private/inspection-photos/'.$item->donation_id, 'local');
                DonationItemImage::create([
                    'donation_item_id' => $item->id,
                    'image_path' => $path,
                    'is_inspection_photo' => true,
                    'sort_order' => 99,
                ]);
            }

            $item->update([
                'quantity_actual' => $qtyActual,
                'inspection_status' => $status,
                'inspection_notes' => $data['inspection_notes'] ?? null,
                'inspected_by' => $operator->id,
                'inspected_at' => now(),
            ]);

            $donation = $item->donation()->with('items', 'warehouse')->firstOrFail();

            $targetWarehouseId = $data['warehouse_id']
                ?? $donation->warehouse_id
                ?? Warehouse::where('status', 'active')->firstOrFail()->id;

            // Allow 1-step "Receive & Inspect": auto-record hub arrival if not yet marked received
            if (in_array($donation->shipping_status, [ShippingStatus::NOT_SHIPPED, ShippingStatus::WAITING_SHIPMENT, ShippingStatus::IN_TRANSIT], true)) {
                $donation->update([
                    'warehouse_id' => $targetWarehouseId,
                    'shipping_status' => ShippingStatus::RECEIVED_AT_HUB,
                    'received_at' => $donation->received_at ?? now(),
                ]);
            }

            if (in_array($status, [InspectionStatus::PASSED, InspectionStatus::PARTIAL], true) && $qtyActual > 0) {
                $inventory = InventoryItem::create([
                    'inventory_code' => $this->generateInventoryCode(),
                    'donation_item_id' => $item->id,
                    'category_id' => $item->category_id,
                    'warehouse_id' => $targetWarehouseId,
                    'warehouse_location_id' => $data['warehouse_location_id'] ?? null,
                    'item_name' => $item->name,
                    'condition' => $data['condition'] ?? $item->condition->value,
                    'unit' => $item->unit,
                    'quantity_received' => $qtyActual,
                    'quantity_available' => $qtyActual,
                    'quantity_reserved' => 0,
                    'quantity_dispatched' => 0,
                    'status' => InventoryStatus::AVAILABLE,
                    'received_at' => now(),
                ]);

                InventoryTransaction::create([
                    'inventory_item_id' => $inventory->id,
                    'transaction_type' => InventoryTransactionType::RECEIVE,
                    'quantity' => $qtyActual,
                    'reference_type' => 'donation_item',
                    'reference_id' => $item->id,
                    'performed_by' => $operator->id,
                    'notes' => $data['inspection_notes'] ?? 'Lolos inspeksi fisik di Donation Hub',
                    'created_at' => now(),
                ]);
            }

            $hasPending = $donation->items()->where('inspection_status', InspectionStatus::PENDING->value)->exists();
            if (! $hasPending) {
                $donation->update(['shipping_status' => ShippingStatus::INSPECTED]);
            }

            $this->auditLog->record('donation_item.inspected', $item, null, [
                'inspection_status' => $status->value,
                'quantity_actual' => $qtyActual,
            ], $operator);

            $this->notifications->send(
                $donation->donor,
                'donation_inspected',
                'Hasil Inspeksi Barang '.$donation->reference_code,
                "Item \"{$item->name}\" selesai diperiksa dengan hasil: {$status->label()} ({$qtyActual} {$item->unit}).",
                ['donation_id' => $donation->id]
            );

            return $item->fresh(['inventoryItems']);
        });
    }

    public function adjustStock(InventoryItem $item, InventoryTransactionType $type, int $delta, string $reason, User $operator): InventoryItem
    {
        return DB::transaction(function () use ($item, $type, $delta, $reason, $operator): InventoryItem {
            /** @var InventoryItem $locked */
            $locked = InventoryItem::whereKey($item->id)->lockForUpdate()->firstOrFail();

            $newAvailable = $locked->quantity_available + $delta;
            if ($newAvailable < 0) {
                throw new DomainException('Penyesuaian ditolak: stok tersedia tidak boleh negatif.');
            }

            $oldAvailable = $locked->quantity_available;
            $locked->quantity_available = $newAvailable;
            if ($delta > 0) {
                $locked->quantity_received += $delta;
            }
            $locked->refreshDerivedStatus();
            if ($type === InventoryTransactionType::DAMAGE && $locked->quantity_available === 0 && $locked->quantity_reserved === 0) {
                $locked->status = InventoryStatus::DAMAGED;
            }
            $locked->save();

            InventoryTransaction::create([
                'inventory_item_id' => $locked->id,
                'transaction_type' => $type,
                'quantity' => $delta,
                'reference_type' => 'manual_adjustment',
                'reference_id' => $locked->id,
                'performed_by' => $operator->id,
                'notes' => $reason,
                'created_at' => now(),
            ]);

            $this->auditLog->record('inventory.adjusted', $locked, [
                'quantity_available' => $oldAvailable,
            ], [
                'quantity_available' => $newAvailable,
                'type' => $type->value,
                'reason' => $reason,
            ], $operator);

            return $locked->fresh();
        });
    }

    private function generateInventoryCode(): string
    {
        do {
            $code = 'INV-'.now()->format('Ymd').'-'.strtoupper(Str::random(4));
        } while (InventoryItem::where('inventory_code', $code)->exists());

        return $code;
    }
}

