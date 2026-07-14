<x-app-layout>
    <x-slot name="title">Dashboard</x-slot>

    {{-- Stats --}}
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
        @php
            $cards = [
                ['label' => 'Total Buku', 'value' => $stats['total_buku'], 'color' => 'blue', 'icon' => 'book'],
                ['label' => 'Total Anggota', 'value' => $stats['total_anggota'], 'color' => 'indigo', 'icon' => 'users'],
                ['label' => 'Sedang Dipinjam', 'value' => $stats['total_dipinjam'], 'color' => 'amber', 'icon' => 'clock'],
                ['label' => 'Tersedia', 'value' => $stats['total_tersedia'], 'color' => 'green', 'icon' => 'check'],
            ];
        @endphp

        @foreach ($cards as $card)
        <div class="bg-white rounded-xl border border-gray-100 shadow-sm p-5 flex items-center gap-4">
            <div class="w-11 h-11 rounded-lg flex items-center justify-center flex-shrink-0
                {{ $card['color'] === 'blue' ? 'bg-blue-100' :
                   ($card['color'] === 'indigo' ? 'bg-indigo-100' :
                   ($card['color'] === 'amber' ? 'bg-amber-100' : 'bg-green-100')) }}">
                @if ($card['icon'] === 'book')
                <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/></svg>
                @elseif ($card['icon'] === 'users')
                <svg class="w-5 h-5 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                @elseif ($card['icon'] === 'clock')
                <svg class="w-5 h-5 text-amber-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                @else
                <svg class="w-5 h-5 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                @endif
            </div>
            <div>
                <p class="text-2xl font-bold text-gray-800">{{ $card['value'] }}</p>
                <p class="text-xs text-gray-500 mt-0.5">{{ $card['label'] }}</p>
            </div>
        </div>
        @endforeach
    </div>

    {{-- Peminjaman aktif --}}
    <div class="bg-white rounded-xl border border-gray-100 shadow-sm">
        <div class="flex items-center justify-between px-5 py-4 border-b border-gray-100">
            <h2 class="font-semibold text-gray-800 text-sm">Peminjaman Aktif Terbaru</h2>
            <a href="{{ route('buku.index', ['status' => 'Dipinjam']) }}"
               class="text-xs text-[#2E86C1] hover:underline">Lihat semua</a>
        </div>

        @if ($peminjaman_aktif->isEmpty())
        <div class="px-5 py-10 text-center text-gray-400 text-sm">Tidak ada peminjaman aktif saat ini.</div>
        @else
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead>
                    <tr class="bg-gray-50 text-gray-500 text-xs uppercase tracking-wide">
                        <th class="text-left px-5 py-3 font-medium">Judul Buku</th>
                        <th class="text-left px-5 py-3 font-medium">Peminjam</th>
                        <th class="text-left px-5 py-3 font-medium">Tgl Pinjam</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-50">
                    @foreach ($peminjaman_aktif as $buku)
                    <tr class="hover:bg-gray-50 transition-colors">
                        <td class="px-5 py-3 font-medium text-gray-800">{{ $buku->judul }}</td>
                        <td class="px-5 py-3 text-gray-600">{{ $buku->anggota?->nama ?? '-' }}</td>
                        <td class="px-5 py-3 text-gray-500">{{ $buku->tgl_pinjam?->format('d M Y') ?? '-' }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        @endif
    </div>
</x-app-layout>
