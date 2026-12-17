<?php

namespace App\Enums;

enum ShippingMethod: string
{
    case SHIP_TO_HUB = 'ship_to_hub';
    case DROP_OFF = 'drop_off';
    case SCHEDULED_PICKUP = 'scheduled_pickup';

    public function label(): string
    {
        return match ($this) {
            self::SHIP_TO_HUB => 'Kirim ke Donation Hub',
            self::DROP_OFF => 'Antar ke Drop-off Point',
            self::SCHEDULED_PICKUP => 'Penjemputan Terjadwal',
        };
    }
}

