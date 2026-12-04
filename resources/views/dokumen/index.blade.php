<x-layout judul="Dokumen saya">
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-xl font-semibold text-slate-900">Dokumen saya</h1>
            <p class="mt-1 text-sm text-slate-500">Dokumen yang Anda terbitkan beserta status keabsahannya.</p>
        </div>
        <a href="{{ route('dokumen.create') }}" class="btn-primary">+ Terbitkan dokumen</a>
    </div>

    <div class="card mt-6 overflow-hidden">
        <table class="w-full text-left text-sm">
            <thead class="border-b border-slate-200 bg-slate-50 text-xs uppercase tracking-wide text-slate-500">
                <tr>
                    <th class="px-4 py-3">Nomor</th>
                    <th class="px-4 py-3">Perihal</th>
                    <th class="px-4 py-3">Tanggal</th>
                    <th class="px-4 py-3">Status</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse ($daftarDokumen as $dokumen)
                    <tr class="hover:bg-slate-50">
                        <td class="px-4 py-3 font-mono text-xs">
                            <a href="{{ route('dokumen.show', $dokumen) }}" class="text-emerald-700 hover:underline">{{ $dokumen->nomor }}</a>
                        </td>
                        <td class="px-4 py-3">
                            <div class="font-medium text-slate-900">{{ $dokumen->perihal }}</div>
                            <div class="text-xs text-slate-500">{{ $dokumen->jenis->label() }}</div>
                        </td>
                        <td class="px-4 py-3 text-slate-600">{{ $dokumen->tanggal->translatedFormat('j M Y') }}</td>
                        <td class="px-4 py-3"><x-status-badge :dokumen="$dokumen" /></td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="px-4 py-10 text-center text-slate-500">Belum ada dokumen.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-4">{{ $daftarDokumen->links() }}</div>
</x-layout>
