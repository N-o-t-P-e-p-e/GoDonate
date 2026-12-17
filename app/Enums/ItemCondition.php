<?php

namespace App\Enums;

enum ItemCondition: string
{
    case NEW = 'new';
    case LIKE_NEW = 'like_new';
    case GOOD = 'good';
    case FAIR = 'fair';

    public function label(): string
    {
        return match ($this) {
            self::NEW => 'Baru',
            self::LIKE_NEW => 'Seperti Baru',
            self::GOOD => 'Layak Pakai (Baik)',
            self::FAIR => 'Cukup Baik',
        };
    }

    public function rank(): int
    {
        return match ($this) {
            self::NEW => 4,
            self::LIKE_NEW => 3,
            self::GOOD => 2,
            self::FAIR => 1,
        };
    }
}

