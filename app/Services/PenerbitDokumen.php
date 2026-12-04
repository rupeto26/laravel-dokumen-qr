<?php

namespace App\Services;

use App\Enums\JenisDokumen;
use App\Models\Dokumen;
use App\Models\User;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

/**
 * Menerbitkan dokumen: memberi nomor, menghitung sidik, membuat PDF ber-QR, lalu menyimpannya.
 */
class PenerbitDokumen
{
    private const PERCOBAAN_MAKSIMAL = 3;

    public function __construct(
        private readonly PenomoranDokumen $penomoran,
        private readonly SidikDokumen $sidik,
        private readonly PembuatQrCode $qr,
    ) {}

    /**
     * @param  array{jenis: string, perihal: string, isi: string, tanggal: string, penandatangan_nama: string, penandatangan_jabatan: string}  $data
     */
    public function terbitkan(User $penerbit, array $data): Dokumen
    {
        $jenis = JenisDokumen::from($data['jenis']);
        $tanggal = Carbon::parse($data['tanggal']);

        // Dua penerbitan bersamaan bisa mendapat nomor urut yang sama. Unique index
        // menolak salah satunya, dan yang ditolak cukup mencoba lagi dengan nomor baru.
        for ($percobaan = 1; ; $percobaan++) {
            try {
                return DB::transaction(fn () => $this->simpan($penerbit, $jenis, $tanggal, $data));
            } catch (UniqueConstraintViolationException $e) {
                if ($percobaan >= self::PERCOBAAN_MAKSIMAL) {
                    throw $e;
                }
            }
        }
    }

    private function simpan(User $penerbit, JenisDokumen $jenis, Carbon $tanggal, array $data): Dokumen
    {
        $dokumen = new Dokumen([
            ...$this->penomoran->berikutnya($jenis, $tanggal),
            'penerbit_id' => $penerbit->id,
            'jenis' => $jenis,
            'tanggal' => $tanggal,
            'perihal' => $data['perihal'],
            'isi' => $data['isi'],
            'penandatangan_nama' => $data['penandatangan_nama'],
            'penandatangan_jabatan' => $data['penandatangan_jabatan'],
            'kode_verifikasi' => bin2hex(random_bytes(20)),
        ]);

        $dokumen->sidik_data = $this->sidik->hitung($dokumen);

        $pdf = Pdf::loadView('pdf.dokumen', [
            'dokumen' => $dokumen,
            'qr' => $this->qr->dataUri($dokumen->urlVerifikasi()),
        ])->setPaper('a4')->output();

        $dokumen->path_file = "dokumen/{$dokumen->kode_verifikasi}.pdf";
        $dokumen->sidik_file = hash('sha256', $pdf);

        Storage::disk('local')->put($dokumen->path_file, $pdf);

        try {
            $dokumen->save();
        } catch (\Throwable $e) {
            Storage::disk('local')->delete($dokumen->path_file);
            throw $e;
        }

        return $dokumen;
    }
}
