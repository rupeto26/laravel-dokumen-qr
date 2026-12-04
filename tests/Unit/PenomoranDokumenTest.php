<?php

namespace Tests\Unit;

use App\Enums\JenisDokumen;
use App\Services\PenomoranDokumen;
use Illuminate\Support\Carbon;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

class PenomoranDokumenTest extends TestCase
{
    #[DataProvider('contohNomor')]
    public function test_format_nomor(JenisDokumen $jenis, int $urut, string $tanggal, string $harapan): void
    {
        $nomor = (new PenomoranDokumen)->format($jenis, $urut, Carbon::parse($tanggal));

        $this->assertSame($harapan, $nomor);
    }

    public static function contohNomor(): array
    {
        return [
            'januari' => [JenisDokumen::BeritaAcara, 1, '2026-01-05', '001/BA/I/2026'],
            'april' => [JenisDokumen::NotaDinas, 42, '2026-04-30', '042/ND/IV/2026'],
            'desember' => [JenisDokumen::SuratKeterangan, 7, '2026-12-04', '007/SK/XII/2026'],
            'lebih dari 3 digit' => [JenisDokumen::BeritaAcara, 1234, '2027-09-01', '1234/BA/IX/2027'],
        ];
    }
}
