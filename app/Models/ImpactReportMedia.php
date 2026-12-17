<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ImpactReportMedia extends Model
{
    use HasUuids;

    protected $table = 'impact_report_media';

    protected $fillable = [
        'impact_report_id',
        'media_path',
        'media_type',
        'caption',
    ];

    public function impactReport(): BelongsTo
    {
        return $this->belongsTo(ImpactReport::class);
    }
}

