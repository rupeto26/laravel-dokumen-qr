<?php

namespace App\Http\Controllers;

use App\Models\Dokumen;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

/**
 * Halaman publik (tanpa login) untuk memeriksa keaslian dokumen.
 */
class VerifikasiController extends Controller
{
    public function show(Dokumen $dokumen): View
    {
        return view('verifikasi.show', [
            'dokumen' => $dokumen,
            'status' => $dokumen->statusVerifikasi(),
        ]);
    }

    public function formCekFile(): View
    {
        return view('verifikasi.cek-file');
    }

    /**
     * Mencocokkan sidik SHA-256 file yang diunggah dengan file yang pernah diterbitkan.
     * File tidak disimpan; hanya sidiknya yang dihitung.
     */
    public function cekFile(Request $request): RedirectResponse
    {
        $request->validate([
            'file' => ['required', 'file', 'mimes:pdf', 'max:5120'],
        ]);

        $sidik = hash_file('sha256', $request->file('file')->getRealPath());
        $dokumen = Dokumen::firstWhere('sidik_file', $sidik);

        if ($dokumen === null) {
            return back()->with('tidak_cocok', true);
        }

        return redirect()
            ->route('verifikasi.show', $dokumen)
            ->with('file_cocok', true);
    }
}
