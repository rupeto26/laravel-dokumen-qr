<?php

namespace Tests\Feature;

use App\Models\Dokumen;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class PenerbitanDokumenTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        Storage::fake('local');
    }

    private function dataDokumen(array $ubah = []): array
    {
        return [
            'jenis' => 'BA',
            'perihal' => 'Serah terima arsip',
            'isi' => 'Isi berita acara.',
            'tanggal' => '2026-12-04',
            'penandatangan_nama' => 'Sari Wulandari',
            'penandatangan_jabatan' => 'Kepala Bidang',
            ...$ubah,
        ];
    }

    public function test_tamu_tidak_bisa_menerbitkan_dokumen(): void
    {
        $this->post(route('dokumen.store'), $this->dataDokumen())->assertRedirect(route('login'));

        $this->assertDatabaseCount('dokumen', 0);
    }

    public function test_penerbit_menerbitkan_dokumen_dengan_nomor_pdf_dan_sidik(): void
    {
        $user = User::factory()->create();

        $respons = $this->actingAs($user)->post(route('dokumen.store'), $this->dataDokumen());

        $dokumen = Dokumen::sole();
        $respons->assertRedirect(route('dokumen.show', $dokumen));

        $this->assertSame('001/BA/XII/2026', $dokumen->nomor);
        $this->assertSame(40, strlen($dokumen->kode_verifikasi));
        Storage::disk('local')->assertExists($dokumen->path_file);
        $this->assertSame(hash('sha256', Storage::disk('local')->get($dokumen->path_file)), $dokumen->sidik_file);
        $this->assertStringStartsWith('%PDF', Storage::disk('local')->get($dokumen->path_file));
    }

    public function test_nomor_urut_per_jenis_dan_kembali_ke_satu_di_tahun_baru(): void
    {
        $user = User::factory()->create();
        $this->actingAs($user);

        $this->post(route('dokumen.store'), $this->dataDokumen());
        $this->post(route('dokumen.store'), $this->dataDokumen());
        $this->post(route('dokumen.store'), $this->dataDokumen(['jenis' => 'ND']));

        $this->travelTo('2027-01-02');
        $this->post(route('dokumen.store'), $this->dataDokumen(['tanggal' => '2027-01-02']));

        $this->assertSame(
            ['001/BA/XII/2026', '002/BA/XII/2026', '001/ND/XII/2026', '001/BA/I/2027'],
            Dokumen::orderBy('id')->pluck('nomor')->all(),
        );
    }

    public function test_validasi_menolak_jenis_tidak_dikenal_dan_tanggal_masa_depan(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->post(route('dokumen.store'), $this->dataDokumen([
                'jenis' => 'XX',
                'tanggal' => now()->addDay()->toDateString(),
            ]))
            ->assertSessionHasErrors(['jenis', 'tanggal']);

        $this->assertDatabaseCount('dokumen', 0);
    }

    public function test_hanya_penerbit_yang_bisa_melihat_mengunduh_dan_mencabut(): void
    {
        [$pemilik, $orangLain] = User::factory()->count(2)->create();
        $this->actingAs($pemilik)->post(route('dokumen.store'), $this->dataDokumen());
        $dokumen = Dokumen::sole();

        $this->actingAs($orangLain);
        $this->get(route('dokumen.show', $dokumen))->assertForbidden();
        $this->get(route('dokumen.unduh', $dokumen))->assertForbidden();
        $this->post(route('dokumen.cabut', $dokumen), ['alasan_pencabutan' => 'iseng'])->assertForbidden();

        $this->actingAs($pemilik);
        $this->get(route('dokumen.show', $dokumen))->assertOk()->assertSee($dokumen->nomor);
        $this->get(route('dokumen.unduh', $dokumen))->assertOk()->assertDownload('001-BA-XII-2026.pdf');
    }

    public function test_dokumen_yang_sudah_dicabut_tidak_bisa_dicabut_lagi(): void
    {
        $user = User::factory()->create();
        $this->actingAs($user)->post(route('dokumen.store'), $this->dataDokumen());
        $dokumen = Dokumen::sole();

        $this->post(route('dokumen.cabut', $dokumen), ['alasan_pencabutan' => 'Salah ketik'])->assertRedirect();
        $this->assertNotNull($dokumen->fresh()->dicabut_pada);

        $this->post(route('dokumen.cabut', $dokumen), ['alasan_pencabutan' => 'Lagi'])->assertForbidden();
        $this->assertSame('Salah ketik', $dokumen->fresh()->alasan_pencabutan);
    }
}
