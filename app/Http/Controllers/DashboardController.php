<?php

namespace App\Http\Controllers;

use App\Models\Anggota;
use App\Models\Buku;
use App\Models\User;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'total_buku'      => Buku::count(),
            'total_anggota'   => Anggota::count(),
            'total_dipinjam'  => Buku::where('status_pinjam', 'Dipinjam')->count(),
            'total_tersedia'  => Buku::where('status_pinjam', 'Tersedia')->count(),
        ];

        $peminjaman_aktif = Buku::with('anggota')
            ->where('status_pinjam', 'Dipinjam')
            ->orderByDesc('tgl_pinjam')
            ->limit(5)
            ->get();

        return view('dashboard', compact('stats', 'peminjaman_aktif'));
    }
}
