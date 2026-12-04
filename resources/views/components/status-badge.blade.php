@props(['dokumen'])

@php
    $status = $dokumen->statusVerifikasi();
    $kelas = match ($status) {
        \App\Enums\StatusVerifikasi::Asli => 'bg-emerald-50 text-emerald-700 ring-emerald-600/20',
        \App\Enums\StatusVerifikasi::Dicabut => 'bg-slate-100 text-slate-600 ring-slate-500/20',
        \App\Enums\StatusVerifikasi::DataBerubah => 'bg-red-50 text-red-700 ring-red-600/20',
    };
    $label = match ($status) {
        \App\Enums\StatusVerifikasi::Asli => 'Berlaku',
        \App\Enums\StatusVerifikasi::Dicabut => 'Dicabut',
        \App\Enums\StatusVerifikasi::DataBerubah => 'Data berubah',
    };
@endphp

<span class="inline-flex rounded-full px-2 py-0.5 text-xs font-medium ring-1 ring-inset {{ $kelas }}">{{ $label }}</span>
