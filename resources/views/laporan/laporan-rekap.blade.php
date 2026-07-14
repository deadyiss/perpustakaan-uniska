{{-- FILE: resources/views/laporan/rekap.blade.php --}}
<x-app-layout>
<x-slot name="title">Laporan Rekap Buku</x-slot>

{{-- Summary cards --}}
<div class="grid grid-cols-2 lg:grid-cols-4 gap-4 mb-5">
    <div class="bg-white rounded-xl border border-gray-100 shadow-sm p-4">
        <p class="text-xs text-gray-400 mb-1">Total Judul</p>
        <p class="text-2xl font-bold text-gray-800">{{ $summary['total_judul'] }}</p>
        <div class="mt-2 h-1 bg-gray-100 rounded-full"><div class="h-1 bg-blue-500 rounded-full w-full"></div></div>
    </div>
    <div class="bg-white rounded-xl border border-gray-100 shadow-sm p-4">
        <p class="text-xs text-gray-400 mb-1">Total Stok</p>
        <p class="text-2xl font-bold text-gray-800">{{ $summary['total_stok'] }}</p>
        <div class="mt-2 h-1 bg-gray-100 rounded-full"><div class="h-1 bg-indigo-500 rounded-full" style="width: 100%"></div></div>
    </div>
    <div class="bg-white rounded-xl border border-gray-100 shadow-sm p-4">
        <p class="text-xs text-gray-400 mb-1">Dipinjam</p>
        <p class="text-2xl font-bold text-amber-600">{{ $summary['total_dipinjam'] }}</p>
        @php $pct = $summary['total_judul'] > 0 ? round($summary['total_dipinjam']/$summary['total_judul']*100) : 0; @endphp
        <div class="mt-2 h-1 bg-gray-100 rounded-full"><div class="h-1 bg-amber-500 rounded-full" style="width: {{ $pct }}%"></div></div>
    </div>
    <div class="bg-white rounded-xl border border-gray-100 shadow-sm p-4">
        <p class="text-xs text-gray-400 mb-1">Tersedia</p>
        <p class="text-2xl font-bold text-green-600">{{ $summary['total_tersedia'] }}</p>
        @php $pct2 = $summary['total_judul'] > 0 ? round($summary['total_tersedia']/$summary['total_judul']*100) : 0; @endphp
        <div class="mt-2 h-1 bg-gray-100 rounded-full"><div class="h-1 bg-green-500 rounded-full" style="width: {{ $pct2 }}%"></div></div>
    </div>
</div>

{{-- Chart + Tabel --}}
<div class="grid grid-cols-1 lg:grid-cols-4 gap-5">

    {{-- Donut chart --}}
    <div class="bg-white rounded-xl border border-gray-100 shadow-sm p-5">
        <p class="text-sm font-semibold text-gray-800 mb-1">Distribusi Status</p>
        <p class="text-xs text-gray-400 mb-4">Ketersediaan koleksi</p>
        <div id="rekap-chart"></div>
        <div class="mt-4 space-y-2">
            <div class="flex items-center justify-between text-xs">
                <div class="flex items-center gap-2"><span class="w-3 h-3 rounded-sm bg-green-400"></span><span class="text-gray-600">Tersedia</span></div>
                <span class="font-bold text-gray-800">{{ $summary['total_tersedia'] }}</span>
            </div>
            <div class="flex items-center justify-between text-xs">
                <div class="flex items-center gap-2"><span class="w-3 h-3 rounded-sm bg-amber-400"></span><span class="text-gray-600">Dipinjam</span></div>
                <span class="font-bold text-gray-800">{{ $summary['total_dipinjam'] }}</span>
            </div>
        </div>
    </div>

    {{-- Tabel rekap --}}
    <div class="lg:col-span-3 bg-white rounded-xl border border-gray-100 shadow-sm">
        <div class="flex items-center justify-between px-5 py-4 border-b border-gray-100 print:hidden">
            <h2 class="font-semibold text-gray-800 text-sm">Rekap Seluruh Koleksi</h2>
            <button onclick="window.print()"
                    class="flex items-center gap-2 text-xs bg-slate-800 hover:bg-blue-600 text-white px-4 py-2 rounded-lg transition-colors">
                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/></svg>
                Cetak
            </button>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead>
                    <tr class="bg-slate-50 text-slate-500 text-xs uppercase tracking-wide border-b border-slate-100">
                        <th class="text-left px-5 py-3 font-semibold w-8">No</th>
                        <th class="text-left px-5 py-3 font-semibold">Judul Buku</th>
                        <th class="text-left px-5 py-3 font-semibold">Pengarang</th>
                        <th class="text-left px-5 py-3 font-semibold">Tahun</th>
                        <th class="text-left px-5 py-3 font-semibold">Stok</th>
                        <th class="text-left px-5 py-3 font-semibold">Status</th>
                        <th class="text-left px-5 py-3 font-semibold">Peminjam</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-50">
                    @forelse($bukus as $i => $buku)
                    @php $terlambat = $buku->status_pinjam==='Dipinjam' && $buku->tgl_pinjam && now()->diffInDays($buku->tgl_pinjam) > 7; @endphp
                    <tr class="hover:bg-slate-50 transition-colors {{ $terlambat ? 'bg-red-50/30' : '' }}">
                        <td class="px-5 py-3 text-gray-400 text-xs">{{ $i + 1 }}</td>
                        <td class="px-5 py-3">
                            <p class="font-medium text-gray-800 text-xs">{{ $buku->judul }}</p>
                        </td>
                        <td class="px-5 py-3 text-xs text-gray-500">{{ $buku->pengarang ?? '-' }}</td>
                        <td class="px-5 py-3 text-xs text-gray-500">{{ $buku->tahun_terbit ?? '-' }}</td>
                        <td class="px-5 py-3 text-xs font-semibold text-gray-700">{{ $buku->stok }}</td>
                        <td class="px-5 py-3">
                            <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full text-xs font-medium
                                {{ $buku->status_pinjam === 'Tersedia' ? 'bg-green-100 text-green-700' : 'bg-amber-100 text-amber-700' }}">
                                {{ $buku->status_pinjam }}
                            </span>
                            @if($terlambat)
                            <span class="ml-1 text-[10px] text-red-600 font-semibold">⚠ Terlambat</span>
                            @endif
                        </td>
                        <td class="px-5 py-3 text-xs text-gray-500">{{ $buku->anggota?->nama ?? '—' }}</td>
                    </tr>
                    @empty
                    <tr><td colspan="7" class="px-5 py-12 text-center text-gray-400 text-sm">Belum ada data buku.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    new ApexCharts(document.getElementById('rekap-chart'), {
        chart: { type: 'donut', height: 180, toolbar: { show: false } },
        series: [{{ $summary['total_tersedia'] }}, {{ $summary['total_dipinjam'] }}],
        labels: ['Tersedia', 'Dipinjam'],
        colors: ['#4ade80', '#fbbf24'],
        legend: { show: false },
        dataLabels: { enabled: true, style: { fontSize: '11px' } },
        plotOptions: { pie: { donut: { size: '60%' } } },
        tooltip: { theme: 'light' },
    }).render();
});
</script>
</x-app-layout>
