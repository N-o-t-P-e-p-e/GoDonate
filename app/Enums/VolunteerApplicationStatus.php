<?php

namespace App\Enums;

enum VolunteerApplicationStatus: string
{
    case APPLIED = 'applied';
    case UNDER_REVIEW = 'under_review';
    case ACCEPTED = 'accepted';
    case WAITLISTED = 'waitlisted';
    case REJECTED = 'rejected';
    case WITHDRAWN = 'withdrawn';
    case COMPLETED = 'completed';
    case NO_SHOW = 'no_show';

    public function label(): string
    {
        return match ($this) {
            self::APPLIED => 'Mendaftar',
            self::UNDER_REVIEW => 'Sedang Ditinjau',
            self::ACCEPTED => 'Diterima',
            self::WAITLISTED => 'Daftar Tunggu',
            self::REJECTED => 'Ditolak',
            self::WITHDRAWN => 'Mengundurkan Diri',
            self::COMPLETED => 'Selesai Berpartisipasi',
            self::NO_SHOW => 'Tidak Hadir',
        };
    }

    public function badgeStyle(): string
    {
        return match ($this) {
            self::ACCEPTED => 'background-color: #e6f3fe; color: #0075de;',
            self::COMPLETED => 'background-color: #02093a; color: #ffffff;',
            self::APPLIED, self::UNDER_REVIEW => 'background-color: #ffb110; color: #000000;',
            self::WAITLISTED => 'background-color: #f6d5b8; color: #000000;',
            self::REJECTED, self::NO_SHOW => 'background-color: #f64932; color: #ffffff;',
            self::WITHDRAWN => 'background-color: rgba(0,0,0,0.08); color: #111111;',
        };
    }
}

