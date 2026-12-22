<?php

namespace App\Models;

use App\Enums\FoundationStatus;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Foundation extends Model
{
    use HasUuids, SoftDeletes;

    protected $fillable = [
        'owner_user_id',
        'name',
        'slug',
        'description',
        'mission',
        'logo',
        'cover_image',
        'established_year',
        'category',
        'focus_areas',
        'email',
        'phone',
        'website',
        'address',
        'city',
        'province',
        'operational_area',
        'pic_name',
        'legal_number',
        'verification_status',
        'verification_notes',
        'verified_at',
    ];

    protected function casts(): array
    {
        return [
            'verification_status' => FoundationStatus::class,
            'verified_at' => 'datetime',
            'focus_areas' => 'array',
        ];
    }

    public function owner(): BelongsTo
    {
        return $this->belongsTo(User::class, 'owner_user_id');
    }

    public function members(): HasMany
    {
        return $this->hasMany(FoundationMember::class);
    }

    public function users(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'foundation_members')
            ->withPivot(['id', 'role', 'status', 'joined_at'])
            ->withTimestamps();
    }

    public function documents(): HasMany
    {
        return $this->hasMany(FoundationDocument::class);
    }

    public function media(): HasMany
    {
        return $this->hasMany(FoundationMedia::class)->orderBy('sort_order');
    }

    public function stories(): HasMany
    {
        return $this->hasMany(Story::class);
    }

    public function events(): HasMany
    {
        return $this->hasMany(Event::class);
    }

    public function allocations(): HasMany
    {
        return $this->hasMany(Allocation::class);
    }

    public function impactReports(): HasMany
    {
        return $this->hasMany(ImpactReport::class);
    }

    public function isApproved(): bool
    {
        return $this->verification_status === FoundationStatus::APPROVED;
    }

    public function hasActiveMember(User $user): bool
    {
        return $this->members()
            ->where('user_id', $user->id)
            ->where('status', 'active')
            ->exists();
    }
}

