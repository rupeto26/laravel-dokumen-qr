<?php

namespace App\Services;

use App\Enums\JenisDokumen;
use App\Models\Dokumen;
use Carbon\CarbonInterface;

/**
 * Menentukan nomor urut berikutnya dan format nomor dokumen.
 *
 * Contoh: 007/BA/XII/2026 (urut 3 digit / kode jenis / bulan Romawi / tahun).
 * Nomor urut dihitung per jenis per tahun, sehingga kembali ke 001 setiap awal tahun.
 */
class PenomoranDokumen
{
    private const BULAN_ROMAWI = [
        1 => 'I', 'II', 'III', 'IV', 'V', 'VI', 'VII', 'VIII', 'IX', 'X', 'XI', 'XII',
    ];

    /**
     * Harus dipanggil di dalam transaksi database agar kunci baris berlaku.
     *
     * @return array{tahun: int, urut: int, nomor: string}
     */
    public function berikutnya(JenisDokumen $jenis, CarbonInterface $tanggal): array
    {
        $tahun = $tanggal->year;

        $urutTerakhir = Dokumen::query()
            ->where('jenis', $jenis)
            ->where('tahun', $tahun)
            ->lockForUpdate()
            ->max('urut');

        $urut = ((int) $urutTerakhir) + 1;

        return [
            'tahun' => $tahun,
            'urut' => $urut,
            'nomor' => $this->format($jenis, $urut, $tanggal),
        ];
    }

    public function format(JenisDokumen $jenis, int $urut, CarbonInterface $tanggal): string
    {
        return sprintf(
            '%03d/%s/%s/%d',
            $urut,
            $jenis->value,
            self::BULAN_ROMAWI[$tanggal->month],
            $tanggal->year,
        );
    }
}
