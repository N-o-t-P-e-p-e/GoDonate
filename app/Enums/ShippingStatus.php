<?php

namespace App\Enums;

enum ShippingStatus: string
{
    case NOT_SHIPPED = 'not_shipped';
    case WAITING_SHIPMENT = 'waiting_shipment';
    case IN_TRANSIT = 'in_transit';
    case RECEIVED_AT_HUB = 'received_at_hub';
    case INSPECTED = 'inspected';

    public function label(): string
    {
        return match ($this) {
            self::NOT_SHIPPED => 'Belum Dikirim',
            self::WAITING_SHIPMENT => 'Menunggu Pengiriman',
            self::IN_TRANSIT => 'Dalam Pengiriman ke Hub',
            self::RECEIVED_AT_HUB => 'Diterima di Donation Hub',
            self::INSPECTED => 'Selesai Inspeksi Fisik',
        };
    }

    public function badgeStyle(): string
    {
        return match ($this) {
            self::INSPECTED => 'background-color: #02093a; color: #ffffff;',
            self::RECEIVED_AT_HUB => 'background-color: #e6f3fe; color: #0075de;',
            self::IN_TRANSIT => 'background-color: #62aef0; color: #000000;',
            self::WAITING_SHIPMENT => 'background-color: #ffb110; color: #000000;',
            self::NOT_SHIPPED => 'background-color: rgba(0,0,0,0.08); color: #111111;',
        };
    }
}

