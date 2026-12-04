<?php

namespace App\Enums;

enum StatusVerifikasi: string
{
    case Asli = 'asli';
    case Dicabut = 'dicabut';
    case DataBerubah = 'data_berubah';

    public function judul(): string
    {
        return match ($this) {
            self::Asli => 'Dokumen asli',
            self::Dicabut => 'Dokumen telah dicabut',
            self::DataBerubah => 'Data dokumen tidak cocok',
        };
    }

    public function keterangan(): string
    {
        return match ($this) {
            self::Asli => 'Dokumen ini diterbitkan oleh sistem dan datanya masih sama seperti saat diterbitkan.',
            self::Dicabut => 'Dokumen ini pernah diterbitkan, tetapi sudah dinyatakan tidak berlaku.',
            self::DataBerubah => 'Data dokumen di sistem berbeda dari sidik digital saat diterbitkan. Jangan gunakan dokumen ini dan hubungi penerbit.',
        };
    }
}
