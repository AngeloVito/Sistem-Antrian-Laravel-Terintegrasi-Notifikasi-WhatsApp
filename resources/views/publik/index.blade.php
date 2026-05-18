<x-layouts-publik title="Daftar Antrian Online">

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">

        {{-- FORM PENDAFTARAN --}}
        <div>
            <h2 class="text-base font-semibold text-gray-800 mb-3">Ambil Nomor Antrian</h2>
            <div class="bg-white rounded-xl shadow-sm p-5">
                <form method="POST" action="{{ route('antrian.store') }}" class="space-y-4">
                    @csrf

                    {{-- Pilih Loket --}}
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Pilih Loket</label>
                        <select name="id_loket"
                                class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 @error('id_loket') border-red-400 @enderror">
                            <option value="">— Pilih loket tujuan —</option>
                            @foreach($lokets as $loket)
                                <option value="{{ $loket->id }}"
                                        {{ old('id_loket') == $loket->id ? 'selected' : '' }}
                                        {{ !$loket->is_buka ? 'disabled' : '' }}>
                                    {{ $loket->nama_loket }}
                                    ({{ substr($loket->layanan_buka, 0, 5) }} - {{ substr($loket->layanan_tutup, 0, 5) }})
                                    {{ !$loket->is_buka ? '— Tidak Tersedia' : '' }}
                                </option>
                            @endforeach
                        </select>
                        @error('id_loket') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>

                    {{-- Status badge per loket --}}
                    @if($loket->is_buka)
                        <span class="bg-green-100 text-green-700 text-xs px-2 py-0.5 rounded-full">Buka</span>
                    @else
                        {{-- Tampilkan alasan tutup --}}
                        @php
                            $now = \Carbon\Carbon::now()->format('H:i:s');
                            $diluarJam = $now < $loket->layanan_buka || $now > $loket->layanan_tutup;
                        @endphp
                        @if(!$loket->status_loket && $diluarJam)
                            <span class="bg-red-100 text-red-700 text-xs px-2 py-0.5 rounded-full">Tutup</span>
                        @elseif(!$loket->status_loket)
                            <span class="bg-orange-100 text-orange-700 text-xs px-2 py-0.5 rounded-full">Ditutup Petugas</span>
                        @else
                            <span class="bg-gray-100 text-gray-700 text-xs px-2 py-0.5 rounded-full">Di Luar Jam</span>
                        @endif
                    @endif

                    {{-- Nama --}}
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Nama Lengkap</label>
                        <input type="text" name="nama_pengunjung" value="{{ old('nama_pengunjung') }}"
                            placeholder="Masukkan Nama Anda"
                            class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 @error('nama_pengunjung') border-red-400 @enderror">
                        @error('nama_pengunjung') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>

                    {{-- No. WhatsApp --}}
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">No. WhatsApp</label>
                        <input type="text" name="no_whatsapp_pengunjung" value="{{ old('no_whatsapp_pengunjung') }}"
                            placeholder="contoh: 08123456789" maxlength="12"
                            class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 @error('no_whatsapp_pengunjung') border-red-400 @enderror">
                        @error('no_whatsapp_pengunjung') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>

                    <button type="submit"
                            class="w-full bg-blue-600 hover:bg-blue-700 text-white font-medium py-2.5 rounded-lg text-sm transition">
                        Ambil Nomor Antrian
                    </button>
                </form>
            </div>

            {{-- Link Cek Status --}}
            <p class="text-center text-sm text-gray-500 mt-3">
                Sudah punya nomor antrian?
                <a href="{{ route('antrian.track') }}" class="text-blue-600 hover:underline font-medium">Cek status di sini</a>
            </p>
        </div>

        {{-- DAFTAR ANTRIAN PER LOKET --}}
        <div>
            <h2 class="text-base font-semibold text-gray-800 mb-3">Status Antrian Hari Ini</h2>
            <div class="space-y-4">
                @forelse($lokets as $loket)
                    <div class="bg-white rounded-xl shadow-sm p-4">
                        {{-- Header Loket --}}
                        <div class="flex items-center justify-between mb-3">
                            <div class="flex items-center gap-2">
                                <span class="w-8 h-8 bg-gray-800 text-white rounded-lg flex items-center justify-center font-bold text-xs">
                                    {{ $loket->kode_loket }}
                                </span>
                                <p class="font-medium text-gray-800 text-sm">{{ $loket->nama_loket }}</p>
                            </div>
                            @if($loket->is_buka)
                                <span class="text-xs bg-green-100 text-green-700 px-2 py-0.5 rounded-full">Buka</span>
                            @else
                                <span class="text-xs bg-red-100 text-red-700 px-2 py-0.5 rounded-full">Tutup</span>
                            @endif
                        </div>

                        {{-- Sedang Dilayani --}}
                        @if(isset($antrianSaatIni[$loket->id]))
                            <div class="bg-blue-50 rounded-lg px-3 py-2 mb-2 flex items-center justify-between">
                                <span class="text-xs text-blue-600">Sedang dilayani</span>
                                <span class="font-bold text-blue-700">{{ $antrianSaatIni[$loket->id]->nomor_antrian }}</span>
                            </div>
                        @endif

                        {{-- Antrian Menunggu --}}
                        @if(isset($antrians[$loket->id]) && $antrians[$loket->id]->count() > 0)
                            <div class="flex flex-wrap gap-1.5 mt-2">
                                @foreach($antrians[$loket->id] as $antrian)
                                    <span class="text-xs bg-gray-100 text-gray-700 px-2 py-1 rounded-lg font-medium">
                                        {{ $antrian->nomor_antrian }}
                                    </span>
                                @endforeach
                            </div>
                            <p class="text-xs text-gray-400 mt-2">
                                {{ $antrians[$loket->id]->count() }} antrian menunggu
                            </p>
                        @else
                            <p class="text-xs text-gray-400 mt-1">Tidak ada antrian menunggu</p>
                        @endif
                    </div>
                @empty
                    <div class="bg-white rounded-xl shadow-sm p-8 text-center text-gray-400 text-sm">
                        Tidak ada loket yang aktif saat ini.
                    </div>
                @endforelse
            </div>
        </div>

    </div>

</x-layouts-publik>