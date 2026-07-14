<x-app-layout>
    <x-slot name="title">Ubah Buku</x-slot>
    <div class="max-w-lg">
        <div class="bg-white rounded-xl border border-gray-100 shadow-sm">
            <div class="px-5 py-4 border-b border-gray-100">
                <h2 class="font-semibold text-gray-800 text-sm">Form Ubah Buku</h2>
            </div>
            <form method="POST" action="{{ route('buku.update', $buku) }}" class="px-5 py-5 space-y-4">
                @csrf @method('PUT')
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1.5">Judul <span class="text-red-500">*</span></label>
                    <input type="text" name="judul" value="{{ old('judul', $buku->judul) }}"
                           class="w-full px-4 py-2.5 border rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-[#2E86C1] {{ $errors->has('judul') ? 'border-red-400 bg-red-50' : 'border-gray-300' }}">
                    @error('judul')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1.5">Pengarang</label>
                    <input type="text" name="pengarang" value="{{ old('pengarang', $buku->pengarang) }}"
                           class="w-full px-4 py-2.5 border border-gray-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-[#2E86C1]">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1.5">Penerbit</label>
                    <input type="text" name="penerbit" value="{{ old('penerbit', $buku->penerbit) }}"
                           class="w-full px-4 py-2.5 border border-gray-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-[#2E86C1]">
                </div>
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1.5">Tahun Terbit</label>
                        <input type="number" name="tahun_terbit" value="{{ old('tahun_terbit', $buku->tahun_terbit) }}"
                               min="1900" max="{{ date('Y') }}"
                               class="w-full px-4 py-2.5 border rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-[#2E86C1] {{ $errors->has('tahun_terbit') ? 'border-red-400 bg-red-50' : 'border-gray-300' }}">
                        @error('tahun_terbit')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1.5">Stok <span class="text-red-500">*</span></label>
                        <input type="number" name="stok" value="{{ old('stok', $buku->stok) }}" min="1"
                               class="w-full px-4 py-2.5 border rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-[#2E86C1] {{ $errors->has('stok') ? 'border-red-400 bg-red-50' : 'border-gray-300' }}">
                        @error('stok')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                    </div>
                </div>
                @if($buku->status_pinjam === 'Dipinjam')
                <div class="bg-amber-50 border border-amber-200 rounded-lg px-4 py-3 text-xs text-amber-700">
                    Buku sedang dipinjam oleh <strong>{{ $buku->anggota?->nama }}</strong>. Status hanya dapat diubah melalui fitur Kembalikan.
                </div>
                @endif
                <div class="flex gap-3 pt-2">
                    <button type="submit" class="bg-[#1E3A5F] hover:bg-[#2E86C1] text-white px-5 py-2.5 rounded-lg text-sm font-medium transition-colors">Perbarui</button>
                    <a href="{{ route('buku.index') }}" class="px-5 py-2.5 border border-gray-200 rounded-lg text-sm text-gray-600 hover:bg-gray-50 transition-colors">Batal</a>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
