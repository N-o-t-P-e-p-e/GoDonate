<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AllocationItem extends Model
{
    use HasUuids;

    protected $fillable = [
        'allocation_id',
        'inventory_item_id',
        'event_requirement_id',
        'quantity',
    ];

    public function allocation(): BelongsTo
    {
        return $this->belongsTo(Allocation::class);
    }

    public function inventoryItem(): BelongsTo
    {
        return $this->belongsTo(InventoryItem::class);
    }

    public function eventRequirement(): BelongsTo
    {
        return $this->belongsTo(EventRequirement::class);
    }
}

