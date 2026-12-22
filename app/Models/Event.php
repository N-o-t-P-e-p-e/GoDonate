<?php

namespace App\Models;

use App\Enums\EventStatus;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\SoftDeletes;

class Event extends Model
{
    use HasUuids, SoftDeletes;

    protected $fillable = [
        'foundation_id',
        'created_by',
        'title',
        'slug',
        'description',
        'objectives',
        'expected_impact',
        'beneficiary_summary',
        'cover_image',
        'category_id',
        'beneficiary_count',
        'registration_start',
        'registration_end',
        'collection_deadline',
        'distribution_date',
        'completion_date',
        'status',
        'review_notes',
        'published_at',
    ];

    protected function casts(): array
    {
        return [
            'status' => EventStatus::class,
            'registration_start' => 'datetime',
            'registration_end' => 'datetime',
            'collection_deadline' => 'date',
            'distribution_date' => 'date',
            'completion_date' => 'date',
            'published_at' => 'datetime',
        ];
    }

    public function foundation(): BelongsTo
    {
        return $this->belongsTo(Foundation::class);
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(ItemCategory::class, 'category_id');
    }

    public function location(): HasOne
    {
        return $this->hasOne(EventLocation::class);
    }

    public function requirements(): HasMany
    {
        return $this->hasMany(EventRequirement::class);
    }

    public function volunteerOpportunities(): HasMany
    {
        return $this->hasMany(VolunteerOpportunity::class);
    }

    public function allocations(): HasMany
    {
        return $this->hasMany(Allocation::class);
    }

    public function donations(): HasMany
    {
        return $this->hasMany(Donation::class);
    }

    public function impactReport(): HasOne
    {
        return $this->hasOne(ImpactReport::class);
    }

    public function stories(): HasMany
    {
        return $this->hasMany(Story::class);
    }

    public function fulfillmentPercentage(): int
    {
        $target = $this->requirements->sum('quantity_target');
        if ($target <= 0) {
            return 0;
        }
        $allocated = $this->requirements->sum('quantity_allocated');

        return min(100, (int) round(($allocated / $target) * 100));
    }

    public function isPubliclyVisible(): bool
    {
        return in_array($this->status, [EventStatus::PUBLISHED, EventStatus::COMPLETED], true);
    }
}

