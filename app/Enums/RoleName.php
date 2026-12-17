<?php

namespace App\Enums;

enum RoleName: string
{
    case DONOR = 'donor';
    case VOLUNTEER = 'volunteer';
    case FOUNDATION_ADMIN = 'foundation_admin';
    case PLATFORM_ADMIN = 'platform_admin';
    case WAREHOUSE_OPERATOR = 'warehouse_operator';

    public function label(): string
    {
        return match ($this) {
            self::DONOR => 'Donatur',
            self::VOLUNTEER => 'Volunteer',
            self::FOUNDATION_ADMIN => 'Admin Yayasan',
            self::PLATFORM_ADMIN => 'Platform Admin',
            self::WAREHOUSE_OPERATOR => 'Petugas Gudang',
        };
    }
}

