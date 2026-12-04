<?php

namespace App\Models;

use App\Enums\JenisDokumen;
use App\Enums\StatusVerifikasi;
use App\Services\SidikDokumen;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Table;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Table('dokumen')]
#[Fillable([
    'penerbit_id', 'jenis', 'tahun', 'urut', 'nomor', 'perihal', 'isi', 'tanggal',
    'penandatangan_nama', 'penandatangan_jabatan', 'kode_verifikasi',
    'sidik_data', 'sidik_file', 'path_file',
])]
class Dokumen extends Model
{
    protected function casts(): array
    {
        return [
            'jenis' => JenisDokumen::class,
            'tanggal' => 'date',
            'dicabut_pada' => 'datetime',
        ];
    }

    public function getRouteKeyName(): string
    {
        return 'kode_verifikasi';
    }

    /** @return BelongsTo<User, $this> */
    public function penerbit(): BelongsTo
    {
        return $this->belongsTo(User::class, 'penerbit_id');
    }

    public function dicabut(): bool
    {
        return $this->dicabut_pada !== null;
    }

    public function statusVerifikasi(): StatusVerifikasi
    {
        if (! hash_equals($this->sidik_data, app(SidikDokumen::class)->hitung($this))) {
            return StatusVerifikasi::DataBerubah;
        }

        return $this->dicabut() ? StatusVerifikasi::Dicabut : StatusVerifikasi::Asli;
    }

    public function urlVerifikasi(): string
    {
        return route('verifikasi.show', $this);
    }
}
