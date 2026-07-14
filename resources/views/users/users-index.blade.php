<x-app-layout>
<x-slot name="title">Manajemen User</x-slot>

@php
$totalAdmin   = \App\Models\User::where('level','Admin')->count();
$totalPetugas = \App\Models\User::where('level','Petugas')->count();
@endphp

{{-- Stats mini --}}
<div class="grid grid-cols-3 gap-4 mb-5">
    <div class="bg-white rounded-xl border border-gray-100 shadow-sm p-4 flex items-center gap-3">
        <div class="w-9 h-9 rounded-lg bg-slate-100 flex items-center justify-center">
            <svg class="w-4 h-4 text-slate-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/></svg>
        </div>
        <div>
            <p class="text-xl font-bold text-gray-800">{{ $totalAdmin + $totalPetugas }}</p>
            <p class="text-xs text-gray-400">Total User</p>
        </div>
    </div>
    <div class="bg-white rounded-xl border border-gray-100 shadow-sm p-4 flex items-center gap-3">
        <div class="w-9 h-9 rounded-lg bg-blue-50 flex items-center justify-center">
            <svg class="w-4 h-4 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
        </div>
        <div>
            <p class="text-xl font-bold text-gray-800">{{ $totalAdmin }}</p>
            <p class="text-xs text-gray-400">Admin</p>
        </div>
    </div>
    <div class="bg-white rounded-xl border border-gray-100 shadow-sm p-4 flex items-center gap-3">
        <div class="w-9 h-9 rounded-lg bg-slate-100 flex items-center justify-center">
            <svg class="w-4 h-4 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
        </div>
        <div>
            <p class="text-xl font-bold text-gray-800">{{ $totalPetugas }}</p>
            <p class="text-xs text-gray-400">Petugas</p>
        </div>
    </div>
</div>

<div class="bg-white rounded-xl border border-gray-100 shadow-sm">
    <div class="flex items-center justify-between px-5 py-4 border-b border-gray-100">
        <div>
            <h2 class="font-semibold text-gray-800 text-sm">Daftar User Sistem</h2>
            <p class="text-xs text-gray-400 mt-0.5">Kelola akun yang dapat mengakses aplikasi</p>
        </div>
        <a href="{{ route('users.create') }}"
           class="flex items-center gap-2 bg-slate-800 hover:bg-blue-600 text-white text-xs font-medium px-4 py-2 rounded-lg transition-colors shadow-sm">
            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
            Tambah User
        </a>
    </div>

    <div class="overflow-x-auto">
        <table class="w-full text-sm">
            <thead>
                <tr class="bg-slate-50 text-slate-500 text-xs uppercase tracking-wide border-b border-slate-100">
                    <th class="text-left px-5 py-3 font-semibold w-10">No</th>
                    <th class="text-left px-5 py-3 font-semibold">User</th>
                    <th class="text-left px-5 py-3 font-semibold">Username</th>
                    <th class="text-left px-5 py-3 font-semibold">Level</th>
                    <th class="text-left px-5 py-3 font-semibold">Terdaftar</th>
                    <th class="text-left px-5 py-3 font-semibold">Status</th>
                    <th class="text-center px-5 py-3 font-semibold">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-50">
                @forelse($users as $user)
                <tr class="hover:bg-slate-50 transition-colors group">
                    <td class="px-5 py-3.5 text-gray-400 text-xs">{{ $users->firstItem() + $loop->index }}</td>
                    <td class="px-5 py-3.5">
                        <div class="flex items-center gap-3">
                            <div class="w-8 h-8 rounded-full bg-gradient-to-br
                                {{ $user->isAdmin() ? 'from-blue-400 to-blue-600' : 'from-slate-400 to-slate-600' }}
                                flex items-center justify-center text-white text-xs font-bold flex-shrink-0">
                                {{ strtoupper(substr($user->nama_lengkap, 0, 2)) }}
                            </div>
                            <div>
                                <p class="font-semibold text-gray-800 text-xs">{{ $user->nama_lengkap }}</p>
                                <p class="text-gray-400 text-[11px]">ID #{{ str_pad($user->id_user, 4, '0', STR_PAD_LEFT) }}</p>
                            </div>
                        </div>
                    </td>
                    <td class="px-5 py-3.5">
                        <code class="text-xs bg-slate-100 text-slate-700 px-2 py-0.5 rounded">{{ $user->username }}</code>
                    </td>
                    <td class="px-5 py-3.5">
                        <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-xs font-semibold
                            {{ $user->isAdmin() ? 'bg-blue-100 text-blue-700' : 'bg-slate-100 text-slate-600' }}">
                            @if($user->isAdmin())
                            <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
                            @endif
                            {{ $user->level }}
                        </span>
                    </td>
                    <td class="px-5 py-3.5">
                        <p class="text-xs text-gray-600">{{ $user->created_at->format('d M Y') }}</p>
                        <p class="text-[11px] text-gray-400">{{ $user->created_at->diffForHumans() }}</p>
                    </td>
                    <td class="px-5 py-3.5">
                        @if($user->id_user === auth()->id())
                        <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full text-[11px] bg-green-100 text-green-700">
                            <span class="w-1.5 h-1.5 rounded-full bg-green-500 animate-pulse"></span>
                            Sesi aktif
                        </span>
                        @else
                        <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full text-[11px] bg-gray-100 text-gray-500">
                            <span class="w-1.5 h-1.5 rounded-full bg-gray-400"></span>
                            Aktif
                        </span>
                        @endif
                    </td>
                    <td class="px-5 py-3.5">
                        <div class="flex items-center justify-center gap-2">
                            <a href="{{ route('users.edit', $user) }}"
                               class="text-xs bg-amber-50 text-amber-700 hover:bg-amber-100 px-3 py-1.5 rounded-lg font-medium transition-colors border border-amber-100">
                                ✎ Ubah
                            </a>
                            @if($user->id_user !== auth()->id())
                            <div x-data="{ open: false }">
                                <button @click="open = true"
                                        class="text-xs bg-red-50 text-red-700 hover:bg-red-100 px-3 py-1.5 rounded-lg font-medium transition-colors border border-red-100">
                                    ✕ Hapus
                                </button>
                                <div x-show="open" x-cloak class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/50">
                                    <div class="bg-white rounded-2xl shadow-2xl p-6 max-w-sm w-full border border-gray-100">
                                        <div class="flex items-center gap-3 mb-4">
                                            <div class="w-11 h-11 rounded-full bg-red-100 flex items-center justify-center flex-shrink-0">
                                                <svg class="w-5 h-5 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                            </div>
                                            <div>
                                                <p class="font-bold text-gray-800">Hapus User</p>
                                                <p class="text-gray-500 text-xs">Tindakan ini tidak dapat dibatalkan.</p>
                                            </div>
                                        </div>
                                        <div class="bg-red-50 rounded-lg px-3 py-2 mb-4 border border-red-100">
                                            <p class="text-xs text-red-700">Menghapus akun <strong>{{ $user->username }}</strong> ({{ $user->level }})</p>
                                        </div>
                                        <div class="flex gap-3">
                                            <button @click="open = false" class="flex-1 py-2.5 border border-gray-200 rounded-xl text-sm text-gray-600 hover:bg-gray-50 font-medium transition-colors">Batal</button>
                                            <form method="POST" action="{{ route('users.destroy', $user) }}" class="flex-1">
                                                @csrf @method('DELETE')
                                                <button type="submit" class="w-full py-2.5 bg-red-600 hover:bg-red-700 text-white rounded-xl text-sm font-semibold transition-colors">Ya, Hapus</button>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            @endif
                        </div>
                    </td>
                </tr>
                @empty
                <tr><td colspan="7" class="px-5 py-12 text-center text-gray-400 text-sm">Belum ada data user.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if($users->hasPages())
    <div class="px-5 py-4 border-t border-gray-100 flex items-center justify-between">
        <p class="text-xs text-gray-400">Menampilkan {{ $users->firstItem() }}–{{ $users->lastItem() }} dari {{ $users->total() }} user</p>
        {{ $users->links() }}
    </div>
    @endif
</div>
</x-app-layout>
