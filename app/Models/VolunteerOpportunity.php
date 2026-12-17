<?php

namespace App\Models;

use App\Enums\VolunteerApplicationStatus;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class VolunteerOpportunity extends Model
{
    use HasUuids;

    protected $fillable = [
        'event_id',
        'title',
        'category',
        'description',
        'responsibilities',
        'required_skills',
        'min_age',
        'required_experience',
        'benefits',
        'slots',
        'location',
        'start_date',
        'end_date',
        'registration_deadline',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'required_skills' => 'array',
            'start_date' => 'datetime',
            'end_date' => 'datetime',
            'registration_deadline' => 'datetime',
        ];
    }

    public function event(): BelongsTo
    {
        return $this->belongsTo(Event::class);
    }

    public function applications(): HasMany
    {
        return $this->hasMany(VolunteerApplication::class, 'opportunity_id');
    }

    public function acceptedCount(): int
    {
        return $this->applications()
            ->whereIn('status', [
                VolunteerApplicationStatus::ACCEPTED->value,
                VolunteerApplicationStatus::COMPLETED->value,
            ])
            ->count();
    }

    public function remainingSlots(): int
    {
        return max(0, $this->slots - $this->acceptedCount());
    }

    public function isRegistrationOpen(): bool
    {
        return $this->status === 'open'
            && now()->lessThanOrEqualTo($this->registration_deadline)
            && $this->remainingSlots() > 0;
    }
}

