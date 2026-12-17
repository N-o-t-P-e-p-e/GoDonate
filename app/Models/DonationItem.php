<?php

namespace App\Models;

use App\Enums\InspectionStatus;
use App\Enums\ItemCondition;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class DonationItem extends Model
{
    use HasUuids;

    protected $fillable = [
        'donation_id',
        'category_id',
        'name',
        'description',
        'brand_model',
        'quantity_declared',
        'quantity_actual',
        'condition',
        'unit',
        'weight',
        'dimensions',
        'inspection_status',
        'inspection_notes',
        'inspected_by',
        'inspected_at',
    ];

    protected function casts(): array
    {
        return [
            'condition' => ItemCondition::class,
            'inspection_status' => InspectionStatus::class,
            'inspected_at' => 'datetime',
        ];
    }

    public function donation(): BelongsTo
    {
        return $this->belongsTo(Donation::class);
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(ItemCategory::class, 'category_id');
    }

    public function inspector(): BelongsTo
    {
        return $this->belongsTo(User::class, 'inspected_by');
    }

    public function images(): HasMany
    {
        return $this->hasMany(DonationItemImage::class)->orderBy('sort_order');
    }

    public function inventoryItems(): HasMany
    {
        return $this->hasMany(InventoryItem::class);
    }
}

