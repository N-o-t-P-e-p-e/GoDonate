<?php

namespace App\Enums;

enum InventoryStatus: string
{
    case AVAILABLE = 'available';
    case PARTIALLY_ALLOCATED = 'partially_allocated';
    case RESERVED = 'reserved';
    case DISPATCHED = 'dispatched';
    case DAMAGED = 'damaged';

    public function label(): string
    {
        return match ($this) {
            self::AVAILABLE => 'Tersedia di Hub',
            self::PARTIALLY_ALLOCATED => 'Dialokasikan Sebagian',
            self::RESERVED => 'Direservasi Penuh',
            self::DISPATCHED => 'Telah Dikirim',
            self::DAMAGED => 'Rusak / Tidak Layak',
        };
    }

    public function badgeStyle(): string
    {
        return match ($this) {
            self::AVAILABLE => 'background-color: #e6f3fe; color: #0075de;',
            self::PARTIALLY_ALLOCATED => 'background-color: #62aef0; color: #000000;',
            self::RESERVED => 'background-color: #ffb110; color: #000000;',
            self::DISPATCHED => 'background-color: #02093a; color: #ffffff;',
            self::DAMAGED => 'background-color: #f64932; color: #ffffff;',
        };
    }
}

