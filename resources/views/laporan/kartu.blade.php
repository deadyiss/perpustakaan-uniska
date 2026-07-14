{{-- FILE: resources/views/laporan/kartu.blade.php --}}
<x-app-layout>
<x-slot name="title">Laporan Kartu Anggota</x-slot>

<div class="grid grid-cols-1 lg:grid-cols-5 gap-5">

    {{-- Panel kiri: pilih anggota --}}
    <div class="lg:col-span-2 space-y-4">
        <div class="bg-white rounded-xl border border-gray-100 shadow-sm">
            <div class="px-5 py-4 border-b border-gray-100">
                <h2 class="font-semibold text-gray-800 text-sm">Pilih Anggota</h2>
                <p class="text-xs text-gray-400 mt-0.5">Cari dan tampilkan kartu keanggotaan</p>
            </div>
            <form method="GET" action="{{ route('laporan.kartu') }}" class="px-5 py-5 space-y-4">
                <div>
                    <label class="block text-xs font-semibold text-gray-700 mb-1.5">Nama Anggota</label>
                    <select name="id_anggota"
                            class="w-full px-3 py-2.5 border border-gray-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                        <option value="">-- Pilih anggota --</option>
                        @foreach($anggotas as $a)
                        <option value="{{ $a->id_anggota }}" {{ request('id_anggota') == $a->id_anggota ? 'selected' : '' }}>
                            {{ $a->nama }}
                        </option>
                        @endforeach
                    </select>
                </div>
                <button type="submit"
                        class="w-full bg-slate-800 hover:bg-blue-600 text-white py-2.5 rounded-xl text-sm font-semibold transition-colors">
                    Tampilkan Kartu
                </button>
            </form>
        </div>

        {{-- Info statistik anggota --}}
        <div class="bg-white rounded-xl border border-gray-100 shadow-sm p-5">
            <p class="text-xs font-semibold text-gray-500 uppercase tracking-wide mb-3">Ringkasan</p>
            <div class="space-y-3">
                <div class="flex items-center justify-between">
                    <span class="text-xs text-gray-500">Total Anggota</span>
                    <span class="text-sm font-bold text-gray-800">{{ $anggotas->count() }}</span>
                </div>
                <div class="flex items-center justify-between">
                    <span class="text-xs text-gray-500">Sedang Meminjam</span>
                    <span class="text-sm font-bold text-amber-600">{{ \App\Models\Anggota::whereHas('buku', fn($q) => $q->where('status_pinjam','Dipinjam'))->count() }}</span>
                </div>
                <div class="flex items-center justify-between">
                    <span class="text-xs text-gray-500">Tidak Meminjam</span>
                    <span class="text-sm font-bold text-green-600">{{ \App\Models\Anggota::whereDoesntHave('buku', fn($q) => $q->where('status_pinjam','Dipinjam'))->count() }}</span>
                </div>
            </div>
        </div>
    </div>

    {{-- Panel kanan: kartu --}}
    <div class="lg:col-span-3">
        @if($anggota)
        @php $pinjamAktif = $anggota->buku()->where('status_pinjam','Dipinjam')->get(); @endphp
        <div class="bg-white rounded-xl border border-gray-100 shadow-sm" id="print-area">
            <div class="flex items-center justify-between px-5 py-4 border-b border-gray-100 print:hidden">
                <h2 class="font-semibold text-gray-800 text-sm">Kartu Anggota</h2>
                <button onclick="window.print()"
                        class="flex items-center gap-2 text-xs bg-slate-800 hover:bg-blue-600 text-white px-4 py-2 rounded-lg transition-colors">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/></svg>
                    Cetak Kartu
                </button>
            </div>

            {{-- Kartu visual --}}
            <div class="p-5">
                <div class="bg-gradient-to-br from-slate-800 to-blue-900 rounded-2xl p-5 text-white shadow-lg">
                    <div class="flex items-start justify-between mb-6">
                        <div>
                            <p class="text-blue-300 text-xs font-medium uppercase tracking-widest">Perpustakaan UNISKA MAB</p>
                            <p class="text-white/60 text-xs mt-0.5">Kartu Tanda Anggota</p>
                        </div>
                        <div class="w-10 h-10 rounded-xl bg-blue-600 flex items-center justify-center shadow">
                            <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/></svg>
                        </div>
                    </div>
                    <div class="flex items-center gap-4 mb-5">
                        <div class="w-14 h-14 rounded-full bg-gradient-to-br from-blue-400 to-blue-600 flex items-center justify-center text-white text-xl font-bold shadow-lg flex-shrink-0">
                            {{ strtoupper(substr($anggota->nama, 0, 2)) }}
                        </div>
                        <div>
                            <p class="text-white font-bold text-lg leading-tight">{{ $anggota->nama }}</p>
                            <p class="text-blue-300 text-xs mt-0.5">No. {{ str_pad($anggota->id_anggota, 6, '0', STR_PAD_LEFT) }}</p>
                        </div>
                    </div>
                    <div class="grid grid-cols-2 gap-3 text-xs border-t border-white/20 pt-4">
                        <div><p class="text-blue-300">Alamat</p><p class="text-white font-medium mt-0.5 truncate">{{ $anggota->alamat ?? '-' }}</p></div>
                        <div><p class="text-blue-300">No HP</p><p class="text-white font-medium mt-0.5">{{ $anggota->no_hp ?? '-' }}</p></div>
                        <div><p class="text-blue-300">Tgl Daftar</p><p class="text-white font-medium mt-0.5">{{ $anggota->tgl_daftar->format('d M Y') }}</p></div>
                        <div><p class="text-blue-300">Status</p>
                            <p class="font-semibold mt-0.5 {{ $pinjamAktif->count() > 0 ? 'text-amber-300' : 'text-green-300' }}">
                                {{ $pinjamAktif->count() > 0 ? 'Meminjam '.$pinjamAktif->count().' buku' : 'Tidak meminjam' }}
                            </p>
                        </div>
                    </div>
                </div>

                {{-- Buku sedang dipinjam --}}
                @if($pinjamAktif->count() > 0)
                <div class="mt-4">
                    <p class="text-xs font-semibold text-gray-600 mb-2">Buku Sedang Dipinjam</p>
                    <div class="space-y-2">
                        @foreach($pinjamAktif as $b)
                        <div class="flex items-center gap-3 bg-amber-50 border border-amber-100 rounded-lg px-3 py-2">
                            <svg class="w-4 h-4 text-amber-500 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                            <div class="flex-1 min-w-0">
                                <p class="text-xs font-medium text-gray-800 truncate">{{ $b->judul }}</p>
                                <p class="text-[11px] text-gray-500">Dipinjam: {{ $b->tgl_pinjam?->format('d M Y') }}</p>
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>
                @endif
            </div>
        </div>
        @else
        <div class="bg-white rounded-xl border border-gray-100 shadow-sm flex flex-col items-center justify-center py-16 text-center">
            <div class="w-16 h-16 rounded-full bg-slate-100 flex items-center justify-center mb-4">
                <svg class="w-8 h-8 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
            </div>
            <p class="text-gray-500 text-sm font-medium">Pilih anggota untuk melihat kartu</p>
            <p class="text-gray-400 text-xs mt-1">Kartu akan ditampilkan di sini setelah dipilih</p>
        </div>
        @endif
    </div>
</div>
</x-app-layout>
