<?php

namespace App\Http\Controllers;

use App\Models\Anggota;
use Illuminate\Http\Request;

class AnggotaController extends Controller
{
    public function index(Request $request)
    {
        $query = Anggota::query();

        if ($request->filled('search')) {
            $query->where('nama', 'like', '%' . $request->search . '%');
        }

        $anggotas = $query->orderBy('id_anggota')->paginate(15)->withQueryString();

        return view('anggota.index', compact('anggotas'));
    }

    public function create()
    {
        return view('anggota.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama'       => ['required', 'string', 'max:100'],
            'alamat'     => ['nullable', 'string', 'max:255'],
            'no_hp'      => ['nullable', 'string', 'max:20', 'regex:/^[0-9+\-\s]+$/'],
            'tgl_daftar' => ['required', 'date'],
        ]);

        Anggota::create($request->only('nama', 'alamat', 'no_hp', 'tgl_daftar'));

        return redirect()->route('anggota.index')
            ->with('success', 'Anggota berhasil ditambahkan.');
    }

    public function edit(Anggota $anggota)
    {
        return view('anggota.edit', compact('anggota'));
    }

    public function update(Request $request, Anggota $anggota)
    {
        $request->validate([
            'nama'       => ['required', 'string', 'max:100'],
            'alamat'     => ['nullable', 'string', 'max:255'],
            'no_hp'      => ['nullable', 'string', 'max:20', 'regex:/^[0-9+\-\s]+$/'],
            'tgl_daftar' => ['required', 'date'],
        ]);

        $anggota->update($request->only('nama', 'alamat', 'no_hp', 'tgl_daftar'));

        return redirect()->route('anggota.index')
            ->with('success', 'Data anggota berhasil diperbarui.');
    }

    public function destroy(Anggota $anggota)
    {
        if ($anggota->hasBukuDipinjam()) {
            return back()->with('error', 'Anggota ini masih meminjam buku. Kembalikan buku terlebih dahulu.');
        }

        $anggota->delete();

        return redirect()->route('anggota.index')
            ->with('success', 'Anggota berhasil dihapus.');
    }
}
