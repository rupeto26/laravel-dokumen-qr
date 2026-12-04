# Dokumen QR

[![tests](https://github.com/rupeto26/laravel-dokumen-qr/actions/workflows/tests.yml/badge.svg)](https://github.com/rupeto26/laravel-dokumen-qr/actions/workflows/tests.yml)

Aplikasi Laravel untuk menerbitkan dokumen resmi (surat keterangan, berita acara, nota dinas) yang **keasliannya bisa diperiksa siapa saja lewat QR code**.

Setiap dokumen mendapat nomor otomatis, PDF dengan QR di bagian tanda tangan, dan sidik digital. Saat QR dipindai, halaman verifikasi publik menyatakan dokumen itu **asli**, **dicabut**, atau **datanya berubah**. Penerima juga bisa mengunggah file PDF-nya untuk memastikan file itu tidak diedit sedikit pun.

> Proyek demo dengan data fiktif. Instansi, nama, dan isi dokumen hanya contoh.

![Detail dokumen dengan QR verifikasi](docs/screenshots/detail-dokumen.png)

| Verifikasi: dokumen asli | Verifikasi: dokumen dicabut |
|---|---|
| ![Dokumen asli](docs/screenshots/verifikasi-asli.png) | ![Dokumen dicabut](docs/screenshots/verifikasi-dicabut.png) |

## Fitur

- **Penomoran otomatis** dengan format `007/BA/XII/2026`: urut per jenis dokumen, kembali ke `001` setiap tahun, dan tetap aman saat dua dokumen diterbitkan bersamaan.
- **PDF ber-QR** yang dibuat sekali saat terbit dan disimpan, sehingga file yang beredar selalu sama dengan yang tercatat.
- **Verifikasi publik** tanpa login di `/v/{kode}`, dengan tiga status: asli, dicabut (beserta alasannya), atau data berubah.
- **Cek keaslian file**: unggah PDF, lalu sidik SHA-256-nya dicocokkan dengan file yang pernah diterbitkan.
- **Pencabutan dokumen** oleh penerbitnya, disertai alasan. Dokumen yang dicabut tetap bisa diverifikasi, tetapi dinyatakan tidak berlaku.
- **Hak akses**: hanya penerbit yang bisa melihat isi lengkap, mengunduh, dan mencabut dokumennya.

## Cara kerja verifikasi

```
Terbit ──► nomor urut ──► sidik data (HMAC-SHA256) ──► PDF + QR ──► sidik file (SHA-256)
                                                                        │
Pindai QR ──► /v/{kode} ──► hitung ulang sidik data ──► cocok? ──► Asli / Dicabut
                                                     └─ tidak ──► Data berubah
Unggah PDF ──► SHA-256 file ──► dicari di sidik_file ──► ketemu? ──► halaman verifikasi
```

Beberapa keputusan desain:

| Keputusan | Alasan |
|---|---|
| Kode verifikasi 40 karakter acak, bukan ID | Nomor dokumen dan ID mudah ditebak; kode acak mencegah orang menelusuri dokumen lain. |
| Sidik data memakai HMAC dengan `APP_KEY` | Orang yang bisa mengubah database tetap tidak bisa membuat sidik baru yang valid, sehingga perubahan langsung di database terdeteksi. |
| Nomor urut dijaga unique index + coba ulang | `lockForUpdate` mencegah bentrok di MySQL/PostgreSQL; unique index menjadi pengaman terakhir di semua database, dan penerbitan yang kalah balapan cukup mengambil nomor berikutnya. |
| Halaman publik tidak menampilkan isi dokumen | Pemindai cukup tahu dokumen itu sah; isi lengkap hanya untuk pemegang file. |
| File unggahan tidak disimpan | Yang dibutuhkan hanya sidiknya. |

## Teknologi

Laravel 13 · PHP 8.3 · SQLite/MySQL · Blade + Tailwind CSS 4 · [barryvdh/laravel-dompdf](https://github.com/barryvdh/laravel-dompdf) · [chillerlan/php-qrcode](https://github.com/chillerlan/php-qrcode) · PHPUnit

## Menjalankan

```bash
git clone https://github.com/rupeto26/laravel-dokumen-qr.git
cd laravel-dokumen-qr
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate --seed
npm install && npm run build
php artisan serve
```

Buka http://localhost:8000 dan masuk dengan `penerbit@contoh.test` / `password`. Seeder membuat empat dokumen contoh, salah satunya sudah dicabut.

Untuk mencoba pemindaian QR dari ponsel, set `APP_URL` ke alamat yang bisa dijangkau ponsel (misalnya IP komputer di jaringan yang sama) sebelum menjalankan seeder.

## Pengujian

```bash
php artisan test
```

17 test mencakup format dan urutan nomor (termasuk pergantian tahun), validasi, hak akses penerbit, pencabutan, ketiga status verifikasi, deteksi perubahan data di database, serta cek file asli dan file yang diubah satu byte.

## Struktur penting

```
app/
├── Enums/                 JenisDokumen, StatusVerifikasi
├── Http/Controllers/      DokumenController (penerbit), VerifikasiController (publik)
├── Models/Dokumen.php     status verifikasi dihitung dari sidik data
├── Policies/              hanya penerbit yang boleh melihat & mencabut
└── Services/
    ├── PenerbitDokumen    alur terbit: nomor → sidik → PDF → simpan
    ├── PenomoranDokumen   nomor urut & format Romawi
    ├── SidikDokumen       HMAC-SHA256 dari data dokumen
    └── PembuatQrCode      QR PNG untuk PDF dan halaman detail
resources/views/pdf/       templat PDF
tests/                     Feature & Unit
```

## Lisensi

MIT
