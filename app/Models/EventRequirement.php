<?php

namespace App\Models;

use App\Enums\ItemCondition;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class EventRequirement extends Model
{
    use HasUuids;

    protected $fillable = [
        'event_id',
        'item_category_id',
        'item_name',
        'description',
        'quantity_target',
        'quantity_allocated',
        'minimum_condition',
        'priority',
        'unit',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'minimum_condition' => ItemCondition::class,
        ];
    }

    public function event(): BelongsTo
    {
        return $this->belongsTo(Event::class);
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(ItemCategory::class, 'item_category_id');
    }

    public function allocationItems(): HasMany
    {
        return $this->hasMany(AllocationItem::class);
    }

    public function remainingQuantity(): int
    {
        return max(0, $this->quantity_target - $this->quantity_allocated);
    }

    public function progressPercent(): int
    {
        if ($this->quantity_target <= 0) {
            return 0;
        }

        return min(100, (int) round(($this->quantity_allocated / $this->quantity_target) * 100));
    }
}

