<?php

namespace App\Http\Controllers;

use App\Models\Anggota;
use App\Models\Buku;
use Illuminate\Http\Request;

class LaporanController extends Controller
{
    public function kartu(Request $request)
    {
        $anggotas = Anggota::orderBy('nama')->get();
        $anggota  = null;

        if ($request->filled('id_anggota')) {
            $anggota = Anggota::findOrFail($request->id_anggota);
        }

        return view('laporan.kartu', compact('anggotas', 'anggota'));
    }

    public function rekap()
    {
        $bukus = Buku::with('anggota')->orderBy('judul')->get();

        $summary = [
            'total_judul'    => $bukus->count(),
            'total_stok'     => $bukus->sum('stok'),
            'total_dipinjam' => $bukus->where('status_pinjam', 'Dipinjam')->count(),
            'total_tersedia' => $bukus->where('status_pinjam', 'Tersedia')->count(),
        ];

        return view('laporan.rekap', compact('bukus', 'summary'));
    }
}
