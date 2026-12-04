<?php

namespace App\Enums;

enum JenisDokumen: string
{
    case SuratKeterangan = 'SK';
    case BeritaAcara = 'BA';
    case NotaDinas = 'ND';

    public function label(): string
    {
        return match ($this) {
            self::SuratKeterangan => 'Surat Keterangan',
            self::BeritaAcara => 'Berita Acara',
            self::NotaDinas => 'Nota Dinas',
        };
    }
}
