<?php

namespace App\Enums;

enum InventoryTransactionType: string
{
    case RECEIVE = 'RECEIVE';
    case RESERVE = 'RESERVE';
    case RELEASE = 'RELEASE';
    case DISPATCH = 'DISPATCH';
    case ADJUSTMENT = 'ADJUSTMENT';
    case RETURN = 'RETURN';
    case DAMAGE = 'DAMAGE';

    public function label(): string
    {
        return match ($this) {
            self::RECEIVE => 'Penerimaan Masuk',
            self::RESERVE => 'Reservasi Alokasi',
            self::RELEASE => 'Pelepasan Reservasi',
            self::DISPATCH => 'Pengeluaran Pengiriman',
            self::ADJUSTMENT => 'Penyesuaian Stok',
            self::RETURN => 'Pengembalian',
            self::DAMAGE => 'Pencatatan Kerusakan',
        };
    }
}

