<?php

namespace App\Models;

use App\Enums\ImpactReportStatus;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ImpactReport extends Model
{
    use HasUuids;

    protected $fillable = [
        'event_id',
        'foundation_id',
        'execution_date',
        'beneficiaries_reached',
        'items_distributed',
        'report_summary',
        'challenges',
        'outcome',
        'testimonial',
        'status',
        'review_notes',
        'submitted_at',
        'reviewed_by',
        'reviewed_at',
    ];

    protected function casts(): array
    {
        return [
            'execution_date' => 'date',
            'status' => ImpactReportStatus::class,
            'submitted_at' => 'datetime',
            'reviewed_at' => 'datetime',
        ];
    }

    public function event(): BelongsTo
    {
        return $this->belongsTo(Event::class);
    }

    public function foundation(): BelongsTo
    {
        return $this->belongsTo(Foundation::class);
    }

    public function reviewer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'reviewed_by');
    }

    public function media(): HasMany
    {
        return $this->hasMany(ImpactReportMedia::class);
    }
}

