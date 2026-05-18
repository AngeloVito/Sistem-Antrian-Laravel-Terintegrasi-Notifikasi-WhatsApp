<x-layouts-admin title="Tambah Loket">

    <div class="max-w-2xl">
        <a href="{{ route('admin.loket.index') }}"
        class="inline-flex items-center gap-1 text-sm text-gray-500 hover:text-gray-700 mb-5 transition">
            ← Kembali ke Daftar Loket
        </a>

        <div class="bg-white rounded-xl shadow-sm p-6">
            <h2 class="text-base font-semibold text-gray-800 mb-5">Informasi Loket Baru</h2>

            <form method="POST" action="{{ route('admin.loket.store') }}" class="space-y-4">
                @csrf

                {{-- Nama Loket --}}
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Nama Loket</label>
                    <input type="text" name="nama_loket" value="{{ old('nama_loket') }}"
                        placeholder="contoh: Loket Kecamatan"
                        class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 @error('nama_loket') border-red-400 @enderror">
                    @error('nama_loket')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Kode Loket --}}
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">
                        Kode Loket <span class="text-gray-400 font-normal">(1 huruf, unik — contoh: A, B, C)</span>
                    </label>
                    <input type="text" name="kode_loket" value="{{ old('kode_loket') }}"
                        maxlength="1" placeholder="K"
                        class="w-20 border border-gray-300 rounded-lg px-3 py-2 text-sm uppercase focus:outline-none focus:ring-2 focus:ring-blue-500 @error('kode_loket') border-red-400 @enderror">
                    @error('kode_loket')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Deskripsi --}}
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Deskripsi <span class="text-gray-400 font-normal">(opsional)</span></label>
                    <textarea name="deskripsi" rows="3" placeholder="Deskripsi singkat loket..."
                            class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">{{ old('deskripsi') }}</textarea>
                </div>

                {{-- Kuota --}}
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Kuota Layanan Per Hari</label>
                    <input type="number" name="kuota_layanan" value="{{ old('kuota_layanan', 50) }}"
                        min="1"
                        class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 @error('kuota_layanan') border-red-400 @enderror">
                    @error('kuota_layanan')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Jam Layanan --}}
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Jam Buka</label>
                        <input type="time" name="layanan_buka" value="{{ old('layanan_buka', '08:00') }}"
                            class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 @error('layanan_buka') border-red-400 @enderror">
                        @error('layanan_buka')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Jam Tutup</label>
                        <input type="time" name="layanan_tutup" value="{{ old('layanan_tutup', '16:00') }}"
                            class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 @error('layanan_tutup') border-red-400 @enderror">
                        @error('layanan_tutup')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                {{-- Status --}}
                <div class="flex items-center gap-3">
                    <input type="checkbox" name="status_loket" id="status_loket" value="1"
                        {{ old('status_loket', true) ? 'checked' : '' }}
                        class="w-4 h-4 text-blue-600 rounded">
                    <label for="status_loket" class="text-sm text-gray-700">Loket langsung aktif setelah ditambahkan</label>
                </div>

                {{-- Tombol --}}
                <div class="flex gap-3 pt-2">
                    <button type="submit"
                            class="bg-blue-600 hover:bg-blue-700 text-white text-sm font-medium px-5 py-2 rounded-lg transition">
                        Simpan Loket
                    </button>
                    <a href="{{ route('admin.loket.index') }}"
                    class="bg-gray-100 hover:bg-gray-200 text-gray-700 text-sm font-medium px-5 py-2 rounded-lg transition">
                        Batal
                    </a>
                </div>
            </form>
        </div>
    </div>

</x-layouts-admin>