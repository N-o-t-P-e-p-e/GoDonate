<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class EventLocation extends Model
{
    use HasUuids;

    protected $fillable = [
        'event_id',
        'province',
        'regency',
        'district',
        'village',
        'address',
        'latitude',
        'longitude',
        'access_notes',
    ];

    public function event(): BelongsTo
    {
        return $this->belongsTo(Event::class);
    }

    public function shortLabel(): string
    {
        return collect([$this->village, $this->regency, $this->province])
            ->filter()
            ->implode(', ');
    }
}

