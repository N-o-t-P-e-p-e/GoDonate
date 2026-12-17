<?php

namespace App\Enums;

enum InspectionStatus: string
{
    case PENDING = 'pending';
    case PASSED = 'passed';
    case PARTIAL = 'partial';
    case REJECTED = 'rejected';

    public function label(): string
    {
        return match ($this) {
            self::PENDING => 'Menunggu Inspeksi',
            self::PASSED => 'Lolos Inspeksi',
            self::PARTIAL => 'Lolos Sebagian',
            self::REJECTED => 'Tidak Layak / Ditolak',
        };
    }

    public function badgeStyle(): string
    {
        return match ($this) {
            self::PASSED => 'background-color: #e6f3fe; color: #0075de;',
            self::PARTIAL => 'background-color: #ffb110; color: #000000;',
            self::REJECTED => 'background-color: #f64932; color: #ffffff;',
            self::PENDING => 'background-color: rgba(0,0,0,0.08); color: #111111;',
        };
    }
}

