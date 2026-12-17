<?php

namespace App\Models;

use App\Enums\FoundationStatus;
use App\Enums\RoleName;
use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable implements MustVerifyEmail
{
    use HasFactory, HasUuids, Notifiable, SoftDeletes;

    protected $fillable = [
        'name',
        'email',
        'password',
        'phone',
        'avatar',
        'email_verified_at',
        'status',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    public function roles(): BelongsToMany
    {
        return $this->belongsToMany(Role::class, 'user_roles');
    }

    public function profile(): HasOne
    {
        return $this->hasOne(UserProfile::class);
    }

    public function ownedFoundations(): HasMany
    {
        return $this->hasMany(Foundation::class, 'owner_user_id');
    }

    public function foundations(): BelongsToMany
    {
        return $this->belongsToMany(Foundation::class, 'foundation_members')
            ->withPivot(['id', 'role', 'status', 'joined_at'])
            ->withTimestamps();
    }

    public function activeFoundation(): ?Foundation
    {
        return $this->foundations()
            ->wherePivot('status', 'active')
            ->latest('foundations.created_at')
            ->first();
    }

    public function approvedFoundation(): ?Foundation
    {
        return $this->foundations()
            ->wherePivot('status', 'active')
            ->where('foundations.verification_status', FoundationStatus::APPROVED->value)
            ->first();
    }

    public function donations(): HasMany
    {
        return $this->hasMany(Donation::class, 'donor_id');
    }

    public function volunteerApplications(): HasMany
    {
        return $this->hasMany(VolunteerApplication::class);
    }

    public function appNotifications(): HasMany
    {
        return $this->hasMany(AppNotification::class)->latest('created_at');
    }

    public function savedItems(): HasMany
    {
        return $this->hasMany(SavedItem::class);
    }

    public function hasRole(RoleName|string $role): bool
    {
        $roleName = $role instanceof RoleName ? $role->value : $role;

        return $this->roles->contains('name', $roleName);
    }

    public function hasAnyRole(array $roles): bool
    {
        $names = array_map(fn ($r) => $r instanceof RoleName ? $r->value : $r, $roles);

        return $this->roles->whereIn('name', $names)->isNotEmpty();
    }

    public function assignRole(RoleName|string $role): void
    {
        $roleName = $role instanceof RoleName ? $role->value : $role;
        $roleModel = Role::firstOrCreate(['name' => $roleName]);
        $this->roles()->syncWithoutDetaching([$roleModel->id]);
        $this->unsetRelation('roles');
    }

    public function unreadNotificationCount(): int
    {
        return $this->appNotifications()->whereNull('read_at')->count();
    }
}
