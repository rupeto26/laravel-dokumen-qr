<x-layout judul="Terbitkan dokumen">
    <h1 class="text-xl font-semibold text-slate-900">Terbitkan dokumen</h1>
    <p class="mt-1 text-sm text-slate-500">Nomor dokumen dan QR code dibuat otomatis setelah dokumen disimpan.</p>

    <form method="POST" action="{{ route('dokumen.store') }}" class="card mt-6 grid gap-5 p-6 md:grid-cols-2">
        @csrf
        <div>
            <label for="jenis" class="label">Jenis dokumen</label>
            <select id="jenis" name="jenis" class="input" required>
                @foreach ($daftarJenis as $jenis)
                    <option value="{{ $jenis->value }}" @selected(old('jenis') === $jenis->value)>{{ $jenis->label() }}</option>
                @endforeach
            </select>
            @error('jenis') <p class="error">{{ $message }}</p> @enderror
        </div>
        <div>
            <label for="tanggal" class="label">Tanggal</label>
            <input id="tanggal" name="tanggal" type="date" value="{{ old('tanggal', now()->toDateString()) }}" class="input" required>
            @error('tanggal') <p class="error">{{ $message }}</p> @enderror
        </div>
        <div class="md:col-span-2">
            <label for="perihal" class="label">Perihal</label>
            <input id="perihal" name="perihal" value="{{ old('perihal') }}" class="input" maxlength="200" required>
            @error('perihal') <p class="error">{{ $message }}</p> @enderror
        </div>
        <div class="md:col-span-2">
            <label for="isi" class="label">Isi</label>
            <textarea id="isi" name="isi" rows="8" class="input" maxlength="5000" required>{{ old('isi') }}</textarea>
            @error('isi') <p class="error">{{ $message }}</p> @enderror
        </div>
        <div>
            <label for="penandatangan_nama" class="label">Nama penandatangan</label>
            <input id="penandatangan_nama" name="penandatangan_nama" value="{{ old('penandatangan_nama', $user->name) }}" class="input" required>
            @error('penandatangan_nama') <p class="error">{{ $message }}</p> @enderror
        </div>
        <div>
            <label for="penandatangan_jabatan" class="label">Jabatan penandatangan</label>
            <input id="penandatangan_jabatan" name="penandatangan_jabatan" value="{{ old('penandatangan_jabatan') }}" class="input" required>
            @error('penandatangan_jabatan') <p class="error">{{ $message }}</p> @enderror
        </div>
        <div class="flex gap-3 md:col-span-2">
            <button class="btn-primary">Terbitkan</button>
            <a href="{{ route('dokumen.index') }}" class="btn-secondary">Batal</a>
        </div>
    </form>
</x-layout>
