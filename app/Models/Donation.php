<?php

namespace App\Models;

use App\Enums\DonationSubmissionStatus;
use App\Enums\ShippingMethod;
use App\Enums\ShippingStatus;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Donation extends Model
{
    use HasUuids, SoftDeletes;

    protected $fillable = [
        'reference_code',
        'donor_id',
        'event_id',
        'shipping_method',
        'shipping_status',
        'submission_status',
        'warehouse_id',
        'courier_name',
        'tracking_number',
        'donor_city',
        'donor_province',
        'shipping_notes',
        'review_notes',
        'submitted_at',
        'approved_at',
        'received_at',
    ];

    protected function casts(): array
    {
        return [
            'shipping_method' => ShippingMethod::class,
            'shipping_status' => ShippingStatus::class,
            'submission_status' => DonationSubmissionStatus::class,
            'submitted_at' => 'datetime',
            'approved_at' => 'datetime',
            'received_at' => 'datetime',
        ];
    }

    public function donor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'donor_id');
    }

    public function event(): BelongsTo
    {
        return $this->belongsTo(Event::class);
    }

    public function warehouse(): BelongsTo
    {
        return $this->belongsTo(Warehouse::class);
    }

    public function items(): HasMany
    {
        return $this->hasMany(DonationItem::class);
    }
}

