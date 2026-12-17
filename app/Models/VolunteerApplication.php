<?php

namespace App\Models;

use App\Enums\VolunteerApplicationStatus;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;

class VolunteerApplication extends Model
{
    use HasUuids;

    protected $fillable = [
        'opportunity_id',
        'user_id',
        'phone',
        'motivation',
        'experience',
        'availability',
        'emergency_contact',
        'status',
        'review_notes',
        'applied_at',
        'reviewed_at',
    ];

    protected function casts(): array
    {
        return [
            'status' => VolunteerApplicationStatus::class,
            'applied_at' => 'datetime',
            'reviewed_at' => 'datetime',
        ];
    }

    public function opportunity(): BelongsTo
    {
        return $this->belongsTo(VolunteerOpportunity::class, 'opportunity_id');
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function attendance(): HasOne
    {
        return $this->hasOne(VolunteerAttendance::class, 'application_id');
    }

    public function certificate(): HasOne
    {
        return $this->hasOne(VolunteerCertificate::class, 'application_id');
    }
}

