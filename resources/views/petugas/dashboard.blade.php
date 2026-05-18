<x-layouts-petugas title="Dashboard Loket">

    {{-- INFO LOKET + TOGGLE STATUS --}}
    <div class="bg-white rounded-xl shadow-sm p-5 mb-5 flex items-center justify-between">
        <div class="flex items-center gap-4">
            <div class="w-12 h-12 bg-gray-800 text-white rounded-xl flex items-center justify-center font-bold text-lg">
                {{ $loket->kode_loket }}
            </div>
            <div>
                <p class="font-semibold text-gray-800 text-lg">{{ $loket->nama_loket }}</p>
                <p class="text-sm text-gray-500">Jam layanan: {{ \Carbon\Carbon::parse($loket->layanan_buka)->format('H:i') }} - {{ \Carbon\Carbon::parse($loket->layanan_tutup)->format('H:i') }}</p>
            </div>
        </div>

        <div class="flex items-center gap-3">
            {{-- Indikator koneksi polling --}}
            <div class="flex items-center gap-1.5">
                <span id="polling-indicator" class="w-2 h-2 bg-green-500 rounded-full animate-pulse"></span>
                <span id="polling-status" class="text-xs text-gray-400">Live</span>
            </div>

            {{-- Toggle Status Loket --}}
            <form method="POST" action="{{ route('loket.toggle') }}">
                @csrf
                @method('PATCH')
                <button type="submit"
                        class="flex items-center gap-2 px-4 py-2 rounded-lg text-sm font-medium transition
                            {{ $loket->status_loket
                                ? 'bg-red-100 text-red-700 hover:bg-red-200'
                                : 'bg-green-100 text-green-700 hover:bg-green-200' }}">
                    @if($loket->status_loket)
                        <span class="w-2 h-2 bg-green-500 rounded-full"></span> Loket Buka — Klik untuk Tutup
                    @else
                        <span class="w-2 h-2 bg-red-500 rounded-full"></span> Loket Tutup — Klik untuk Buka
                    @endif
                </button>
            </form>
        </div>
    </div>

    {{-- STATISTIK HARI INI --}}
    <div class="grid grid-cols-7 gap-2 mb-5">
        <div class="bg-yellow-50 rounded-xl p-4 text-center">
            <p id="stat-menunggu" class="text-2xl font-bold text-yellow-700">{{ $statistik['menunggu'] }}</p>
            <p class="text-xs text-yellow-600 mt-1">Menunggu</p>
        </div>
        <div class="bg-purple-50 rounded-xl p-4 text-center">
            <p id="stat-dipanggil" class="text-2xl font-bold text-purple-700">{{ $statistik['dipanggil'] }}</p>
            <p class="text-xs text-purple-600 mt-1">Dipanggil</p>
        </div>
        <div class="bg-blue-50 rounded-xl p-4 text-center">
            <p id="stat-dilayani" class="text-2xl font-bold text-blue-700">{{ $statistik['dilayani'] }}</p>
            <p class="text-xs text-blue-600 mt-1">Dilayani</p>
        </div>
        <div class="bg-green-50 rounded-xl p-4 text-center">
            <p id="stat-selesai" class="text-2xl font-bold text-green-700">{{ $statistik['selesai'] }}</p>
            <p class="text-xs text-green-600 mt-1">Selesai</p>
        </div>
        <div class="bg-gray-50 rounded-xl p-4 text-center">
            <p id="stat-dilewati" class="text-2xl font-bold text-gray-700">{{ $statistik['dilewati'] }}</p>
            <p class="text-xs text-gray-600 mt-1">Dilewati</p>
        </div>
        <div class="bg-red-50 rounded-lg p-3 text-center">
            <p id="stat-dibatalkan" class="text-xl font-bold text-red-700">{{ $statistik['dibatalkan'] }}</p>
            <p class="text-xs text-red-600 mt-1">Dibatalkan</p>
        </div>
        <div class="bg-slate-50 rounded-lg p-3 text-center">
            <p id="stat-total" class="text-xl font-bold text-black-700">{{ $statistik['total'] }}</p>
            <p class="text-xs text-black-600 mt-1">Total Antrian</p>
        </div>
    </div>

    <div class="grid grid-cols-3 gap-5">

        {{-- SEDANG DIPANGGIL --}}
        <div class="bg-white rounded-xl shadow-sm p-5">
            <h2 class="text-sm font-semibold text-gray-700 mb-3">Sedang Dipanggil</h2>
            <div id="card-dipanggil">
                @if($antrianDipanggil)
                    <div class="text-center py-4">
                        <p class="text-4xl font-bold text-orange-600">{{ $antrianDipanggil->nomor_antrian }}</p>
                        <p class="text-sm text-gray-600 mt-2">{{ $antrianDipanggil->nama_pengunjung }}</p>
                        <div class="flex gap-2 mt-4 justify-center">
                            {{-- Layani --}}
                            <form method="POST" action="{{ route('loket.service', $antrianDipanggil) }}">
                                @csrf @method('PATCH')
                                <button class="bg-blue-600 hover:bg-blue-700 text-white text-xs font-medium px-3 py-1.5 rounded-lg transition">
                                    Layani
                                </button>
                            </form>
                            {{-- Lewati --}}
                            <form method="POST" action="{{ route('loket.skip', $antrianDipanggil) }}">
                                @csrf @method('PATCH')
                                <button class="bg-gray-100 hover:bg-gray-200 text-gray-700 text-xs font-medium px-3 py-1.5 rounded-lg transition">
                                    Lewati
                                </button>
                            </form>
                            {{-- Batalkan --}}
                            <form method="POST" action="{{ route('loket.canceled', $antrianDipanggil) }}">
                                @csrf @method('PATCH')
                                <button class="bg-red-100 hover:bg-red-200 text-red-700 text-xs font-medium px-3 py-1.5 rounded-lg transition">
                                    Batalkan
                                </button>
                            </form>
                        </div>
                    </div>
                @else
                    <p class="text-center text-gray-400 text-sm py-6">Tidak ada antrian yang dipanggil</p>
                @endif
            </div>
        </div>

        {{-- SEDANG DILAYANI --}}
        <div class="bg-white rounded-xl shadow-sm p-5">
            <h2 class="text-sm font-semibold text-gray-700 mb-3">Sedang Dilayani</h2>
            <div id="card-dilayani">
                @if($antrianSaatIni)
                    <div class="text-center py-4">
                        <p class="text-4xl font-bold text-blue-600">{{ $antrianSaatIni->nomor_antrian }}</p>
                        <p class="text-sm text-gray-600 mt-2">{{ $antrianSaatIni->nama_pengunjung }}</p>
                        <form method="POST" action="{{ route('loket.finish', $antrianSaatIni) }}" class="mt-4">
                            @csrf @method('PATCH')
                            <button class="bg-green-600 hover:bg-green-700 text-white text-xs font-medium px-4 py-1.5 rounded-lg transition">
                                Selesaikan
                            </button>
                        </form>
                    </div>
                @else
                    <p class="text-center text-gray-400 text-sm py-6">Tidak ada antrian yang dilayani</p>
                @endif
            </div>
        </div>

        {{-- PANGGIL BERIKUTNYA --}}
        <div class="bg-white rounded-xl shadow-sm p-5">
            <h2 class="text-sm font-semibold text-gray-700 mb-3">Antrian Berikutnya</h2>
            <div id="card-berikutnya">
                @if($antrians->first())
                    <div class="text-center py-4">
                        <p class="text-4xl font-bold text-gray-800">{{ $antrians->first()->nomor_antrian }}</p>
                        <p class="text-sm text-gray-600 mt-2">{{ $antrians->first()->nama_pengunjung }}</p>
                        <form method="POST" action="{{ route('loket.call', $antrians->first()) }}" class="mt-4">
                            @csrf @method('PATCH')
                            <button class="bg-orange-500 hover:bg-orange-600 text-white text-xs font-medium px-4 py-1.5 rounded-lg transition">
                                Panggil
                            </button>
                        </form>
                    </div>
                @else
                    <p class="text-center text-gray-400 text-sm py-6">Tidak ada antrian menunggu</p>
                @endif
            </div>
        </div>
    </div>

    {{-- DAFTAR ANTRIAN MENUNGGU --}}
    <div class="bg-white rounded-xl shadow-sm mt-5 overflow-hidden">
        <div class="px-5 py-4 border-b border-gray-100 flex items-center justify-between">
            <h2 class="text-sm font-semibold text-gray-700">Daftar Antrian Menunggu</h2>
            <span class="text-xs text-gray-400">{{ $antrians->count() }} antrian</span>
        </div>
        <table class="w-full text-sm">
            <thead class="bg-gray-50">
                <tr>
                    <th class="text-left px-5 py-3 text-gray-500 font-medium">Nomor</th>
                    <th class="text-left px-5 py-3 text-gray-500 font-medium">Nama</th>
                    <th class="text-left px-5 py-3 text-gray-500 font-medium">No. WhatsApp</th>
                    <th class="text-left px-5 py-3 text-gray-500 font-medium">Status</th>
                    <th class="text-left px-5 py-3 text-gray-500 font-medium">Aksi</th>
                </tr>
            </thead>
            <tbody id="tabel-antrian" class="divide-y divide-gray-100">
                @forelse($antrians as $antrian)
                    <tr class="hover:bg-gray-50 transition">
                        <td class="px-5 py-3 font-semibold text-gray-800">{{ $antrian->nomor_antrian }}</td>
                        <td class="px-5 py-3 text-gray-700">{{ $antrian->nama_pengunjung }}</td>
                        <td class="px-5 py-3 text-gray-600">{{ $antrian->no_whatsapp_pengunjung }}</td>
                        <td class="px-5 py-3">
                            @if($antrian->status === 'Dilewati')
                                <span class="bg-gray-100 text-gray-600 text-xs px-2 py-0.5 rounded-full">Dilewati</span>
                            @else
                                <span class="bg-yellow-100 text-yellow-700 text-xs px-2 py-0.5 rounded-full">Menunggu</span>
                            @endif
                        </td>
                        <td class="px-5 py-3">
                            <div class="flex items-center gap-2">
                                {{-- Panggil --}}
                                <form method="POST" action="{{ route('loket.call', $antrian) }}">
                                    @csrf @method('PATCH')
                                    <button class="text-xs bg-orange-100 text-orange-700 hover:bg-orange-200 px-2 py-1 rounded-lg transition">
                                        Panggil
                                    </button>
                                </form>
                                {{-- Hapus --}}
                                <form method="POST" action="{{ route('loket.destroy', $antrian) }}"
                                    onsubmit="return confirm('Hapus antrian ini?')">
                                    @csrf @method('DELETE')
                                    <button class="text-xs bg-red-100 text-red-700 hover:bg-red-200 px-2 py-1 rounded-lg transition">
                                        Hapus
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="px-5 py-8 text-center text-gray-400">
                            Tidak ada antrian yang menunggu.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{-- AJAX Polling JavaScript --}}
    <script>
        const DATA_URL    = '{{ route("loket.data") }}';
        const CALL_URL    = '{{ url("loket") }}';
        const CSRF_TOKEN  = '{{ csrf_token() }}';
        const INTERVAL_MS = 5000;

        // Update Statistik
        function updateStatistik(statistik) {
            document.getElementById('stat-menunggu').textContent   = statistik.menunggu;
            document.getElementById('stat-dipanggil').textContent  = statistik.dipanggil;
            document.getElementById('stat-dilayani').textContent   = statistik.dilayani;
            document.getElementById('stat-selesai').textContent    = statistik.selesai;
            document.getElementById('stat-dilewati').textContent   = statistik.dilewati;
            document.getElementById('stat-dibatalkan').textContent = statistik.dibatalkan;
            document.getElementById('stat-total').textContent      = statistik.total;
        }

        // Update Card Dipanggil
        function updateCardDipanggil(antrian) {
            const card = document.getElementById('card-dipanggil');
            if (antrian) {
                card.innerHTML = `
                    <div class="text-center py-4">
                        <p class="text-4xl font-bold text-orange-600">${antrian.nomor_antrian}</p>
                        <p class="text-sm text-gray-600 mt-2">${antrian.nama_pengunjung}</p>
                        <div class="flex gap-2 mt-4 justify-center">
                            <form method="POST" action="${CALL_URL}/${antrian.id}/service">
                                <input type="hidden" name="_token" value="${CSRF_TOKEN}">
                                <input type="hidden" name="_method" value="PATCH">
                                <button class="bg-blue-600 hover:bg-blue-700 text-white text-xs font-medium px-3 py-1.5 rounded-lg transition">Layani</button>
                            </form>
                            <form method="POST" action="${CALL_URL}/${antrian.id}/skip">
                                <input type="hidden" name="_token" value="${CSRF_TOKEN}">
                                <input type="hidden" name="_method" value="PATCH">
                                <button class="bg-gray-100 hover:bg-gray-200 text-gray-700 text-xs font-medium px-3 py-1.5 rounded-lg transition">Lewati</button>
                            </form>
                            <form method="POST" action="${CALL_URL}/${antrian.id}/canceled">
                                <input type="hidden" name="_token" value="${CSRF_TOKEN}">
                                <input type="hidden" name="_method" value="PATCH">
                                <button class="bg-red-100 hover:bg-red-200 text-red-700 text-xs font-medium px-3 py-1.5 rounded-lg transition">Batalkan</button>
                            </form>
                        </div>
                    </div>`;
            } else {
                card.innerHTML = `<p class="text-center text-gray-400 text-sm py-6">Tidak ada antrian yang dipanggil</p>`;
            }
        }

        // Update Card Dilayani
        function updateCardDilayani(antrian) {
            const card = document.getElementById('card-dilayani');
            if (antrian) {
                card.innerHTML = `
                    <div class="text-center py-4">
                        <p class="text-4xl font-bold text-blue-600">${antrian.nomor_antrian}</p>
                        <p class="text-sm text-gray-600 mt-2">${antrian.nama_pengunjung}</p>
                        <form method="POST" action="${CALL_URL}/${antrian.id}/finish" class="mt-4">
                            <input type="hidden" name="_token" value="${CSRF_TOKEN}">
                            <input type="hidden" name="_method" value="PATCH">
                            <button class="bg-green-600 hover:bg-green-700 text-white text-xs font-medium px-4 py-1.5 rounded-lg transition">Selesaikan</button>
                        </form>
                    </div>`;
            } else {
                card.innerHTML = `<p class="text-center text-gray-400 text-sm py-6">Tidak ada antrian yang dilayani</p>`;
            }
        }

        // Update Card Berikutnya
        function updateCardBerikutnya(antrians) {
            const card    = document.getElementById('card-berikutnya');
            const pertama = antrians[0];
            if (pertama) {
                card.innerHTML = `
                    <div class="text-center py-4">
                        <p class="text-4xl font-bold text-gray-800">${pertama.nomor_antrian}</p>
                        <p class="text-sm text-gray-600 mt-2">${pertama.nama_pengunjung}</p>
                        <form method="POST" action="${CALL_URL}/${pertama.id}/call" class="mt-4">
                            <input type="hidden" name="_token" value="${CSRF_TOKEN}">
                            <input type="hidden" name="_method" value="PATCH">
                            <button class="bg-orange-500 hover:bg-orange-600 text-white text-xs font-medium px-4 py-1.5 rounded-lg transition">Panggil</button>
                        </form>
                    </div>`;
            } else {
                card.innerHTML = `<p class="text-center text-gray-400 text-sm py-6">Tidak ada antrian menunggu</p>`;
            }
        }

        // Update Tabel Antrian
        function updateTabel(antrians) {
            const tbody  = document.getElementById('tabel-antrian');
            const jumlah = document.getElementById('jumlah-antrian');

            jumlah.textContent = antrians.length + ' antrian';

            if (antrians.length === 0) {
                tbody.innerHTML = `
                    <tr>
                        <td colspan="5" class="px-5 py-8 text-center text-gray-400">Tidak ada antrian yang menunggu.</td>
                    </tr>`;
                return;
            }

            tbody.innerHTML = antrians.map(antrian => `
                <tr class="hover:bg-gray-50 transition">
                    <td class="px-5 py-3 font-semibold text-gray-800">${antrian.nomor_antrian}</td>
                    <td class="px-5 py-3 text-gray-700">${antrian.nama_pengunjung}</td>
                    <td class="px-5 py-3 text-gray-600">${antrian.no_whatsapp_pengunjung}</td>
                    <td class="px-5 py-3">
                        ${antrian.status === 'Dilewati'
                            ? '<span class="bg-gray-100 text-gray-600 text-xs px-2 py-0.5 rounded-full">Dilewati</span>'
                            : '<span class="bg-yellow-100 text-yellow-700 text-xs px-2 py-0.5 rounded-full">Menunggu</span>'
                        }
                    </td>
                    <td class="px-5 py-3">
                        <div class="flex items-center gap-2">
                            <form method="POST" action="${CALL_URL}/${antrian.id}/call">
                                <input type="hidden" name="_token" value="${CSRF_TOKEN}">
                                <input type="hidden" name="_method" value="PATCH">
                                <button class="text-xs bg-orange-100 text-orange-700 hover:bg-orange-200 px-2 py-1 rounded-lg transition">Panggil</button>
                            </form>
                            <form method="POST" action="${CALL_URL}/${antrian.id}"
                                onsubmit="return confirm('Hapus antrian ini?')">
                                <input type="hidden" name="_token" value="${CSRF_TOKEN}">
                                <input type="hidden" name="_method" value="DELETE">
                                <button class="text-xs bg-red-100 text-red-700 hover:bg-red-200 px-2 py-1 rounded-lg transition">Hapus</button>
                            </form>
                        </div>
                    </td>
                </tr>`
            ).join('');
        }

        // Update Indikator Koneksi
        function setIndikator(online) {
            const dot    = document.getElementById('polling-indicator');
            const status = document.getElementById('polling-status');
            if (online) {
                dot.className      = 'w-2 h-2 bg-green-500 rounded-full animate-pulse';
                status.textContent = 'Live';
            } else {
                dot.className      = 'w-2 h-2 bg-red-500 rounded-full';
                status.textContent = 'Offline';
            }
        }

        // Fetch Data dari Server
        function fetchData() {
            fetch(DATA_URL, {
                headers: {
                    'X-Requested-With': 'XMLHttpRequest',
                    'Accept': 'application/json',
                }
            })
            .then(res => {
                if (!res.ok) throw new Error('Response tidak OK');
                return res.json();
            })
            .then(data => {
                setIndikator(true);
                updateStatistik(data.statistik);
                updateCardDipanggil(data.antrian_dipanggil);
                updateCardDilayani(data.antrian_saat_ini);
                updateCardBerikutnya(data.antrians);
                updateTabel(data.antrians);
            })
            .catch(() => {
                setIndikator(false);
            });
        }

        // Jalankan polling setiap 5 detik
        setInterval(fetchData, INTERVAL_MS);
    </script>

</x-layouts-petugas>