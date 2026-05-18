<x-layouts-publik title="Cek Status Antrian">

    <div class="max-w-lg mx-auto">

        {{-- Form Cek Status --}}
        <div class="bg-white rounded-xl shadow-sm p-5 mb-5">
            <h2 class="text-base font-semibold text-gray-800 mb-4">Cek Status Antrian Anda</h2>
            <form method="POST" action="{{ route('antrian.track') }}" class="flex gap-5">
                @csrf
                <input type="text" name="nomor_antrian"
                    value="{{ request('nomor_antrian') }}"
                    placeholder="contoh: K-001"
                    class="flex-1 border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 uppercase">
                <button type="submit"
                        class="bg-blue-600 hover:bg-blue-700 text-white text-sm font-medium px-4 py-2 rounded-lg transition">
                    Cek
                </button>
            </form>
            @error('nomor_antrian')
                <p class="text-red-500 text-xs mt-2">{{ $message }}</p>
            @enderror
        </div>

        {{-- Hasil --}}
        @isset($antrian)
            <div class="bg-white rounded-xl shadow-sm p-6">

                {{-- Nomor Antrian --}}
                <div class="text-center mb-5">
                    <p class="text-xs text-gray-400 mb-1">Nomor Antrian Anda</p>
                    <p class="text-5xl font-bold text-gray-800">{{ $antrian->nomor_antrian }}</p>
                    <p class="text-sm text-gray-500 mt-2">{{ $antrian->loket->nama_loket }}</p>
                </div>

                {{-- Status Badge --}}
                <div class="flex justify-center mb-5">
                    @php
                        $statusColor = match($antrian->status) {
                            'Menunggu'   => 'bg-yellow-100 text-yellow-700',
                            'Dipanggil'  => 'bg-orange-100 text-orange-700',
                            'Dilayani'   => 'bg-blue-100 text-blue-700',
                            'Selesai'    => 'bg-green-100 text-green-700',
                            'Dibatalkan' => 'bg-red-100 text-red-700',
                            'Dilewati'   => 'bg-gray-100 text-gray-700',
                            default      => 'bg-gray-100 text-gray-700',
                        };
                    @endphp
                    <span class="text-sm font-semibold px-4 py-1.5 rounded-full {{ $statusColor }}">
                        {{ $antrian->status }}
                    </span>
                </div>

                {{-- Info Antrian di Depan --}}
                @if(in_array($antrian->status, ['Menunggu', 'Dilewati']))
                    <div class="bg-gray-50 rounded-lg p-4 text-center mb-4">
                        <p class="text-xs text-gray-500 mb-1">Antrian di depan Anda</p>
                        <p class="text-3xl font-bold text-gray-800">{{ $antrianDidepan }}</p>
                        <p class="text-xs text-gray-400 mt-1">orang</p>
                    </div>
                @endif

                {{-- Detail Waktu --}}
                <div class="space-y-2 text-sm">
                    <div class="flex justify-between py-2 border-b border-gray-100">
                        <span class="text-gray-500">Waktu Registrasi</span>
                        <span class="font-medium text-gray-800">{{ $antrian->waktu_registrasi->format('H:i') }}</span>
                    </div>
                    @if($antrian->waktu_dipanggil)
                        <div class="flex justify-between py-2 border-b border-gray-100">
                            <span class="text-gray-500">Dipanggil</span>
                            <span class="font-medium text-gray-800">{{ $antrian->waktu_dipanggil->format('H:i') }}</span>
                        </div>
                    @endif
                    @if($antrian->waktu_dilayani)
                        <div class="flex justify-between py-2 border-b border-gray-100">
                            <span class="text-gray-500">Mulai Dilayani</span>
                            <span class="font-medium text-gray-800">{{ $antrian->waktu_dilayani->format('H:i') }}</span>
                        </div>
                    @endif
                    @if($antrian->waktu_selesai)
                        <div class="flex justify-between py-2">
                            <span class="text-gray-500">Selesai</span>
                            <span class="font-medium text-gray-800">{{ $antrian->waktu_selesai->format('H:i') }}</span>
                        </div>
                    @endif
                </div>

            </div>
        @endisset

    </div>

</x-layouts-publik>