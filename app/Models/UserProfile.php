<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class UserProfile extends Model
{
    use HasUuids;

    protected $fillable = [
        'user_id',
        'birth_date',
        'address',
        'city',
        'province',
        'postal_code',
        'bio',
        'skills',
        'notification_preferences',
    ];

    protected function casts(): array
    {
        return [
            'birth_date' => 'date',
            'skills' => 'array',
            'notification_preferences' => 'array',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}

