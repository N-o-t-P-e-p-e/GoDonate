<?php

namespace App\Enums;

enum FoundationStatus: string
{
    case DRAFT = 'draft';
    case PENDING = 'pending';
    case UNDER_REVIEW = 'under_review';
    case REVISION_REQUIRED = 'revision_required';
    case APPROVED = 'approved';
    case REJECTED = 'rejected';
    case SUSPENDED = 'suspended';

    public function label(): string
    {
        return match ($this) {
            self::DRAFT => 'Draf',
            self::PENDING => 'Menunggu Verifikasi',
            self::UNDER_REVIEW => 'Sedang Ditinjau',
            self::REVISION_REQUIRED => 'Perlu Revisi',
            self::APPROVED => 'Terverifikasi',
            self::REJECTED => 'Ditolak',
            self::SUSPENDED => 'Ditangguhkan',
        };
    }

    public function badgeStyle(): string
    {
        return match ($this) {
            self::APPROVED => 'background-color: #e6f3fe; color: #0075de;',
            self::PENDING, self::UNDER_REVIEW => 'background-color: #ffb110; color: #000000;',
            self::REVISION_REQUIRED => 'background-color: #f6d5b8; color: #000000;',
            self::REJECTED, self::SUSPENDED => 'background-color: #f64932; color: #ffffff;',
            self::DRAFT => 'background-color: rgba(0,0,0,0.08); color: #111111;',
        };
    }
}

