<x-layout :judul="$dokumen->nomor">
    <a href="{{ route('dokumen.index') }}" class="text-sm text-slate-500 hover:text-slate-700">&larr; Dokumen saya</a>

    <div class="mt-3 grid gap-6 md:grid-cols-3">
        <div class="card p-6 md:col-span-2">
            <div class="flex items-start justify-between gap-4">
                <div>
                    <p class="text-xs uppercase tracking-wide text-slate-500">{{ $dokumen->jenis->label() }}</p>
                    <h1 class="mt-1 text-lg font-semibold text-slate-900">{{ $dokumen->perihal }}</h1>
                    <p class="mt-1 font-mono text-sm text-slate-600">{{ $dokumen->nomor }}</p>
                </div>
                <x-status-badge :dokumen="$dokumen" />
            </div>

            <div class="mt-6 whitespace-pre-line text-sm leading-relaxed text-slate-700">{{ $dokumen->isi }}</div>

            <dl class="mt-6 grid grid-cols-2 gap-4 border-t border-slate-100 pt-4 text-sm">
                <div>
                    <dt class="text-slate-500">Tanggal</dt>
                    <dd class="font-medium">{{ $dokumen->tanggal->translatedFormat('j F Y') }}</dd>
                </div>
                <div>
                    <dt class="text-slate-500">Penandatangan</dt>
                    <dd class="font-medium">{{ $dokumen->penandatangan_nama }}</dd>
                    <dd class="text-slate-500">{{ $dokumen->penandatangan_jabatan }}</dd>
                </div>
            </dl>

            @if ($dokumen->dicabut())
                <div class="mt-6 rounded-lg bg-slate-100 px-4 py-3 text-sm text-slate-700">
                    Dicabut pada {{ $dokumen->dicabut_pada->translatedFormat('j F Y H:i') }}: {{ $dokumen->alasan_pencabutan }}
                </div>
            @endif
        </div>

        <div class="space-y-4">
            <div class="card p-6 text-center">
                <img src="{{ $qr }}" alt="QR verifikasi" class="mx-auto size-44">
                <p class="mt-2 text-xs text-slate-500">Pindai untuk memverifikasi</p>
                <a href="{{ $dokumen->urlVerifikasi() }}" class="mt-1 block break-all text-xs text-emerald-700 hover:underline">{{ $dokumen->urlVerifikasi() }}</a>
            </div>

            <a href="{{ route('dokumen.unduh', $dokumen) }}" class="btn-primary w-full">Unduh PDF</a>

            @can('cabut', $dokumen)
                <form method="POST" action="{{ route('dokumen.cabut', $dokumen) }}" class="card space-y-3 p-4">
                    @csrf
                    <label for="alasan_pencabutan" class="label">Cabut dokumen</label>
                    <input id="alasan_pencabutan" name="alasan_pencabutan" class="input" placeholder="Alasan pencabutan" required>
                    @error('alasan_pencabutan') <p class="error">{{ $message }}</p> @enderror
                    <button class="btn-danger w-full" onclick="return confirm('Dokumen yang dicabut tidak dapat diberlakukan kembali. Lanjutkan?')">Cabut</button>
                </form>
            @endcan
        </div>
    </div>
</x-layout>
