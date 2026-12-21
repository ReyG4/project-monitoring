<?php

namespace App\Enums;

enum ProjectStatus: string
{
    case Planning = 'perencanaan';
    case Active = 'berjalan';
    case Submitted = 'diajukan';
    case Revision = 'revisi';
    case Passed = 'lolos_uji';
    case Done = 'selesai';

    public function label(): string
    {
        return match ($this) {
            self::Planning => 'Perencanaan',
            self::Active => 'Berjalan',
            self::Submitted => 'Diajukan',
            self::Revision => 'Revisi',
            self::Passed => 'Lolos Uji',
            self::Done => 'Selesai',
        };
    }

    public function isEditable(): bool
    {
        return in_array($this, [self::Planning, self::Active, self::Revision], true);
    }
}