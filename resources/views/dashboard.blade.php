<x-app-layout>
<x-slot name="title">
    Dashboard
</x-slot>

@php
$terlambat = \App\Models\Buku::where('status_pinjam', 'Dipinjam')
    ->where('tgl_pinjam', '<', now()->subDays(7))
    ->count();

// Data chart peminjaman per bulan (6 bulan terakhir)
$chartData = [];
$chartLabels = [];

for ($i = 5; $i >= 0; $i--) {
    $month = now()->subMonths($i);

    $chartLabels[] = $month->translatedFormat('M Y');

    $chartData[] = \App\Models\Buku::whereMonth('tgl_pinjam', $month->month)
        ->whereYear('tgl_pinjam', $month->year)
        ->whereNotNull('tgl_pinjam')
        ->count();
}

// Top 5 buku paling sering dipinjam
$topBuku = \App\Models\Buku::whereNotNull('tgl_pinjam')
    ->orderByDesc('id_buku')
    ->limit(5)
    ->get();

// Aktivitas terbaru
$aktivitas = \App\Models\Buku::with('anggota')
    ->whereNotNull('tgl_pinjam')
    ->orderByDesc('updated_at')
    ->limit(8)
    ->get();
@endphp

{{-- ── Stats row ────────────────────────────────────────────── --}}
<div class="grid grid-cols-2 lg:grid-cols-4 gap-4 mb-5">

    {{-- Total Buku --}}
    <div class="stat-card">
        <div class="flex items-center justify-between">
            <div class="w-10 h-10 rounded-xl bg-blue-100 flex items-center justify-center">
                <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/></svg>
            </div>
            <span class="badge bg-blue-50 text-blue-600">Total</span>
        </div>
        <div>
            <p class="text-3xl font-bold text-gray-800">{{ $stats['total_buku'] }}</p>
            <p class="text-xs text-gray-500 mt-0.5">Judul Buku</p>
        </div>
        <div class="flex items-center gap-2 text-xs text-gray-400 pt-1 border-t border-gray-50">
            <span class="w-2 h-2 rounded-full bg-green-400"></span>
            {{ $stats['total_tersedia'] }} tersedia
            <span class="mx-1">·</span>
            <span class="w-2 h-2 rounded-full bg-amber-400"></span>
            {{ $stats['total_dipinjam'] }} dipinjam
        </div>
    </div>

    {{-- Total Anggota --}}
    <div class="stat-card">
        <div class="flex items-center justify-between">
            <div class="w-10 h-10 rounded-xl bg-indigo-100 flex items-center justify-center">
                <svg class="w-5 h-5 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
            </div>
            <span class="badge bg-indigo-50 text-indigo-600">Anggota</span>
        </div>
        <div>
            <p class="text-3xl font-bold text-gray-800">{{ $stats['total_anggota'] }}</p>
            <p class="text-xs text-gray-500 mt-0.5">Anggota Terdaftar</p>
        </div>
        <div class="flex items-center gap-2 text-xs text-gray-400 pt-1 border-t border-gray-50">
            <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
            {{ \App\Models\Anggota::whereDate('tgl_daftar', now()->toDateString())->count() }} daftar hari ini
        </div>
    </div>

    {{-- Dipinjam --}}
    <div class="stat-card">
        <div class="flex items-center justify-between">
            <div class="w-10 h-10 rounded-xl bg-amber-100 flex items-center justify-center">
                <svg class="w-5 h-5 text-amber-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            </div>
            <span class="badge bg-amber-50 text-amber-600">Aktif</span>
        </div>
        <div>
            <p class="text-3xl font-bold text-gray-800">{{ $stats['total_dipinjam'] }}</p>
            <p class="text-xs text-gray-500 mt-0.5">Sedang Dipinjam</p>
        </div>
        <div class="flex items-center gap-2 text-xs pt-1 border-t border-gray-50">
            @if($terlambat > 0)
            <span class="w-2 h-2 rounded-full bg-red-500"></span>
            <span class="text-red-500 font-medium">{{ $terlambat }} terlambat (&gt;7 hari)</span>
            @else
            <span class="w-2 h-2 rounded-full bg-green-400"></span>
            <span class="text-gray-400">Semua dalam batas waktu</span>
            @endif
        </div>
    </div>

    {{-- Tersedia --}}
    <div class="stat-card">
        <div class="flex items-center justify-between">
            <div class="w-10 h-10 rounded-xl bg-green-100 flex items-center justify-center">
                <svg class="w-5 h-5 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            </div>
            <span class="badge bg-green-50 text-green-600">Siap</span>
        </div>
        <div>
            <p class="text-3xl font-bold text-gray-800">{{ $stats['total_tersedia'] }}</p>
            <p class="text-xs text-gray-500 mt-0.5">Buku Tersedia</p>
        </div>
        <div class="flex items-center gap-2 text-xs text-gray-400 pt-1 border-t border-gray-50">
            @php $pct = $stats['total_buku'] > 0 ? round($stats['total_tersedia']/$stats['total_buku']*100) : 0; @endphp
            <div class="flex-1 bg-gray-100 rounded-full h-1.5">
                <div class="bg-green-400 h-1.5 rounded-full" style="width: {{ $pct }}%"></div>
            </div>
            <span>{{ $pct }}%</span>
        </div>
    </div>
</div>

{{-- ── Charts row ───────────────────────────────────────────── --}}
<div class="grid grid-cols-1 lg:grid-cols-3 gap-4 mb-5">

    {{-- Line chart peminjaman --}}
    <div class="lg:col-span-2 bg-white rounded-xl border border-gray-100 shadow-sm p-5">
        <div class="flex items-center justify-between mb-4">
            <div>
                <h3 class="font-semibold text-gray-800 text-sm">Tren Peminjaman</h3>
                <p class="text-xs text-gray-400 mt-0.5">6 bulan terakhir</p>
            </div>
            <span class="badge bg-blue-50 text-blue-600">{{ array_sum($chartData) }} total</span>
        </div>
        <div id="chart-peminjaman"></div>
    </div>

    {{-- Donut chart status buku --}}
    <div class="bg-white rounded-xl border border-gray-100 shadow-sm p-5">
        <div class="mb-4">
            <h3 class="font-semibold text-gray-800 text-sm">Status Koleksi</h3>
            <p class="text-xs text-gray-400 mt-0.5">Distribusi ketersediaan</p>
        </div>
        <div id="chart-status"></div>
        <div class="mt-4 space-y-2">
            <div class="flex items-center justify-between text-xs">
                <div class="flex items-center gap-2"><span class="w-2.5 h-2.5 rounded-full bg-green-400"></span><span class="text-gray-600">Tersedia</span></div>
                <span class="font-semibold text-gray-800">{{ $stats['total_tersedia'] }}</span>
            </div>
            <div class="flex items-center justify-between text-xs">
                <div class="flex items-center gap-2"><span class="w-2.5 h-2.5 rounded-full bg-amber-400"></span><span class="text-gray-600">Dipinjam</span></div>
                <span class="font-semibold text-gray-800">{{ $stats['total_dipinjam'] }}</span>
            </div>
        </div>
    </div>
</div>

{{-- ── Bottom row: Aktivitas + Peminjaman aktif ────────────── --}}
<div class="grid grid-cols-1 lg:grid-cols-2 gap-4">

    {{-- Aktivitas terbaru --}}
    <div class="bg-white rounded-xl border border-gray-100 shadow-sm">
        <div class="flex items-center justify-between px-5 py-3 border-b border-gray-100">
            <h3 class="font-semibold text-gray-800 text-sm">Aktivitas Terbaru</h3>
            <a href="{{ route('buku.index') }}" class="text-xs text-blue-600 hover:underline">Lihat semua</a>
        </div>
        <div class="divide-y divide-gray-50">
            @forelse($aktivitas as $item)
            <div class="flex items-start gap-3 px-5 py-3">
                <div class="w-7 h-7 rounded-full flex items-center justify-center flex-shrink-0 mt-0.5
                    {{ $item->status_pinjam === 'Dipinjam' ? 'bg-amber-100' : 'bg-green-100' }}">
                    @if($item->status_pinjam === 'Dipinjam')
                    <svg class="w-3.5 h-3.5 text-amber-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    @else
                    <svg class="w-3.5 h-3.5 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    @endif
                </div>
                <div class="flex-1 min-w-0">
                    <p class="text-xs font-medium text-gray-800 truncate">{{ $item->judul }}</p>
                    <p class="text-xs text-gray-400 mt-0.5">
                        {{ $item->status_pinjam === 'Dipinjam' ? 'Dipinjam oleh ' . ($item->anggota?->nama ?? '-') : 'Dikembalikan' }}
                        &mdash; {{ $item->updated_at->diffForHumans() }}
                    </p>
                </div>
                <span class="badge flex-shrink-0 {{ $item->status_pinjam === 'Dipinjam' ? 'bg-amber-100 text-amber-700' : 'bg-green-100 text-green-700' }}">
                    {{ $item->status_pinjam }}
                </span>
            </div>
            @empty
            <div class="px-5 py-8 text-center text-gray-400 text-sm">Belum ada aktivitas.</div>
            @endforelse
        </div>
    </div>

    {{-- Peminjaman aktif --}}
    <div class="bg-white rounded-xl border border-gray-100 shadow-sm">
        <div class="flex items-center justify-between px-5 py-3 border-b border-gray-100">
            <h3 class="font-semibold text-gray-800 text-sm">Peminjaman Aktif</h3>
            <a href="{{ route('buku.index', ['status' => 'Dipinjam']) }}" class="text-xs text-blue-600 hover:underline">Filter</a>
        </div>
        @if($peminjaman_aktif->isEmpty())
        <div class="px-5 py-8 text-center text-gray-400 text-sm">Tidak ada peminjaman aktif.</div>
        @else
        <div class="overflow-x-auto">
            <table class="w-full text-xs">
                <thead>
                    <tr class="bg-gray-50 text-gray-400 uppercase tracking-wide">
                        <th class="text-left px-5 py-2.5 font-medium">Judul</th>
                        <th class="text-left px-5 py-2.5 font-medium">Peminjam</th>
                        <th class="text-left px-5 py-2.5 font-medium">Tgl Pinjam</th>
                        <th class="text-left px-5 py-2.5 font-medium">Durasi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-50">
                    @foreach($peminjaman_aktif as $buku)
                    @php $hari = $buku->tgl_pinjam ? now()->diffInDays($buku->tgl_pinjam) : 0; @endphp
                    <tr class="hover:bg-gray-50">
                        <td class="px-5 py-2.5 font-medium text-gray-800 max-w-32 truncate">{{ $buku->judul }}</td>
                        <td class="px-5 py-2.5 text-gray-600">{{ $buku->anggota?->nama ?? '-' }}</td>
                        <td class="px-5 py-2.5 text-gray-500">{{ $buku->tgl_pinjam?->format('d M Y') }}</td>
                        <td class="px-5 py-2.5">
                            <span class="badge {{ $hari > 7 ? 'bg-red-100 text-red-700' : 'bg-blue-50 text-blue-600' }}">
                                {{ $hari }}h
                            </span>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        @endif
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    // Chart peminjaman per bulan
    new ApexCharts(document.getElementById('chart-peminjaman'), {
        chart: { type: 'area', height: 180, toolbar: { show: false }, sparkline: { enabled: false } },
        series: [{ name: 'Peminjaman', data: @json($chartData) }],
        xaxis: { categories: @json($chartLabels), labels: { style: { fontSize: '11px', colors: '#94a3b8' } } },
        yaxis: { labels: { style: { fontSize: '11px', colors: '#94a3b8' } }, min: 0 },
        colors: ['#3b82f6'],
        fill: { type: 'gradient', gradient: { shadeIntensity: 1, opacityFrom: 0.3, opacityTo: 0.0 } },
        stroke: { curve: 'smooth', width: 2 },
        grid: { borderColor: '#f1f5f9', strokeDashArray: 4 },
        dataLabels: { enabled: false },
        tooltip: { theme: 'light' },
    }).render();

    // Chart donut status
    new ApexCharts(document.getElementById('chart-status'), {
        chart: { type: 'donut', height: 160, toolbar: { show: false } },
        series: [{{ $stats['total_tersedia'] }}, {{ $stats['total_dipinjam'] }}],
        labels: ['Tersedia', 'Dipinjam'],
        colors: ['#4ade80', '#fbbf24'],
        legend: { show: false },
        dataLabels: { enabled: false },
        plotOptions: { pie: { donut: { size: '65%', labels: { show: true, total: { show: true, label: 'Total', color: '#94a3b8', fontSize: '11px', formatter: () => '{{ $stats['total_buku'] }}' } } } } },
        tooltip: { theme: 'light' },
    }).render();
});
</script>

</x-app-layout>
