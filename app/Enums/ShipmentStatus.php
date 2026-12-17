<?php

namespace App\Enums;

enum ShipmentStatus: string
{
    case PREPARING = 'preparing';
    case READY_TO_SHIP = 'ready_to_ship';
    case SHIPPED = 'shipped';
    case IN_TRANSIT = 'in_transit';
    case DELIVERED = 'delivered';
    case CONFIRMED_RECEIVED = 'confirmed_received';
    case DISCREPANCY_REPORTED = 'discrepancy_reported';
    case COMPLETED = 'completed';

    public function label(): string
    {
        return match ($this) {
            self::PREPARING => 'Sedang Disiapkan',
            self::READY_TO_SHIP => 'Siap Dikirim',
            self::SHIPPED => 'Dikirim ke Yayasan',
            self::IN_TRANSIT => 'Dalam Perjalanan',
            self::DELIVERED => 'Tiba di Tujuan',
            self::CONFIRMED_RECEIVED => 'Dikonfirmasi Diterima',
            self::DISCREPANCY_REPORTED => 'Ada Laporan Selisih',
            self::COMPLETED => 'Distribusi Selesai',
        };
    }

    public function badgeStyle(): string
    {
        return match ($this) {
            self::CONFIRMED_RECEIVED, self::COMPLETED => 'background-color: #02093a; color: #ffffff;',
            self::SHIPPED, self::IN_TRANSIT, self::DELIVERED => 'background-color: #62aef0; color: #000000;',
            self::PREPARING, self::READY_TO_SHIP => 'background-color: #ffb110; color: #000000;',
            self::DISCREPANCY_REPORTED => 'background-color: #f64932; color: #ffffff;',
        };
    }
}

