<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DonationItemImage extends Model
{
    use HasUuids;

    protected $fillable = [
        'donation_item_id',
        'image_path',
        'is_inspection_photo',
        'sort_order',
    ];

    protected function casts(): array
    {
        return [
            'is_inspection_photo' => 'boolean',
        ];
    }

    public function donationItem(): BelongsTo
    {
        return $this->belongsTo(DonationItem::class);
    }
}

