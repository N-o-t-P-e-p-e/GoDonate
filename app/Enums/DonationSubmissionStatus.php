<?php

namespace App\Enums;

enum DonationSubmissionStatus: string
{
    case DRAFT = 'draft';
    case PENDING_REVIEW = 'pending_review';
    case UNDER_REVIEW = 'under_review';
    case REVISION_REQUIRED = 'revision_required';
    case APPROVED = 'approved';
    case REJECTED = 'rejected';
    case CANCELLED = 'cancelled';

    public function label(): string
    {
        return match ($this) {
            self::DRAFT => 'Draf',
            self::PENDING_REVIEW => 'Menunggu Verifikasi',
            self::UNDER_REVIEW => 'Sedang Ditinjau',
            self::REVISION_REQUIRED => 'Perlu Revisi',
            self::APPROVED => 'Disetujui',
            self::REJECTED => 'Ditolak',
            self::CANCELLED => 'Dibatalkan',
        };
    }

    public function badgeStyle(): string
    {
        return match ($this) {
            self::APPROVED => 'background-color: #e6f3fe; color: #0075de;',
            self::PENDING_REVIEW, self::UNDER_REVIEW => 'background-color: #ffb110; color: #000000;',
            self::REVISION_REQUIRED => 'background-color: #f6d5b8; color: #000000;',
            self::REJECTED, self::CANCELLED => 'background-color: #f64932; color: #ffffff;',
            self::DRAFT => 'background-color: rgba(0,0,0,0.08); color: #111111;',
        };
    }
}

