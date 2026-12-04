<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>{{ $dokumen->nomor }}</title>
    <style>
        @page { margin: 2.2cm 2.4cm; }
        body { font-family: 'DejaVu Sans', sans-serif; font-size: 11pt; color: #1e293b; line-height: 1.55; }
        .kop { border-bottom: 3px double #0f172a; padding-bottom: 10px; text-align: center; }
        .kop .instansi { font-size: 14pt; font-weight: bold; letter-spacing: 1px; }
        .kop .alamat { font-size: 9pt; color: #475569; }
        .judul { text-align: center; margin-top: 28px; }
        .judul .jenis { font-size: 13pt; font-weight: bold; text-decoration: underline; text-transform: uppercase; }
        .judul .nomor { font-size: 10pt; margin-top: 2px; }
        .perihal { margin-top: 24px; }
        .isi { margin-top: 12px; text-align: justify; white-space: pre-line; }
        .ttd { margin-top: 40px; width: 100%; }
        .ttd td { vertical-align: top; }
        .qr img { width: 110px; height: 110px; }
        .qr .catatan { font-size: 7.5pt; color: #64748b; width: 200px; }
        .footer { position: fixed; bottom: -1.2cm; left: 0; right: 0; font-size: 7.5pt; color: #94a3b8; text-align: center; }
    </style>
</head>
<body>
    <div class="kop">
        <div class="instansi">{{ strtoupper(config('dokumen.instansi')) }}</div>
        <div class="alamat">{{ config('dokumen.alamat') }}</div>
    </div>

    <div class="judul">
        <div class="jenis">{{ $dokumen->jenis->label() }}</div>
        <div class="nomor">Nomor: {{ $dokumen->nomor }}</div>
    </div>

    <div class="perihal"><strong>Perihal:</strong> {{ $dokumen->perihal }}</div>
    <div class="isi">{{ $dokumen->isi }}</div>

    <table class="ttd">
        <tr>
            <td class="qr">
                <img src="{{ $qr }}" alt="QR">
                <div class="catatan">Pindai QR untuk memeriksa keaslian dokumen ini.</div>
            </td>
            <td style="width: 45%;">
                {{ config('dokumen.kota') }}, {{ $dokumen->tanggal->translatedFormat('j F Y') }}<br>
                {{ $dokumen->penandatangan_jabatan }},<br><br><br><br>
                <strong>{{ $dokumen->penandatangan_nama }}</strong>
            </td>
        </tr>
    </table>

    <div class="footer">Dokumen ini diterbitkan secara elektronik. Kode verifikasi: {{ $dokumen->kode_verifikasi }}</div>
</body>
</html>
