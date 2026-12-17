<?php

namespace App\Enums;

enum ImpactReportStatus: string
{
    case DRAFT = 'draft';
    case SUBMITTED = 'submitted';
    case UNDER_REVIEW = 'under_review';
    case REVISION_REQUIRED = 'revision_required';
    case APPROVED = 'approved';
    case REJECTED = 'rejected';

    public function label(): string
    {
        return match ($this) {
            self::DRAFT => 'Draf',
            self::SUBMITTED => 'Laporan Dikirim',
            self::UNDER_REVIEW => 'Sedang Ditinjau Admin',
            self::REVISION_REQUIRED => 'Perlu Revisi',
            self::APPROVED => 'Terverifikasi Admin',
            self::REJECTED => 'Ditolak',
        };
    }

    public function badgeStyle(): string
    {
        return match ($this) {
            self::APPROVED => 'background-color: #02093a; color: #ffffff;',
            self::SUBMITTED, self::UNDER_REVIEW => 'background-color: #ffb110; color: #000000;',
            self::REVISION_REQUIRED => 'background-color: #f6d5b8; color: #000000;',
            self::REJECTED => 'background-color: #f64932; color: #ffffff;',
            self::DRAFT => 'background-color: rgba(0,0,0,0.08); color: #111111;',
        };
    }
}

