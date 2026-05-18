<x-layouts-admin title="Dashboard">

    {{-- TOTAL KESELURUHAN --}}
    <div class="grid grid-cols-2 gap-4 mb-6">
        <div class="bg-white rounded-xl shadow-sm p-5 flex items-center gap-4">
            <div class="w-12 h-12 bg-blue-100 rounded-xl flex items-center justify-center">
                <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
                </svg>
            </div>
            <div>
                <p class="text-sm text-gray-500">Total Antrian Hari Ini</p>
                <p class="text-2xl font-bold text-gray-800">{{ $totalHariIni }}</p>
            </div>
        </div>

        <div class="bg-white rounded-xl shadow-sm p-5 flex items-center gap-4">
            <div class="w-12 h-12 bg-green-100 rounded-xl flex items-center justify-center">
                <svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
            </div>
            <div>
                <p class="text-sm text-gray-500">Total Selesai Hari Ini</p>
                <p class="text-2xl font-bold text-gray-800">{{ $totalSelesai }}</p>
            </div>
        </div>
    </div>

    {{-- STATISTIK PER LOKET --}}
    <h2 class="text-base font-semibold text-gray-700 mb-3">Statistik Per Loket</h2>

    <div class="grid grid-cols-1 gap-4">
        @forelse($lokets as $loket)
            <div class="bg-white rounded-xl shadow-sm p-5">

                {{-- Header Loket --}}
                <div class="flex items-center justify-between mb-4">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 bg-gray-800 text-white rounded-lg flex items-center justify-center font-bold text-sm">
                            {{ $loket->kode_loket }}
                        </div>
                        <div>
                            <p class="font-semibold text-gray-800">{{ $loket->nama_loket }}</p>
                            <p class="text-xs text-gray-500">{{ \Carbon\Carbon::parse($loket->layanan_buka)->format('H:i') }} - {{ \Carbon\Carbon::parse($loket->layanan_tutup)->format('H:i') }}</p>
                        </div>
                    </div>
                    {{-- Status Loket --}}
                    @if($loket->is_buka)
                        <span class="text-xs bg-green-100 text-green-700 px-3 py-1 rounded-full font-medium">Buka</span>
                    @else
                        <span class="text-xs bg-red-100 text-red-700 px-3 py-1 rounded-full font-medium">Tutup</span>
                    @endif
                </div>

                {{-- Grid Statistik --}}
                <div class="grid grid-cols-5 gap-5">
                    <div class="bg-yellow-50 rounded-lg p-3 text-center">
                        <p class="text-xl font-bold text-yellow-700">{{ $loket->statistik['menunggu'] }}</p>
                        <p class="text-xs text-yellow-600 mt-1">Menunggu</p>
                    </div>
                    <div class="bg-blue-50 rounded-lg p-3 text-center">
                        <p class="text-xl font-bold text-blue-700">{{ $loket->statistik['dilayani'] }}</p>
                        <p class="text-xs text-blue-600 mt-1">Dilayani</p>
                    </div>
                    <div class="bg-green-50 rounded-lg p-3 text-center">
                        <p class="text-xl font-bold text-green-700">{{ $loket->statistik['selesai'] }}</p>
                        <p class="text-xs text-green-600 mt-1">Selesai</p>
                    </div>
                    <div class="bg-red-50 rounded-lg p-3 text-center">
                        <p class="text-xl font-bold text-red-700">{{ $loket->statistik['dibatalkan'] }}</p>
                        <p class="text-xs text-red-600 mt-1">Dibatalkan</p>
                    </div>
                    <div class="bg-gray-50 rounded-lg p-3 text-center">
                        <p class="text-xl font-bold text-gray-700">{{ $loket->statistik['total'] }}</p>
                        <p class="text-xs text-gray-600 mt-1">Total</p>
                    </div>
                </div>

            </div>
        @empty
            <div class="bg-white rounded-xl shadow-sm p-10 text-center text-gray-400">
                Belum ada loket yang terdaftar.
            </div>
        @endforelse
    </div>

</x-layouts-admin>