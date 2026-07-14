<!DOCTYPE html>
<html lang="id" class="h-full">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $title ?? 'Perpustakaan UNISKA' }} — SiPus UNISKA</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <script src="https://cdn.jsdelivr.net/npm/apexcharts"></script>
    <style>
        [x-cloak]{display:none!important;}
        .sidebar-link{display:flex;align-items:center;gap:.75rem;padding:.55rem .75rem;border-radius:.5rem;font-size:.875rem;transition:.15s;color:#cbd5e1}
        .sidebar-link:hover{background:#334155;color:#fff}
        .sidebar-link.active{background:#2563eb;color:#fff;font-weight:600;box-shadow:0 1px 2px rgba(0,0,0,.15)}
        .badge{display:inline-flex;align-items:center;padding:.125rem .5rem;border-radius:9999px;font-size:.75rem;font-weight:600}
        .stat-card{background:#fff;border:1px solid #e5e7eb;border-radius:.75rem;padding:1.25rem;box-shadow:0 1px 3px rgba(0,0,0,.06)}
    </style>
</head>
<body class="h-full bg-slate-50 font-sans antialiased">

<div class="flex h-screen overflow-hidden">

    {{-- ═══════════════════════════════════════════════════════
         SIDEBAR
    ═══════════════════════════════════════════════════════ --}}
    <aside class="w-64 bg-slate-800 flex flex-col flex-shrink-0 shadow-xl">

        {{-- Brand --}}
        <div class="px-5 py-4 border-b border-slate-700">
            <div class="flex items-center gap-3">
                <div class="w-9 h-9 rounded-xl bg-blue-600 flex items-center justify-center flex-shrink-0 shadow-lg">
                    <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/>
                    </svg>
                </div>
                <div>
                    <p class="text-white font-bold text-sm leading-tight">SiPus UNISKA</p>
                    <p class="text-slate-400 text-xs">Sistem Informasi Perpustakaan</p>
                </div>
            </div>
        </div>

        {{-- User card --}}
        <div class="px-4 py-3 border-b border-slate-700 bg-slate-800">
            <div class="flex items-center gap-3 bg-slate-700 rounded-lg px-3 py-2.5">
                <div class="w-8 h-8 rounded-full bg-gradient-to-br from-blue-400 to-blue-600 flex items-center justify-center text-white text-xs font-bold flex-shrink-0 shadow">
                    {{ strtoupper(substr(auth()->user()->nama_lengkap, 0, 2)) }}
                </div>
                <div class="overflow-hidden flex-1 min-w-0">
                    <p class="text-white text-xs font-semibold truncate">{{ auth()->user()->nama_lengkap }}</p>
                    <p class="text-slate-400 text-xs truncate">{{ auth()->user()->username }}</p>
                </div>
                <span class="badge {{ auth()->user()->isAdmin() ? 'bg-blue-500/30 text-blue-300' : 'bg-slate-600 text-slate-300' }} flex-shrink-0">
                    {{ auth()->user()->level }}
                </span>
            </div>
        </div>

        {{-- Navigation --}}
        <nav class="flex-1 px-3 py-3 space-y-0.5 overflow-y-auto">

            {{-- Main --}}
            <p class="text-slate-500 text-[10px] font-semibold uppercase tracking-widest px-3 pt-1 pb-2">Menu Utama</p>

            <a href="{{ route('dashboard') }}"
               class="sidebar-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/></svg>
                <span>Dashboard</span>
                @php $totalDipinjam = \App\Models\Buku::where('status_pinjam','Dipinjam')->count(); @endphp
                @if($totalDipinjam > 0)
                <span class="ml-auto badge bg-amber-500/20 text-amber-300">{{ $totalDipinjam }}</span>
                @endif
            </a>

            @if(auth()->user()->isAdmin())
            <a href="{{ route('users.index') }}"
               class="sidebar-link {{ request()->routeIs('users*') ? 'active' : '' }}">
                <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
                <span>Manajemen User</span>
                <span class="ml-auto badge bg-slate-600 text-slate-300">{{ \App\Models\User::count() }}</span>
            </a>
            @endif

            <a href="{{ route('anggota.index') }}"
               class="sidebar-link {{ request()->routeIs('anggota*') ? 'active' : '' }}">
                <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                <span>Anggota</span>
                <span class="ml-auto badge bg-slate-600 text-slate-300">{{ \App\Models\Anggota::count() }}</span>
            </a>

            <a href="{{ route('buku.index') }}"
               class="sidebar-link {{ request()->routeIs('buku*') ? 'active' : '' }}">
                <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/></svg>
                <span>Koleksi Buku</span>
                <span class="ml-auto badge bg-slate-600 text-slate-300">{{ \App\Models\Buku::count() }}</span>
            </a>

            {{-- Laporan --}}
            <p class="text-slate-500 text-[10px] font-semibold uppercase tracking-widest px-3 pt-4 pb-2">Laporan</p>

            <a href="{{ route('laporan.kartu') }}"
               class="sidebar-link {{ request()->routeIs('laporan.kartu') ? 'active' : '' }}">
                <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V8a2 2 0 00-2-2h-5m-4 0V5a2 2 0 114 0v1m-4 0a2 2 0 104 0m-5 8a2 2 0 100-4 2 2 0 000 4zm0 0c1.306 0 2.417.835 2.83 2M9 14a3.001 3.001 0 00-2.83 2"/></svg>
                <span>Kartu Anggota</span>
            </a>

            <a href="{{ route('laporan.rekap') }}"
               class="sidebar-link {{ request()->routeIs('laporan.rekap') ? 'active' : '' }}">
                <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                <span>Rekap Buku</span>
            </a>

            {{-- System --}}
            <p class="text-slate-500 text-[10px] font-semibold uppercase tracking-widest px-3 pt-4 pb-2">Sistem</p>

            <div x-data="{ open: false }">
                <button @click="open = true"
                        class="sidebar-link w-full text-left text-red-400 hover:bg-red-500/10 hover:text-red-300">
                    <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/></svg>
                    <span>Logout</span>
                </button>
                <div x-show="open" x-cloak class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/50">
                    <div class="bg-white rounded-2xl shadow-2xl p-6 max-w-sm w-full">
                        <div class="flex items-center gap-3 mb-4">
                            <div class="w-10 h-10 rounded-full bg-red-100 flex items-center justify-center">
                                <svg class="w-5 h-5 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/></svg>
                            </div>
                            <div>
                                <p class="font-semibold text-gray-800">Konfirmasi Logout</p>
                                <p class="text-gray-500 text-xs">Sesi aktif akan diakhiri.</p>
                            </div>
                        </div>
                        <p class="text-sm text-gray-600 mb-5">Yakin ingin keluar dari sistem?</p>
                        <div class="flex gap-3">
                            <button @click="open = false" class="flex-1 py-2 border border-gray-200 rounded-lg text-sm text-gray-600 hover:bg-gray-50 transition-colors">Batal</button>
                            <form method="POST" action="{{ route('logout') }}" class="flex-1">
                                @csrf
                                <button type="submit" class="w-full py-2 bg-red-600 hover:bg-red-700 text-white rounded-lg text-sm font-medium transition-colors">Ya, Logout</button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </nav>

        {{-- Footer sidebar --}}
        <div class="px-4 py-3 border-t border-slate-700">
            <p class="text-slate-500 text-xs text-center">SiPus UNISKA MAB &copy; {{ date('Y') }}</p>
            <p class="text-slate-600 text-[10px] text-center mt-0.5">v1.0.0 — Laravel {{ app()->version() }}</p>
        </div>
    </aside>

    {{-- ═══════════════════════════════════════════════════════
         MAIN CONTENT
    ═══════════════════════════════════════════════════════ --}}
    <div class="flex-1 flex flex-col overflow-hidden">

        {{-- Topbar --}}
        <header class="bg-white border-b border-gray-200 px-6 py-3 flex items-center justify-between flex-shrink-0 shadow-sm">
            <div>
                <h1 class="text-gray-800 font-bold text-base">{{ $title ?? 'Dashboard' }}</h1>
                <p class="text-gray-400 text-xs mt-0.5">
                    {{ now()->translatedFormat('l, d F Y') }} &mdash;
                    Selamat datang, <span class="text-blue-600 font-medium">{{ auth()->user()->nama_lengkap }}</span>
                </p>
            </div>
            <div class="flex items-center gap-3">
                {{-- Quick stats pill --}}
                <div class="hidden md:flex items-center gap-4 bg-slate-50 border border-slate-200 rounded-xl px-4 py-2 text-xs">
                    <div class="flex items-center gap-1.5">
                        <span class="w-2 h-2 rounded-full bg-green-500"></span>
                        <span class="text-slate-500">Tersedia:</span>
                        <span class="font-semibold text-slate-700">{{ \App\Models\Buku::where('status_pinjam','Tersedia')->count() }}</span>
                    </div>
                    <div class="w-px h-4 bg-slate-200"></div>
                    <div class="flex items-center gap-1.5">
                        <span class="w-2 h-2 rounded-full bg-amber-500"></span>
                        <span class="text-slate-500">Dipinjam:</span>
                        <span class="font-semibold text-slate-700">{{ \App\Models\Buku::where('status_pinjam','Dipinjam')->count() }}</span>
                    </div>
                    <div class="w-px h-4 bg-slate-200"></div>
                    <div class="flex items-center gap-1.5">
                        <span class="w-2 h-2 rounded-full bg-blue-500"></span>
                        <span class="text-slate-500">Anggota:</span>
                        <span class="font-semibold text-slate-700">{{ \App\Models\Anggota::count() }}</span>
                    </div>
                </div>
                {{-- Time --}}
                <div class="text-right hidden md:block">
                    <p class="text-xs text-gray-400">{{ now()->format('H:i') }} WIB</p>
                    <p class="text-[10px] text-gray-300">{{ now()->format('d/m/Y') }}</p>
                </div>
            </div>
        </header>

        {{-- Flash messages --}}
        @if(session('success') || session('error'))
        <div class="px-6 pt-3">
            @if(session('success'))
            <div x-data="{ show: true }" x-show="show" x-init="setTimeout(() => show = false, 4000)"
                 x-transition:leave="transition ease-in duration-300" x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0"
                 class="flex items-center gap-3 bg-green-50 border border-green-200 text-green-800 px-4 py-3 rounded-xl text-sm shadow-sm">
                <svg class="w-4 h-4 text-green-500 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>
                <p class="font-medium">{{ session('success') }}</p>
                <button @click="show = false" class="ml-auto text-green-400 hover:text-green-600">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
            </div>
            @endif
            @if(session('error'))
            <div x-data="{ show: true }" x-show="show" x-init="setTimeout(() => show = false, 5000)"
                 class="flex items-center gap-3 bg-red-50 border border-red-200 text-red-800 px-4 py-3 rounded-xl text-sm shadow-sm">
                <svg class="w-4 h-4 text-red-500 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"/></svg>
                <p class="font-medium">{{ session('error') }}</p>
                <button @click="show = false" class="ml-auto text-red-400 hover:text-red-600">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
            </div>
            @endif
        </div>
        @endif

        {{-- Page content --}}
        <main class="flex-1 overflow-y-auto px-6 py-4">
            {{ $slot }}
        </main>
    </div>
</div>

</body>
</html>
