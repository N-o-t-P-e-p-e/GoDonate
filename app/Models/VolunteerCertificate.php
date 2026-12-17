<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class VolunteerCertificate extends Model
{
    use HasUuids;

    protected $fillable = [
        'application_id',
        'certificate_number',
        'certificate_path',
        'volunteer_hours',
        'issued_by',
        'issued_at',
    ];

    protected function casts(): array
    {
        return [
            'volunteer_hours' => 'decimal:2',
            'issued_at' => 'datetime',
        ];
    }

    public function application(): BelongsTo
    {
        return $this->belongsTo(VolunteerApplication::class, 'application_id');
    }

    public function issuer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'issued_by');
    }
}

