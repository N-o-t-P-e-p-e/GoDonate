<?php

namespace App\Enums;

enum AttendanceStatus: string
{
    case PENDING = 'pending';
    case PRESENT = 'present';
    case VERIFIED = 'verified';
    case ABSENT = 'absent';

    public function label(): string
    {
        return match ($this) {
            self::PENDING => 'Menunggu Kegiatan',
            self::PRESENT => 'Hadir',
            self::VERIFIED => 'Kehadiran Tervalidasi',
            self::ABSENT => 'Tidak Hadir',
        };
    }
}

