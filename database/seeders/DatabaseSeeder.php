<?php

namespace Database\Seeders;

use App\Models\User;
use App\Services\PenerbitDokumen;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(PenerbitDokumen $penerbit): void
    {
        $sari = User::factory()->create([
            'name' => 'Sari Wulandari',
            'email' => 'penerbit@contoh.test',
            'password' => 'password',
        ]);

        User::factory()->create([
            'name' => 'Budi Santoso',
            'email' => 'penerbit2@contoh.test',
            'password' => 'password',
        ]);

        $contoh = [
            ['BA', 'Serah terima arsip inaktif tahun 2020', "Pada hari ini telah dilakukan serah terima 12 boks arsip inaktif tahun 2020 dari Bagian Umum kepada Unit Kearsipan.\n\nArsip diterima dalam keadaan lengkap sesuai daftar arsip terlampir."],
            ['SK', 'Keterangan aktif bekerja', "Yang bertanda tangan di bawah ini menerangkan bahwa Sdr. Andi Pratama adalah pegawai yang masih aktif bekerja pada Dinas Arsip Kota Contoh.\n\nSurat keterangan ini dibuat untuk dipergunakan sebagaimana mestinya."],
            ['ND', 'Jadwal pemusnahan arsip semester II', "Sehubungan dengan program pemusnahan arsip, kami sampaikan bahwa kegiatan dijadwalkan pada minggu ketiga bulan ini.\n\nMohon setiap bidang menyiapkan daftar arsip usul musnah."],
            ['BA', 'Pemeriksaan kondisi ruang penyimpanan', 'Telah dilakukan pemeriksaan suhu dan kelembapan ruang penyimpanan arsip. Seluruh parameter berada dalam batas normal.'],
        ];

        foreach ($contoh as [$jenis, $perihal, $isi]) {
            $penerbit->terbitkan($sari, [
                'jenis' => $jenis,
                'perihal' => $perihal,
                'isi' => $isi,
                'tanggal' => now()->toDateString(),
                'penandatangan_nama' => $sari->name,
                'penandatangan_jabatan' => 'Kepala Bidang Pengelolaan Arsip',
            ]);
        }

        $sari->dokumen()->where('jenis', 'SK')->first()->forceFill([
            'dicabut_pada' => now(),
            'alasan_pencabutan' => 'Pegawai telah mutasi ke instansi lain.',
        ])->save();
    }
}
