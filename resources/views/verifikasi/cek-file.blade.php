<x-layout judul="Cek keaslian file">
    <div class="mx-auto max-w-xl">
        <h1 class="text-xl font-semibold text-slate-900">Cek keaslian file</h1>
        <p class="mt-1 text-sm text-slate-500">
            Unggah file PDF yang Anda terima. Sistem menghitung sidik digital (SHA-256) file tersebut dan mencocokkannya
            dengan file yang pernah diterbitkan. Perubahan sekecil apa pun membuat sidiknya berbeda. File tidak disimpan.
        </p>

        @if (session('tidak_cocok'))
            <div class="mt-6 rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-800">
                File ini tidak cocok dengan dokumen mana pun yang diterbitkan. Kemungkinan file telah diubah atau bukan berasal dari sistem ini.
            </div>
        @endif

        <form method="POST" action="{{ route('verifikasi.cek-file') }}" enctype="multipart/form-data" class="card mt-6 space-y-4 p-6">
            @csrf
            <input type="file" name="file" accept="application/pdf" required
                class="block w-full text-sm text-slate-600 file:mr-4 file:rounded-lg file:border-0 file:bg-emerald-50 file:px-4 file:py-2 file:text-sm file:font-medium file:text-emerald-700 hover:file:bg-emerald-100">
            @error('file') <p class="error">{{ $message }}</p> @enderror
            <button class="btn-primary">Periksa</button>
        </form>
    </div>
</x-layout>
