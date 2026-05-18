<x-layouts-admin title="Edit Loket">

    <div class="max-w-2xl">
        <a href="{{ route('admin.loket.index') }}"
        class="inline-flex items-center gap-1 text-sm text-gray-500 hover:text-gray-700 mb-5 transition">
            ← Kembali ke Daftar Loket
        </a>

        {{-- Form Edit Data Loket --}}
        <div class="bg-white rounded-xl shadow-sm p-6 mb-5">
            <h2 class="text-base font-semibold text-gray-800 mb-5">Edit Data Loket</h2>

            <form method="POST" action="{{ route('admin.loket.update', $loket) }}" class="space-y-4">
                @csrf
                @method('PUT')

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Nama Loket</label>
                    <input type="text" name="nama_loket" value="{{ old('nama_loket', $loket->nama_loket) }}"
                        class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 @error('nama_loket') border-red-400 @enderror">
                    @error('nama_loket') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">
                        Kode Loket <span class="text-gray-400 font-normal">(1 huruf, unik)</span>
                    </label>
                    <input type="text" name="kode_loket" value="{{ old('kode_loket', $loket->kode_loket) }}"
                        maxlength="1"
                        class="w-20 border border-gray-300 rounded-lg px-3 py-2 text-sm uppercase focus:outline-none focus:ring-2 focus:ring-blue-500 @error('kode_loket') border-red-400 @enderror">
                    @error('kode_loket') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Deskripsi</label>
                    <textarea name="deskripsi" rows="3"
                            class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">{{ old('deskripsi', $loket->deskripsi) }}</textarea>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Kuota Layanan Per Hari</label>
                    <input type="number" name="kuota_layanan" value="{{ old('kuota_layanan', $loket->kuota_layanan) }}" min="1"
                        class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 @error('kuota_layanan') border-red-400 @enderror">
                    @error('kuota_layanan') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>

                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Jam Buka</label>
                        <input type="time" name="layanan_buka" value="{{ old('layanan_buka', \Carbon\Carbon::parse($loket->layanan_buka)->format('H:i')) }}"
                            class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                        @error('layanan_buka') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Jam Tutup</label>
                        <input type="time" name="layanan_tutup" value="{{ old('layanan_tutup', \Carbon\Carbon::parse($loket->layanan_tutup)->format('H:i')) }}"
                            class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                        @error('layanan_tutup') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>
                </div>

                <div class="flex gap-3 pt-2">
                    <button type="submit"
                            class="bg-blue-600 hover:bg-blue-700 text-white text-sm font-medium px-5 py-2 rounded-lg transition">
                        Simpan Perubahan
                    </button>
                    <a href="{{ route('admin.loket.index') }}"
                    class="bg-gray-100 hover:bg-gray-200 text-gray-700 text-sm font-medium px-5 py-2 rounded-lg transition">
                        Batal
                    </a>
                </div>
            </form>
        </div>

        {{-- Assign / Unassign Petugas --}}
        <div class="bg-white rounded-xl shadow-sm p-6">
            <h2 class="text-base font-semibold text-gray-800 mb-4">Petugas di Loket Ini</h2>

            {{-- Petugas yang sudah ditugaskan --}}
            @forelse($petugas as $p)
                <div class="flex items-center justify-between py-2 border-b border-gray-100 last:border-0">
                    <div>
                        <p class="text-sm font-medium text-gray-800">{{ $p->name }}</p>
                        <p class="text-xs text-gray-400">{{ $p->email }}</p>
                    </div>
                    <form method="POST" action="{{ route('admin.loket.unassign', $loket) }}">
                        @csrf
                        <input type="hidden" name="user_id" value="{{ $p->id }}">
                        <button type="submit"
                                class="text-xs text-red-600 hover:text-red-800 transition">
                            Lepas
                        </button>
                    </form>
                </div>
            @empty
                <p class="text-sm text-gray-400 mb-3">Belum ada petugas yang ditugaskan.</p>
            @endforelse

            {{-- Assign Petugas Baru --}}
            @if($petugasTersedia->count() > 0)
                <div class="mt-4 pt-4 border-t border-gray-100">
                    <p class="text-sm font-medium text-gray-700 mb-2">Tugaskan Petugas Baru</p>
                    <form method="POST" action="{{ route('admin.loket.assign', $loket) }}" class="flex gap-2">
                        @csrf
                        <select name="user_id"
                                class="flex-1 border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                            <option value="">Pilih Petugas</option>
                            @foreach($petugasTersedia as $p)
                                <option value="{{ $p->id }}">{{ $p->name }}</option>
                            @endforeach
                        </select>
                        <button type="submit"
                                class="bg-blue-600 hover:bg-blue-700 text-white text-sm font-medium px-4 py-2 rounded-lg transition">
                            Tugaskan
                        </button>
                    </form>
                </div>
            @endif
        </div>
    </div>

</x-layouts-admin>