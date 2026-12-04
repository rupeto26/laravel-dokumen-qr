<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $judul ?? 'Dokumen QR' }} · {{ config('app.name') }}</title>
    @vite(['resources/css/app.css'])
</head>
<body class="min-h-screen bg-slate-50 font-sans text-slate-800 antialiased">
    <header class="border-b border-slate-200 bg-white">
        <div class="mx-auto flex max-w-5xl items-center justify-between px-4 py-3">
            <a href="{{ auth()->check() ? route('dokumen.index') : route('verifikasi.form-file') }}" class="flex items-center gap-2 font-semibold text-slate-900">
                <span class="grid size-8 place-items-center rounded-lg bg-emerald-700 text-xs font-bold text-white">QR</span>
                {{ config('app.name') }}
            </a>

            <nav class="flex items-center gap-4 text-sm">
                <a href="{{ route('verifikasi.form-file') }}" class="text-slate-600 hover:text-slate-900">Cek keaslian file</a>
                @auth
                    <a href="{{ route('dokumen.index') }}" class="text-slate-600 hover:text-slate-900">Dokumen saya</a>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button class="text-slate-600 hover:text-slate-900">Keluar ({{ auth()->user()->name }})</button>
                    </form>
                @else
                    <a href="{{ route('login') }}" class="text-slate-600 hover:text-slate-900">Masuk</a>
                @endauth
            </nav>
        </div>
    </header>

    <main class="mx-auto max-w-5xl px-4 py-8">
        @if (session('status'))
            <div class="mb-6 rounded-lg border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-800">
                {{ session('status') }}
            </div>
        @endif

        {{ $slot }}
    </main>

    <footer class="mx-auto max-w-5xl px-4 pb-8 text-xs text-slate-400">
        Proyek demo · data fiktif
    </footer>
</body>
</html>
