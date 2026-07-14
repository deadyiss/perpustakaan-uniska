<?php

namespace App\Http\Controllers;

use App\Models\Anggota;
use App\Models\Buku;
use Illuminate\Http\Request;

class BukuController extends Controller
{
    public function index(Request $request)
    {
        $query = Buku::with('anggota');

        if ($request->filled('search')) {
            $query->where('judul', 'like', '%' . $request->search . '%');
        }

        if ($request->filled('status')) {
            $query->where('status_pinjam', $request->status);
        }

        $bukus = $query->orderBy('id_buku')->paginate(15)->withQueryString();

        return view('buku.index', compact('bukus'));
    }

    public function create()
    {
        return view('buku.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'judul'        => ['required', 'string', 'max:150'],
            'pengarang'    => ['nullable', 'string', 'max:100'],
            'penerbit'     => ['nullable', 'string', 'max:100'],
            'tahun_terbit' => ['nullable', 'integer', 'min:1900', 'max:' . date('Y')],
            'stok'         => ['required', 'integer', 'min:1'],
        ]);

        Buku::create([
            'judul'         => $request->judul,
            'pengarang'     => $request->pengarang,
            'penerbit'      => $request->penerbit,
            'tahun_terbit'  => $request->tahun_terbit,
            'stok'          => $request->stok,
            'status_pinjam' => 'Tersedia',
        ]);

        return redirect()->route('buku.index')
            ->with('success', 'Buku berhasil ditambahkan.');
    }

    public function edit(Buku $buku)
    {
        return view('buku.edit', compact('buku'));
    }

    public function update(Request $request, Buku $buku)
    {
        $request->validate([
            'judul'        => ['required', 'string', 'max:150'],
            'pengarang'    => ['nullable', 'string', 'max:100'],
            'penerbit'     => ['nullable', 'string', 'max:100'],
            'tahun_terbit' => ['nullable', 'integer', 'min:1900', 'max:' . date('Y')],
            'stok'         => ['required', 'integer', 'min:1'],
        ]);

        $buku->update($request->only('judul', 'pengarang', 'penerbit', 'tahun_terbit', 'stok'));

        return redirect()->route('buku.index')
            ->with('success', 'Data buku berhasil diperbarui.');
    }

    public function destroy(Buku $buku)
    {
        if ($buku->status_pinjam === 'Dipinjam') {
            return back()->with('error', 'Buku sedang dipinjam dan tidak dapat dihapus.');
        }

        $buku->delete();

        return redirect()->route('buku.index')
            ->with('success', 'Buku berhasil dihapus.');
    }

    public function pinjam(Request $request, Buku $buku)
    {
        if ($buku->status_pinjam === 'Dipinjam') {
            return back()->with('error', 'Buku ini sedang dipinjam.');
        }

        $request->validate([
            'id_anggota' => ['required', 'exists:tb_anggota,id_anggota'],
        ]);

        $buku->update([
            'status_pinjam' => 'Dipinjam',
            'id_anggota'    => $request->id_anggota,
            'tgl_pinjam'    => now()->toDateString(),
            'tgl_kembali'   => null,
            'stok'          => $buku->stok - 1,
        ]);

        return back()->with('success', 'Buku berhasil dipinjamkan.');
    }

    public function kembali(Buku $buku)
    {
        if ($buku->status_pinjam === 'Tersedia') {
            return back()->with('error', 'Buku ini tidak sedang dipinjam.');
        }

        $buku->update([
            'status_pinjam' => 'Tersedia',
            'id_anggota'    => null,
            'tgl_kembali'   => now()->toDateString(),
            'stok'          => $buku->stok + 1,
        ]);

        return back()->with('success', 'Buku berhasil dikembalikan.');
    }
}
