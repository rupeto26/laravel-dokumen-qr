<?php

namespace App\Services;

use App\Models\Dokumen;

/**
 * Menghitung sidik digital (SHA-256) dari isi dokumen.
 *
 * Sidik disimpan saat dokumen terbit. Saat diverifikasi, sidik dihitung ulang
 * dari data yang ada sekarang; jika berbeda, berarti data diubah di luar alur aplikasi.
 */
class SidikDokumen
{
    public function hitung(Dokumen $dokumen): string
    {
        $data = [
            'nomor' => $dokumen->nomor,
            'jenis' => $dokumen->jenis->value,
            'perihal' => $dokumen->perihal,
            'isi' => $dokumen->isi,
            'tanggal' => $dokumen->tanggal->toDateString(),
            'penandatangan_nama' => $dokumen->penandatangan_nama,
            'penandatangan_jabatan' => $dokumen->penandatangan_jabatan,
            'kode_verifikasi' => $dokumen->kode_verifikasi,
        ];

        $json = json_encode($data, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_THROW_ON_ERROR);

        return hash_hmac('sha256', $json, config('app.key'));
    }
}
