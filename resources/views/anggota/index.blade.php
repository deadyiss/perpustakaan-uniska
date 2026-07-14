<x-app-layout>
<x-slot name="title">Data Anggota</x-slot>

@php
$totalAnggota  = \App\Models\Anggota::count();
$anggotaAktif  = \App\Models\Anggota::whereHas('buku', fn($q) => $q->where('status_pinjam','Dipinjam'))->count();
$daftarHariIni = \App\Models\Anggota::whereDate('tgl_daftar', today())->count();
@endphp

{{-- Stats mini --}}
<div class="grid grid-cols-3 gap-4 mb-5">
    <div class="bg-white rounded-xl border border-gray-100 shadow-sm p-4 flex items-center gap-3">
        <div class="w-9 h-9 rounded-lg bg-indigo-50 flex items-center justify-center">
            <svg class="w-4 h-4 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
        </div>
        <div>
            <p class="text-xl font-bold text-gray-800">{{ $totalAnggota }}</p>
            <p class="text-xs text-gray-400">Total Anggota</p>
        </div>
    </div>
    <div class="bg-white rounded-xl border border-gray-100 shadow-sm p-4 flex items-center gap-3">
        <div class="w-9 h-9 rounded-lg bg-amber-50 flex items-center justify-center">
            <svg class="w-4 h-4 text-amber-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/></svg>
        </div>
        <div>
            <p class="text-xl font-bold text-gray-800">{{ $anggotaAktif }}</p>
            <p class="text-xs text-gray-400">Sedang Meminjam</p>
        </div>
    </div>
    <div class="bg-white rounded-xl border border-gray-100 shadow-sm p-4 flex items-center gap-3">
        <div class="w-9 h-9 rounded-lg bg-green-50 flex items-center justify-center">
            <svg class="w-4 h-4 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z"/></svg>
        </div>
        <div>
            <p class="text-xl font-bold text-gray-800">{{ $daftarHariIni }}</p>
            <p class="text-xs text-gray-400">Daftar Hari Ini</p>
        </div>
    </div>
</div>

<div class="bg-white rounded-xl border border-gray-100 shadow-sm">
    <div class="flex items-center justify-between px-5 py-4 border-b border-gray-100">
        <div>
            <h2 class="font-semibold text-gray-800 text-sm">Daftar Anggota Perpustakaan</h2>
            <p class="text-xs text-gray-400 mt-0.5">Data keanggotaan aktif terdaftar</p>
        </div>
        <a href="{{ route('anggota.create') }}"
           class="flex items-center gap-2 bg-slate-800 hover:bg-blue-600 text-white text-xs font-medium px-4 py-2 rounded-lg transition-colors shadow-sm">
            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
            Tambah Anggota
        </a>
    </div>

    {{-- Search --}}
    <div class="px-5 py-3 border-b border-gray-100 bg-slate-50">
        <form method="GET" action="{{ route('anggota.index') }}" class="flex gap-2">
            <div class="relative flex-1 max-w-sm">
                <svg class="absolute left-3 top-1/2 -translate-y-1/2 w-3.5 h-3.5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                <input type="text" name="search" value="{{ request('search') }}"
                       placeholder="Cari nama anggota..."
                       class="w-full pl-9 pr-4 py-2 border border-gray-200 rounded-lg text-xs focus:outline-none focus:ring-2 focus:ring-blue-500 bg-white">
            </div>
            <button type="submit" class="px-4 py-2 bg-slate-700 hover:bg-slate-800 text-white rounded-lg text-xs font-medium transition-colors">Cari</button>
            @if(request('search'))
            <a href="{{ route('anggota.index') }}" class="px-4 py-2 border border-gray-200 rounded-lg text-xs text-gray-500 hover:bg-gray-50 bg-white transition-colors">Reset</a>
            @endif
        </form>
    </div>

    <div class="overflow-x-auto">
        <table class="w-full text-sm">
            <thead>
                <tr class="bg-slate-50 text-slate-500 text-xs uppercase tracking-wide border-b border-slate-100">
                    <th class="text-left px-5 py-3 font-semibold w-10">No</th>
                    <th class="text-left px-5 py-3 font-semibold">Anggota</th>
                    <th class="text-left px-5 py-3 font-semibold">Kontak</th>
                    <th class="text-left px-5 py-3 font-semibold">Tgl Daftar</th>
                    <th class="text-left px-5 py-3 font-semibold">Status Pinjam</th>
                    <th class="text-center px-5 py-3 font-semibold">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-50">
                @forelse($anggotas as $anggota)
                @php $pinjamAktif = $anggota->buku()->where('status_pinjam','Dipinjam')->count(); @endphp
                <tr class="hover:bg-slate-50 transition-colors">
                    <td class="px-5 py-3.5 text-gray-400 text-xs">{{ $anggotas->firstItem() + $loop->index }}</td>
                    <td class="px-5 py-3.5">
                        <div class="flex items-center gap-3">
                            <div class="w-8 h-8 rounded-full bg-gradient-to-br from-indigo-400 to-indigo-600 flex items-center justify-center text-white text-xs font-bold flex-shrink-0">
                                {{ strtoupper(substr($anggota->nama, 0, 2)) }}
                            </div>
                            <div>
                                <p class="font-semibold text-gray-800 text-xs">{{ $anggota->nama }}</p>
                                <p class="text-gray-400 text-[11px]">ID #{{ str_pad($anggota->id_anggota, 4, '0', STR_PAD_LEFT) }}</p>
                            </div>
                        </div>
                    </td>
                    <td class="px-5 py-3.5">
                        <p class="text-xs text-gray-700">{{ $anggota->no_hp ?? '-' }}</p>
                        <p class="text-[11px] text-gray-400 truncate max-w-48">{{ $anggota->alamat ?? '-' }}</p>
                    </td>
                    <td class="px-5 py-3.5">
                        <p class="text-xs text-gray-700">{{ $anggota->tgl_daftar->format('d M Y') }}</p>
                        <p class="text-[11px] text-gray-400">{{ $anggota->tgl_daftar->diffForHumans() }}</p>
                    </td>
                    <td class="px-5 py-3.5">
                        @if($pinjamAktif > 0)
                        <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-xs font-medium bg-amber-100 text-amber-700">
                            <span class="w-1.5 h-1.5 rounded-full bg-amber-500"></span>
                            {{ $pinjamAktif }} buku dipinjam
                        </span>
                        @else
                        <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-xs font-medium bg-green-50 text-green-600">
                            <span class="w-1.5 h-1.5 rounded-full bg-green-400"></span>
                            Tidak meminjam
                        </span>
                        @endif
                    </td>
                    <td class="px-5 py-3.5">
                        <div class="flex items-center justify-center gap-2">
                            <a href="{{ route('anggota.edit', $anggota) }}"
                               class="text-xs bg-amber-50 text-amber-700 hover:bg-amber-100 px-3 py-1.5 rounded-lg font-medium transition-colors border border-amber-100">✎ Ubah</a>
                            <div x-data="{ open: false }">
                                <button @click="open = true"
                                        class="text-xs bg-red-50 text-red-700 hover:bg-red-100 px-3 py-1.5 rounded-lg font-medium transition-colors border border-red-100">✕ Hapus</button>
                                <div x-show="open" x-cloak class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/50">
                                    <div class="bg-white rounded-2xl shadow-2xl p-6 max-w-sm w-full border border-gray-100">
                                        <div class="flex items-center gap-3 mb-4">
                                            <div class="w-11 h-11 rounded-full bg-red-100 flex items-center justify-center flex-shrink-0">
                                                <svg class="w-5 h-5 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                            </div>
                                            <div>
                                                <p class="font-bold text-gray-800">Hapus Anggota</p>
                                                <p class="text-gray-500 text-xs">Gagal jika masih meminjam buku.</p>
                                            </div>
                                        </div>
                                        @if($pinjamAktif > 0)
                                        <div class="bg-amber-50 border border-amber-200 rounded-lg px-3 py-2 mb-4">
                                            <p class="text-xs text-amber-700 font-medium">⚠ Anggota ini masih meminjam {{ $pinjamAktif }} buku. Kembalikan terlebih dahulu.</p>
                                        </div>
                                        @endif
                                        <p class="text-sm text-gray-600 mb-5">Yakin hapus anggota <strong>{{ $anggota->nama }}</strong>?</p>
                                        <div class="flex gap-3">
                                            <button @click="open = false" class="flex-1 py-2.5 border border-gray-200 rounded-xl text-sm text-gray-600 hover:bg-gray-50 font-medium">Batal</button>
                                            <form method="POST" action="{{ route('anggota.destroy', $anggota) }}" class="flex-1">
                                                @csrf @method('DELETE')
                                                <button type="submit" class="w-full py-2.5 bg-red-600 hover:bg-red-700 text-white rounded-xl text-sm font-semibold transition-colors">Ya, Hapus</button>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </td>
                </tr>
                @empty
                <tr><td colspan="6" class="px-5 py-12 text-center text-gray-400 text-sm">Belum ada data anggota.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if($anggotas->hasPages())
    <div class="px-5 py-4 border-t border-gray-100 flex items-center justify-between">
        <p class="text-xs text-gray-400">Menampilkan {{ $anggotas->firstItem() }}–{{ $anggotas->lastItem() }} dari {{ $anggotas->total() }} anggota</p>
        {{ $anggotas->links() }}
    </div>
    @endif
</div>
</x-app-layout>
