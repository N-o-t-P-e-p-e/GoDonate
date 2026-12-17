<?php

namespace App\Services;

use App\Enums\AllocationStatus;
use App\Enums\InventoryTransactionType;
use App\Models\Allocation;
use App\Models\AllocationItem;
use App\Models\Event;
use App\Models\EventRequirement;
use App\Models\InventoryItem;
use App\Models\InventoryTransaction;
use App\Models\User;
use DomainException;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class AllocationService
{
    public function __construct(
        private AuditLogService $auditLog,
        private NotificationService $notifications
    ) {}

    public function recommendInventoryForRequirement(EventRequirement $requirement): Collection
    {
        $minRank = $requirement->minimum_condition->rank();

        return InventoryItem::query()
            ->with(['warehouse', 'location', 'donationItem.donation'])
            ->where('category_id', $requirement->item_category_id)
            ->where('quantity_available', '>', 0)
            ->get()
            ->filter(fn (InventoryItem $inv) => $inv->condition->rank() >= $minRank)
            ->values();
    }

    public function allocate(Event $event, array $lines, User $admin, ?string $notes = null): Allocation
    {
        if (empty($lines)) {
            throw new DomainException('Pilih minimal satu item inventaris untuk dialokasikan.');
        }

        return DB::transaction(function () use ($event, $lines, $admin, $notes): Allocation {
            $allocation = Allocation::create([
                'allocation_code' => $this->generateAllocationCode(),
                'event_id' => $event->id,
                'foundation_id' => $event->foundation_id,
                'allocated_by' => $admin->id,
                'status' => AllocationStatus::ALLOCATED,
                'notes' => $notes,
                'allocated_at' => now(),
            ]);

            $affectedDonors = collect();

            foreach ($lines as $line) {
                $qty = (int) ($line['quantity'] ?? 0);
                if ($qty <= 0) {
                    throw new DomainException('Jumlah alokasi harus lebih dari nol.');
                }

                /** @var InventoryItem $inventory */
                $inventory = InventoryItem::whereKey($line['inventory_item_id'])
                    ->lockForUpdate()
                    ->firstOrFail();

                if ($inventory->quantity_available < $qty) {
                    throw new DomainException("Stok tersedia untuk {$inventory->item_name} ({$inventory->inventory_code}) tidak mencukupi.");
                }

                /** @var EventRequirement $requirement */
                $requirement = EventRequirement::whereKey($line['event_requirement_id'])
                    ->where('event_id', $event->id)
                    ->lockForUpdate()
                    ->firstOrFail();

                $inventory->quantity_available -= $qty;
                $inventory->quantity_reserved += $qty;
                $inventory->refreshDerivedStatus();
                $inventory->save();

                $requirement->quantity_allocated += $qty;
                if ($requirement->quantity_allocated >= $requirement->quantity_target) {
                    $requirement->status = 'fulfilled';
                }
                $requirement->save();

                AllocationItem::create([
                    'allocation_id' => $allocation->id,
                    'inventory_item_id' => $inventory->id,
                    'event_requirement_id' => $requirement->id,
                    'quantity' => $qty,
                ]);

                InventoryTransaction::create([
                    'inventory_item_id' => $inventory->id,
                    'transaction_type' => InventoryTransactionType::RESERVE,
                    'quantity' => $qty,
                    'reference_type' => 'allocation',
                    'reference_id' => $allocation->id,
                    'performed_by' => $admin->id,
                    'notes' => "Dialokasikan ke event {$event->title}",
                    'created_at' => now(),
                ]);

                if ($donor = $inventory->donationItem?->donation?->donor) {
                    $affectedDonors->push($donor);
                }
            }

            $this->auditLog->record('allocation.created', $allocation, null, [
                'event_id' => $event->id,
                'allocation_code' => $allocation->allocation_code,
            ], $admin);

            $this->notifications->send(
                $event->foundation->owner,
                'allocation_created',
                'Alokasi Barang Baru untuk Event Anda',
                "Alokasi {$allocation->allocation_code} untuk event \"{$event->title}\" telah disiapkan oleh admin.",
                ['allocation_id' => $allocation->id, 'event_id' => $event->id]
            );

            foreach ($affectedDonors->unique('id') as $donor) {
                $this->notifications->send(
                    $donor,
                    'donation_allocated',
                    'Barang Donasi Anda Telah Dialokasikan',
                    "Barang donasi Anda telah dialokasikan ke program \"{$event->title}\" ({$allocation->allocation_code}).",
                    ['allocation_id' => $allocation->id, 'event_id' => $event->id]
                );
            }

            return $allocation->fresh(['items.inventoryItem', 'items.eventRequirement']);
        });
    }

    private function generateAllocationCode(): string
    {
        do {
            $code = 'ALC-'.now()->format('Ymd').'-'.strtoupper(Str::random(4));
        } while (Allocation::where('allocation_code', $code)->exists());

        return $code;
    }
}

