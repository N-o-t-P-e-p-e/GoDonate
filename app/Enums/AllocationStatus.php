<?php

namespace App\Enums;

enum AllocationStatus: string
{
    case ALLOCATED = 'allocated';
    case PREPARING = 'preparing';
    case SHIPPED = 'shipped';
    case COMPLETED = 'completed';
    case CANCELLED = 'cancelled';

    public function label(): string
    {
        return match ($this) {
            self::ALLOCATED => 'Dialokasikan',
            self::PREPARING => 'Sedang Dikemas',
            self::SHIPPED => 'Dikirim',
            self::COMPLETED => 'Selesai',
            self::CANCELLED => 'Dibatalkan',
        };
    }

    public function badgeStyle(): string
    {
        return match ($this) {
            self::ALLOCATED => 'background-color: #e6f3fe; color: #0075de;',
            self::PREPARING => 'background-color: #ffb110; color: #000000;',
            self::SHIPPED => 'background-color: #62aef0; color: #000000;',
            self::COMPLETED => 'background-color: #02093a; color: #ffffff;',
            self::CANCELLED => 'background-color: #f64932; color: #ffffff;',
        };
    }
}

