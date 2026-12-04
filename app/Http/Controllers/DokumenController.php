<?php

namespace App\Http\Controllers;

use App\Enums\JenisDokumen;
use App\Http\Requests\TerbitkanDokumenRequest;
use App\Models\Dokumen;
use App\Services\PembuatQrCode;
use App\Services\PenerbitDokumen;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class DokumenController extends Controller
{
    public function index(Request $request): View
    {
        $dokumen = $request->user()->dokumen()
            ->latest('id')
            ->paginate(10);

        return view('dokumen.index', ['daftarDokumen' => $dokumen]);
    }

    public function create(Request $request): View
    {
        return view('dokumen.create', [
            'daftarJenis' => JenisDokumen::cases(),
            'user' => $request->user(),
        ]);
    }

    public function store(TerbitkanDokumenRequest $request, PenerbitDokumen $penerbit): RedirectResponse
    {
        $dokumen = $penerbit->terbitkan($request->user(), $request->validated());

        return redirect()
            ->route('dokumen.show', $dokumen)
            ->with('status', "Dokumen {$dokumen->nomor} berhasil diterbitkan.");
    }

    public function show(Dokumen $dokumen, PembuatQrCode $qr): View
    {
        Gate::authorize('view', $dokumen);

        return view('dokumen.show', [
            'dokumen' => $dokumen,
            'qr' => $qr->dataUri($dokumen->urlVerifikasi()),
        ]);
    }

    public function unduh(Dokumen $dokumen): StreamedResponse
    {
        Gate::authorize('view', $dokumen);

        $namaFile = str_replace('/', '-', $dokumen->nomor).'.pdf';

        return Storage::disk('local')->download($dokumen->path_file, $namaFile);
    }

    public function cabut(Request $request, Dokumen $dokumen): RedirectResponse
    {
        Gate::authorize('cabut', $dokumen);

        $data = $request->validate([
            'alasan_pencabutan' => ['required', 'string', 'max:255'],
        ]);

        $dokumen->forceFill([
            'dicabut_pada' => now(),
            'alasan_pencabutan' => $data['alasan_pencabutan'],
        ])->save();

        return back()->with('status', "Dokumen {$dokumen->nomor} telah dicabut.");
    }
}
