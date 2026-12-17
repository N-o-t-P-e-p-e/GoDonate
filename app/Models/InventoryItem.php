<?php

namespace App\Models;

use App\Enums\InventoryStatus;
use App\Enums\ItemCondition;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class InventoryItem extends Model
{
    use HasUuids;

    protected $fillable = [
        'inventory_code',
        'donation_item_id',
        'category_id',
        'warehouse_id',
        'warehouse_location_id',
        'item_name',
        'condition',
        'unit',
        'quantity_received',
        'quantity_available',
        'quantity_reserved',
        'quantity_dispatched',
        'status',
        'received_at',
    ];

    protected function casts(): array
    {
        return [
            'condition' => ItemCondition::class,
            'status' => InventoryStatus::class,
            'received_at' => 'datetime',
        ];
    }

    public function donationItem(): BelongsTo
    {
        return $this->belongsTo(DonationItem::class);
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(ItemCategory::class, 'category_id');
    }

    public function warehouse(): BelongsTo
    {
        return $this->belongsTo(Warehouse::class);
    }

    public function location(): BelongsTo
    {
        return $this->belongsTo(WarehouseLocation::class, 'warehouse_location_id');
    }

    public function transactions(): HasMany
    {
        return $this->hasMany(InventoryTransaction::class)->latest('created_at');
    }

    public function allocationItems(): HasMany
    {
        return $this->hasMany(AllocationItem::class);
    }

    public function refreshDerivedStatus(): void
    {
        if ($this->quantity_available > 0 && $this->quantity_reserved === 0 && $this->quantity_dispatched === 0) {
            $this->status = InventoryStatus::AVAILABLE;
        } elseif ($this->quantity_available > 0) {
            $this->status = InventoryStatus::PARTIALLY_ALLOCATED;
        } elseif ($this->quantity_reserved > 0) {
            $this->status = InventoryStatus::RESERVED;
        } elseif ($this->quantity_dispatched > 0) {
            $this->status = InventoryStatus::DISPATCHED;
        }
    }
}

