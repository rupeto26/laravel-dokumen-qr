@php
    use App\Enums\StatusVerifikasi;
    $warna = match ($status) {
        StatusVerifikasi::Asli => ['border-emerald-200 bg-emerald-50', 'text-emerald-800', 'bg-emerald-600', '✓'],
        StatusVerifikasi::Dicabut => ['border-slate-300 bg-slate-100', 'text-slate-800', 'bg-slate-500', '–'],
        StatusVerifikasi::DataBerubah => ['border-red-200 bg-red-50', 'text-red-800', 'bg-red-600', '!'],
    };
@endphp

<x-layout judul="Verifikasi dokumen">
    <div class="mx-auto max-w-xl">
        <div class="rounded-xl border p-6 {{ $warna[0] }}">
            <div class="flex items-center gap-3">
                <span class="grid size-10 shrink-0 place-items-center rounded-full text-lg font-bold text-white {{ $warna[2] }}">{{ $warna[3] }}</span>
                <div>
                    <h1 class="text-lg font-semibold {{ $warna[1] }}">{{ $status->judul() }}</h1>
                    <p class="text-sm {{ $warna[1] }}">{{ $status->keterangan() }}</p>
                </div>
            </div>

            @if (session('file_cocok'))
                <p class="mt-4 rounded-lg bg-white/70 px-3 py-2 text-sm text-slate-700">
                    File yang Anda unggah identik dengan file yang diterbitkan.
                </p>
            @endif
        </div>

        <div class="card mt-4 p-6">
            <dl class="space-y-3 text-sm">
                <div class="flex justify-between gap-4"><dt class="text-slate-500">Nomor</dt><dd class="font-mono font-medium">{{ $dokumen->nomor }}</dd></div>
                <div class="flex justify-between gap-4"><dt class="text-slate-500">Jenis</dt><dd class="font-medium">{{ $dokumen->jenis->label() }}</dd></div>
                <div class="flex justify-between gap-4"><dt class="text-slate-500">Perihal</dt><dd class="text-right font-medium">{{ $dokumen->perihal }}</dd></div>
                <div class="flex justify-between gap-4"><dt class="text-slate-500">Tanggal</dt><dd class="font-medium">{{ $dokumen->tanggal->translatedFormat('j F Y') }}</dd></div>
                <div class="flex justify-between gap-4"><dt class="text-slate-500">Penandatangan</dt><dd class="text-right font-medium">{{ $dokumen->penandatangan_nama }}<br><span class="font-normal text-slate-500">{{ $dokumen->penandatangan_jabatan }}</span></dd></div>
                @if ($dokumen->dicabut())
                    <div class="flex justify-between gap-4"><dt class="text-slate-500">Dicabut</dt><dd class="text-right font-medium">{{ $dokumen->dicabut_pada->translatedFormat('j F Y') }}<br><span class="font-normal text-slate-500">{{ $dokumen->alasan_pencabutan }}</span></dd></div>
                @endif
            </dl>
            <p class="mt-4 border-t border-slate-100 pt-4 text-xs text-slate-500">
                Isi lengkap dokumen tidak ditampilkan di halaman publik. Untuk memastikan file yang Anda terima tidak diubah,
                <a href="{{ route('verifikasi.form-file') }}" class="text-emerald-700 hover:underline">unggah file PDF-nya di sini</a>.
            </p>
        </div>
    </div>
</x-layout>
