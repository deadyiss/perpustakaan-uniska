<x-app-layout>
<x-slot name="title">Koleksi Buku</x-slot>

@php
$totalBuku     = \App\Models\Buku::count();
$totalTersedia = \App\Models\Buku::where('status_pinjam','Tersedia')->count();
$totalDipinjam = \App\Models\Buku::where('status_pinjam','Dipinjam')->count();
$totalTerlambat= \App\Models\Buku::where('status_pinjam','Dipinjam')->where('tgl_pinjam','<',now()->subDays(7))->count();
@endphp

{{-- Stats mini --}}
<div class="grid grid-cols-4 gap-4 mb-5">
    <div class="bg-white rounded-xl border border-gray-100 shadow-sm p-4 flex items-center gap-3">
        <div class="w-9 h-9 rounded-lg bg-blue-50 flex items-center justify-center">
            <svg class="w-4 h-4 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/></svg>
        </div>
        <div><p class="text-xl font-bold text-gray-800">{{ $totalBuku }}</p><p class="text-xs text-gray-400">Total Judul</p></div>
    </div>
    <div class="bg-white rounded-xl border border-gray-100 shadow-sm p-4 flex items-center gap-3">
        <div class="w-9 h-9 rounded-lg bg-green-50 flex items-center justify-center">
            <svg class="w-4 h-4 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
        </div>
        <div><p class="text-xl font-bold text-gray-800">{{ $totalTersedia }}</p><p class="text-xs text-gray-400">Tersedia</p></div>
    </div>
    <div class="bg-white rounded-xl border border-gray-100 shadow-sm p-4 flex items-center gap-3">
        <div class="w-9 h-9 rounded-lg bg-amber-50 flex items-center justify-center">
            <svg class="w-4 h-4 text-amber-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
        </div>
        <div><p class="text-xl font-bold text-gray-800">{{ $totalDipinjam }}</p><p class="text-xs text-gray-400">Dipinjam</p></div>
    </div>
    <div class="bg-white rounded-xl border border-gray-100 shadow-sm p-4 flex items-center gap-3">
        <div class="w-9 h-9 rounded-lg bg-red-50 flex items-center justify-center">
            <svg class="w-4 h-4 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
        </div>
        <div><p class="text-xl font-bold text-red-600">{{ $totalTerlambat }}</p><p class="text-xs text-gray-400">Terlambat</p></div>
    </div>
</div>

<div class="bg-white rounded-xl border border-gray-100 shadow-sm">
    <div class="flex items-center justify-between px-5 py-4 border-b border-gray-100">
        <div>
            <h2 class="font-semibold text-gray-800 text-sm">Katalog Koleksi Buku</h2>
            <p class="text-xs text-gray-400 mt-0.5">Kelola peminjaman dan pengembalian buku</p>
        </div>
        <a href="{{ route('buku.create') }}"
           class="flex items-center gap-2 bg-slate-800 hover:bg-blue-600 text-white text-xs font-medium px-4 py-2 rounded-lg transition-colors shadow-sm">
            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
            Tambah Buku
        </a>
    </div>

    {{-- Filter --}}
    <div class="px-5 py-3 border-b border-gray-100 bg-slate-50">
        <form method="GET" action="{{ route('buku.index') }}" class="flex flex-wrap gap-2">
            <div class="relative flex-1 min-w-48 max-w-xs">
                <svg class="absolute left-3 top-1/2 -translate-y-1/2 w-3.5 h-3.5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                <input type="text" name="search" value="{{ request('search') }}"
                       placeholder="Cari judul buku..."
                       class="w-full pl-9 pr-4 py-2 border border-gray-200 rounded-lg text-xs focus:outline-none focus:ring-2 focus:ring-blue-500 bg-white">
            </div>
            <select name="status" class="px-3 py-2 border border-gray-200 rounded-lg text-xs focus:outline-none focus:ring-2 focus:ring-blue-500 bg-white text-gray-600">
                <option value="">Semua Status</option>
                <option value="Tersedia" {{ request('status')==='Tersedia' ? 'selected' : '' }}>✓ Tersedia</option>
                <option value="Dipinjam" {{ request('status')==='Dipinjam' ? 'selected' : '' }}>⏳ Dipinjam</option>
            </select>
            <button type="submit" class="px-4 py-2 bg-slate-700 hover:bg-slate-800 text-white rounded-lg text-xs font-medium transition-colors">Filter</button>
            @if(request('search') || request('status'))
            <a href="{{ route('buku.index') }}" class="px-4 py-2 border border-gray-200 rounded-lg text-xs text-gray-500 hover:bg-gray-50 bg-white transition-colors">Reset</a>
            @endif
        </form>
    </div>

    <div class="overflow-x-auto">
        <table class="w-full text-sm">
            <thead>
                <tr class="bg-slate-50 text-slate-500 text-xs uppercase tracking-wide border-b border-slate-100">
                    <th class="text-left px-5 py-3 font-semibold w-10">No</th>
                    <th class="text-left px-5 py-3 font-semibold">Buku</th>
                    <th class="text-left px-5 py-3 font-semibold">Penerbit</th>
                    <th class="text-left px-5 py-3 font-semibold">Stok</th>
                    <th class="text-left px-5 py-3 font-semibold">Status</th>
                    <th class="text-left px-5 py-3 font-semibold">Info Pinjam</th>
                    <th class="text-center px-5 py-3 font-semibold">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-50">
                @forelse($bukus as $buku)
                @php
                    $hari = $buku->tgl_pinjam ? now()->diffInDays($buku->tgl_pinjam) : 0;
                    $terlambat = $buku->status_pinjam === 'Dipinjam' && $hari > 7;
                @endphp
                <tr class="hover:bg-slate-50 transition-colors {{ $terlambat ? 'bg-red-50/30' : '' }}">
                    <td class="px-5 py-3.5 text-gray-400 text-xs">{{ $bukus->firstItem() + $loop->index }}</td>
                    <td class="px-5 py-3.5">
                        <p class="font-semibold text-gray-800 text-xs leading-tight">{{ $buku->judul }}</p>
                        <p class="text-gray-400 text-[11px] mt-0.5">{{ $buku->pengarang ?? '-' }} · {{ $buku->tahun_terbit ?? '-' }}</p>
                    </td>
                    <td class="px-5 py-3.5 text-xs text-gray-500">{{ $buku->penerbit ?? '-' }}</td>
                    <td class="px-5 py-3.5">
                        <div class="flex items-center gap-1.5">
                            <span class="text-xs font-semibold text-gray-700">{{ $buku->stok }}</span>
                            <div class="flex gap-0.5">
                                @for($i=0; $i < min($buku->stok + ($buku->status_pinjam==='Dipinjam'?1:0), 5); $i++)
                                <span class="w-2 h-2 rounded-sm {{ $i < $buku->stok ? 'bg-green-400' : 'bg-gray-200' }}"></span>
                                @endfor
                            </div>
                        </div>
                    </td>
                    <td class="px-5 py-3.5">
                        <div class="flex flex-col gap-1">
                            <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full text-xs font-medium w-fit
                                {{ $buku->status_pinjam === 'Tersedia' ? 'bg-green-100 text-green-700' : 'bg-amber-100 text-amber-700' }}">
                                <span class="w-1.5 h-1.5 rounded-full {{ $buku->status_pinjam === 'Tersedia' ? 'bg-green-500' : 'bg-amber-500' }}"></span>
                                {{ $buku->status_pinjam }}
                            </span>
                            @if($terlambat)
                            <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full text-[11px] font-semibold bg-red-100 text-red-700 w-fit">
                                ⚠ Terlambat {{ $hari }}h
                            </span>
                            @endif
                        </div>
                    </td>
                    <td class="px-5 py-3.5">
                        @if($buku->anggota)
                        <p class="text-xs font-medium text-gray-700">{{ $buku->anggota->nama }}</p>
                        <p class="text-[11px] text-gray-400">
                            Sejak {{ $buku->tgl_pinjam?->format('d M Y') }}
                            @if($hari > 0) · <span class="{{ $terlambat ? 'text-red-500 font-semibold' : 'text-gray-400' }}">{{ $hari }} hari</span>@endif
                        </p>
                        @else
                        <p class="text-xs text-gray-300 italic">—</p>
                        @endif
                    </td>
                    <td class="px-5 py-3.5">
                        <div class="flex items-center justify-center gap-1.5 flex-wrap">
                            <a href="{{ route('buku.edit', $buku) }}"
                               class="text-xs bg-amber-50 text-amber-700 hover:bg-amber-100 px-2.5 py-1.5 rounded-lg font-medium border border-amber-100 transition-colors">✎</a>

                            @if($buku->isTersedia())
                            @php $anggotas = \App\Models\Anggota::orderBy('nama')->get(); @endphp
                            <div x-data="{ open: false }">
                                <button @click="open = true" class="text-xs bg-blue-50 text-blue-700 hover:bg-blue-100 px-2.5 py-1.5 rounded-lg font-medium border border-blue-100 transition-colors">Pinjam</button>
                                <div x-show="open" x-cloak class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/50">
                                    <div class="bg-white rounded-2xl shadow-2xl p-6 max-w-sm w-full border border-gray-100">
                                        <p class="font-bold text-gray-800 mb-1">Pinjamkan Buku</p>
                                        <p class="text-xs text-gray-500 mb-4 bg-blue-50 px-3 py-2 rounded-lg">{{ $buku->judul }}</p>
                                        <form method="POST" action="{{ route('buku.pinjam', $buku) }}">
                                            @csrf
                                            <div class="mb-4">
                                                <label class="block text-xs font-semibold text-gray-700 mb-1.5">Pilih Anggota <span class="text-red-500">*</span></label>
                                                <select name="id_anggota" required class="w-full px-3 py-2.5 border border-gray-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                                                    <option value="">-- Pilih anggota --</option>
                                                    @foreach($anggotas as $a)
                                                    <option value="{{ $a->id_anggota }}">{{ $a->nama }}</option>
                                                    @endforeach
                                                </select>
                                            </div>
                                            <p class="text-[11px] text-gray-400 mb-4">Tanggal pinjam: <strong>{{ now()->format('d M Y') }}</strong></p>
                                            <div class="flex gap-3">
                                                <button type="button" @click="open = false" class="flex-1 py-2.5 border border-gray-200 rounded-xl text-sm text-gray-600 hover:bg-gray-50 font-medium">Batal</button>
                                                <button type="submit" class="flex-1 py-2.5 bg-blue-600 hover:bg-blue-700 text-white rounded-xl text-sm font-semibold transition-colors">Pinjamkan</button>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>
                            @else
                            <div x-data="{ open: false }">
                                <button @click="open = true" class="text-xs bg-green-50 text-green-700 hover:bg-green-100 px-2.5 py-1.5 rounded-lg font-medium border border-green-100 transition-colors">Kembali</button>
                                <div x-show="open" x-cloak class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/50">
                                    <div class="bg-white rounded-2xl shadow-2xl p-6 max-w-sm w-full border border-gray-100">
                                        <div class="flex items-center gap-3 mb-4">
                                            <div class="w-11 h-11 rounded-full bg-green-100 flex items-center justify-center flex-shrink-0">
                                                <svg class="w-5 h-5 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                            </div>
                                            <div>
                                                <p class="font-bold text-gray-800">Kembalikan Buku</p>
                                                <p class="text-gray-500 text-xs">Tgl kembali: {{ now()->format('d M Y') }}</p>
                                            </div>
                                        </div>
                                        <div class="bg-slate-50 rounded-xl px-4 py-3 mb-4 space-y-1.5">
                                            <div class="flex justify-between text-xs"><span class="text-gray-500">Judul</span><span class="font-medium text-gray-800 text-right max-w-40 truncate">{{ $buku->judul }}</span></div>
                                            <div class="flex justify-between text-xs"><span class="text-gray-500">Peminjam</span><span class="font-medium text-gray-800">{{ $buku->anggota?->nama }}</span></div>
                                            <div class="flex justify-between text-xs"><span class="text-gray-500">Durasi</span><span class="font-medium {{ $terlambat ? 'text-red-600' : 'text-gray-800' }}">{{ $hari }} hari {{ $terlambat ? '(TERLAMBAT)' : '' }}</span></div>
                                        </div>
                                        <div class="flex gap-3">
                                            <button @click="open = false" class="flex-1 py-2.5 border border-gray-200 rounded-xl text-sm text-gray-600 hover:bg-gray-50 font-medium">Batal</button>
                                            <form method="POST" action="{{ route('buku.kembali', $buku) }}" class="flex-1">
                                                @csrf
                                                <button type="submit" class="w-full py-2.5 bg-green-600 hover:bg-green-700 text-white rounded-xl text-sm font-semibold transition-colors">Kembalikan</button>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            @endif

                            <div x-data="{ open: false }">
                                <button @click="open = true" class="text-xs bg-red-50 text-red-700 hover:bg-red-100 px-2.5 py-1.5 rounded-lg font-medium border border-red-100 transition-colors">✕</button>
                                <div x-show="open" x-cloak class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/50">
                                    <div class="bg-white rounded-2xl shadow-2xl p-6 max-w-sm w-full border border-gray-100">
                                        <div class="flex items-center gap-3 mb-4">
                                            <div class="w-11 h-11 rounded-full bg-red-100 flex items-center justify-center flex-shrink-0">
                                                <svg class="w-5 h-5 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                            </div>
                                            <div>
                                                <p class="font-bold text-gray-800">Hapus Buku</p>
                                                <p class="text-gray-500 text-xs">Gagal jika sedang dipinjam.</p>
                                            </div>
                                        </div>
                                        <p class="text-sm text-gray-600 mb-5">Hapus <strong>{{ $buku->judul }}</strong>?</p>
                                        <div class="flex gap-3">
                                            <button @click="open = false" class="flex-1 py-2.5 border border-gray-200 rounded-xl text-sm text-gray-600 hover:bg-gray-50 font-medium">Batal</button>
                                            <form method="POST" action="{{ route('buku.destroy', $buku) }}" class="flex-1">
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
                <tr><td colspan="7" class="px-5 py-12 text-center text-gray-400 text-sm">Belum ada data buku.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if($bukus->hasPages())
    <div class="px-5 py-4 border-t border-gray-100 flex items-center justify-between">
        <p class="text-xs text-gray-400">Menampilkan {{ $bukus->firstItem() }}–{{ $bukus->lastItem() }} dari {{ $bukus->total() }} buku</p>
        {{ $bukus->links() }}
    </div>
    @endif
</div>
</x-app-layout>
