<?php

namespace App\Enums;

enum ReviewDecision: string
{
    case Pass = 'lulus';
    case Approved = 'disetujui';
    case Complaint = 'keluhan';

    public function label(): string
    {
        return match ($this) {
            self::Pass => 'Lulus',
            self::Approved => 'Disetujui',
            self::Complaint => 'Ada keluhan',
        };
    }
}