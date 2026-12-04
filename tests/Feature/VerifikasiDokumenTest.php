<?php

namespace Tests\Feature;

use App\Models\Dokumen;
use App\Models\User;
use App\Services\PenerbitDokumen;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class VerifikasiDokumenTest extends TestCase
{
    use RefreshDatabase;

    private Dokumen $dokumen;

    protected function setUp(): void
    {
        parent::setUp();
        Storage::fake('local');

        $this->dokumen = app(PenerbitDokumen::class)->terbitkan(User::factory()->create(), [
            'jenis' => 'SK',
            'perihal' => 'Keterangan aktif bekerja',
            'isi' => 'Isi rahasia yang tidak boleh tampil di halaman publik.',
            'tanggal' => '2026-12-04',
            'penandatangan_nama' => 'Sari Wulandari',
            'penandatangan_jabatan' => 'Kepala Bidang',
        ]);
    }

    public function test_halaman_verifikasi_publik_menyatakan_dokumen_asli_tanpa_menampilkan_isi(): void
    {
        $this->get(route('verifikasi.show', $this->dokumen))
            ->assertOk()
            ->assertSee('Dokumen asli')
            ->assertSee($this->dokumen->nomor)
            ->assertDontSee('Isi rahasia');
    }

    public function test_dokumen_yang_dicabut_ditandai_dicabut(): void
    {
        $this->dokumen->forceFill(['dicabut_pada' => now(), 'alasan_pencabutan' => 'Mutasi'])->save();

        $this->get(route('verifikasi.show', $this->dokumen))
            ->assertOk()
            ->assertSee('Dokumen telah dicabut')
            ->assertSee('Mutasi');
    }

    public function test_perubahan_data_langsung_di_database_terdeteksi(): void
    {
        // Mensimulasikan seseorang mengubah perihal langsung di database, di luar aplikasi.
        DB::table('dokumen')->where('id', $this->dokumen->id)->update(['perihal' => 'Perihal palsu']);

        $this->get(route('verifikasi.show', $this->dokumen))
            ->assertOk()
            ->assertSee('Data dokumen tidak cocok');
    }

    public function test_kode_verifikasi_tidak_dikenal_menghasilkan_404(): void
    {
        $this->get('/v/'.str_repeat('0', 40))->assertNotFound();
    }

    public function test_file_asli_dikenali_saat_diunggah(): void
    {
        $file = UploadedFile::fake()->createWithContent('dokumen.pdf', Storage::disk('local')->get($this->dokumen->path_file));

        $this->post(route('verifikasi.cek-file'), ['file' => $file])
            ->assertRedirect(route('verifikasi.show', $this->dokumen))
            ->assertSessionHas('file_cocok', true);
    }

    public function test_file_yang_diubah_satu_byte_ditolak(): void
    {
        $isi = Storage::disk('local')->get($this->dokumen->path_file)."\n";
        $file = UploadedFile::fake()->createWithContent('dokumen.pdf', $isi);

        $this->from(route('verifikasi.form-file'))
            ->post(route('verifikasi.cek-file'), ['file' => $file])
            ->assertRedirect(route('verifikasi.form-file'))
            ->assertSessionHas('tidak_cocok', true);
    }

    public function test_cek_file_hanya_menerima_pdf(): void
    {
        $file = UploadedFile::fake()->create('foto.jpg', 10, 'image/jpeg');

        $this->post(route('verifikasi.cek-file'), ['file' => $file])->assertSessionHasErrors('file');
    }
}
