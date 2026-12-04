<x-layout judul="Masuk">
    <div class="mx-auto max-w-sm">
        <h1 class="text-xl font-semibold text-slate-900">Masuk sebagai penerbit</h1>
        <p class="mt-1 text-sm text-slate-500">Hanya penerbit yang dapat membuat dan mencabut dokumen.</p>

        <form method="POST" action="{{ route('login') }}" class="card mt-6 space-y-4 p-6">
            @csrf
            <div>
                <label for="email" class="label">Email</label>
                <input id="email" name="email" type="email" value="{{ old('email') }}" class="input" required autofocus>
                @error('email') <p class="error">{{ $message }}</p> @enderror
            </div>
            <div>
                <label for="password" class="label">Kata sandi</label>
                <input id="password" name="password" type="password" class="input" required>
            </div>
            <label class="flex items-center gap-2 text-sm text-slate-600">
                <input type="checkbox" name="ingat" class="rounded border-slate-300"> Ingat saya
            </label>
            <button class="btn-primary w-full">Masuk</button>
        </form>
    </div>
</x-layout>
