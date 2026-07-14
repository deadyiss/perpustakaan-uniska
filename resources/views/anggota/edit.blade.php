<x-app-layout>
    <x-slot name="title">Ubah Anggota</x-slot>
    <div class="max-w-lg">
        <div class="bg-white rounded-xl border border-gray-100 shadow-sm">
            <div class="px-5 py-4 border-b border-gray-100">
                <h2 class="font-semibold text-gray-800 text-sm">Form Ubah Anggota</h2>
            </div>
            <form method="POST" action="{{ route('anggota.update', $anggota) }}" class="px-5 py-5 space-y-4">
                @csrf @method('PUT')
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1.5">Nama <span class="text-red-500">*</span></label>
                    <input type="text" name="nama" value="{{ old('nama', $anggota->nama) }}"
                           class="w-full px-4 py-2.5 border rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-[#2E86C1] {{ $errors->has('nama') ? 'border-red-400 bg-red-50' : 'border-gray-300' }}">
                    @error('nama')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1.5">Alamat</label>
                    <textarea name="alamat" rows="2"
                              class="w-full px-4 py-2.5 border rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-[#2E86C1] border-gray-300 resize-none">{{ old('alamat', $anggota->alamat) }}</textarea>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1.5">No HP</label>
                    <input type="text" name="no_hp" value="{{ old('no_hp', $anggota->no_hp) }}"
                           class="w-full px-4 py-2.5 border rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-[#2E86C1] {{ $errors->has('no_hp') ? 'border-red-400 bg-red-50' : 'border-gray-300' }}">
                    @error('no_hp')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1.5">Tanggal Daftar <span class="text-red-500">*</span></label>
                    <input type="date" name="tgl_daftar" value="{{ old('tgl_daftar', $anggota->tgl_daftar->toDateString()) }}"
                           class="w-full px-4 py-2.5 border rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-[#2E86C1] {{ $errors->has('tgl_daftar') ? 'border-red-400 bg-red-50' : 'border-gray-300' }}">
                    @error('tgl_daftar')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                </div>
                <div class="flex gap-3 pt-2">
                    <button type="submit" class="bg-[#1E3A5F] hover:bg-[#2E86C1] text-white px-5 py-2.5 rounded-lg text-sm font-medium transition-colors">Perbarui</button>
                    <a href="{{ route('anggota.index') }}" class="px-5 py-2.5 border border-gray-200 rounded-lg text-sm text-gray-600 hover:bg-gray-50 transition-colors">Batal</a>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
