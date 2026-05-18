<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Monitor Antrian</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-900 text-white font-sans min-h-screen flex flex-col">

    {{-- Header Monitor --}}
    <header class="bg-gray-800 px-8 py-4 flex items-center justify-between border-b border-gray-700">
        <div class="flex items-center gap-3">
            <div class="w-8 h-8 bg-blue-500 rounded-lg flex items-center justify-center font-bold text-sm">A</div>
            <h1 class="text-lg font-semibold">Monitor Antrian</h1>
        </div>
        <div class="flex items-center gap-3">
            <span id="clock" class="text-gray-400 text-sm font-mono"></span>
            <span id="conn-status" class="text-xs bg-green-500 text-white px-2 py-0.5 rounded-full">Live</span>
        </div>
    </header>

    {{-- Grid 3 Loket --}}
    <main class="flex-1 p-6">
        <div id="monitor-container" class="grid grid-cols-3 gap-5 h-full">
            {{-- Diisi oleh JavaScript --}}
            <div class="col-span-3 flex items-center justify-center text-gray-500">
                <p>Memuat data antrian...</p>
            </div>
        </div>
    </main>

    {{-- Timestamp --}}
    <footer class="bg-gray-800 px-8 py-2 border-t border-gray-700 text-xs text-gray-500 flex justify-between">
        <span>Sistem Antrian Online</span>
        <span id="last-update">—</span>
    </footer>

    <script>
        // ── Jam Digital ──────────────────────────────────────
        function updateClock() {
            const now = new Date();
            document.getElementById('clock').textContent =
                now.toLocaleTimeString('id-ID', { hour: '2-digit', minute: '2-digit', second: '2-digit' });
        }
        setInterval(updateClock, 1000);
        updateClock();

        // ── Warna Badge Status ───────────────────────────────
        function statusBadge(status) {
            const map = {
                'Menunggu':   'bg-yellow-500',
                'Dipanggil':  'bg-orange-500',
                'Dilayani':   'bg-blue-500',
                'Selesai':    'bg-green-500',
                'Dilewati':   'bg-gray-500',
                'Dibatalkan': 'bg-red-500',
            };
            return map[status] || 'bg-gray-500';
        }

        // ── Render Data Monitor ──────────────────────────────
        function renderMonitor(data) {
            const container = document.getElementById('monitor-container');

            if (!data.lokets || data.lokets.length === 0) {
                container.innerHTML = `
                    <div class="col-span-3 flex items-center justify-center text-gray-500">
                        <p>Tidak ada loket aktif saat ini.</p>
                    </div>`;
                return;
            }

            container.innerHTML = data.lokets.map(item => {
                const loket    = item.loket;
                const menunggu  = item.antrian_menunggu;
                const dipanggil = item.antrian_dipanggil;
                const dilayani  = item.antrian_dilayani;

                return `
                <div class="bg-gray-800 rounded-2xl flex flex-col overflow-hidden border border-gray-700">

                    {{-- Header Loket --}}
                    <div class="bg-gray-700 px-5 py-3 flex items-center justify-between">
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 bg-white text-gray-900 rounded-xl flex items-center justify-center font-bold text-lg">
                                ${loket.kode_loket}
                            </div>
                            <div>
                                <p class="font-semibold text-white">${loket.nama_loket}</p>
                                <p class="text-xs text-gray-400">${loket.layanan_buka} - ${loket.layanan_tutup}</p>
                            </div>
                        </div>
                    </div>

                    <div class="flex-1 p-5 space-y-4">

                        {{-- Antrian Menunggu --}}
                        <div>
                            <p class="text-xs text-gray-400 mb-2">Antrian Menunggu</p>
                            ${menunggu && menunggu.length > 0
                                ? `<div class="flex flex-wrap gap-2">
                                    ${menunggu.map(a => `
                                        <span class="bg-gray-700 text-gray-200 text-sm font-semibold px-3 py-1.5 rounded-lg">
                                            ${a.nomor_antrian}
                                        </span>`).join('')}
                                </div>`
                                : `<p class="text-sm text-gray-600">Tidak ada antrian menunggu</p>`
                            }
                        </div>

                        {{-- Sedang Dipanggil --}}
                        <div class="bg-orange-900/40 rounded-xl p-4 text-center border border-orange-700/50">
                            <p class="text-xs text-orange-300 mb-1">Sedang Dipanggil</p>
                            ${dipanggil
                                ? `<p class="text-5xl font-bold text-orange-400">${dipanggil.nomor_antrian}</p>
                                <p class="text-sm text-orange-300/70 mt-1">${dipanggil.nama_pengunjung}</p>`
                                : `<p class="text-2xl font-bold text-gray-600">—</p>`
                            }
                        </div>

                        {{-- Sedang Dilayani --}}
                        <div class="bg-blue-900/40 rounded-xl p-3 text-center border border-blue-700/50">
                            <p class="text-xs text-blue-300 mb-1">Sedang Dilayani</p>
                            ${dilayani
                                ? `<p class="text-2xl font-bold text-blue-400">${dilayani.nomor_antrian}</p>`
                                : `<p class="text-lg font-bold text-gray-600">—</p>`
                            }
                        </div>

                    </div>
                </div>`;
            }).join('');

            // Update timestamp
            document.getElementById('last-update').textContent =
                'Diperbarui: ' + new Date(data.timestamp).toLocaleTimeString('id-ID');
        }

        // ── Ambil Data dari API ──────────────────────────────
        function fetchMonitorData() {
            fetch('{{ route("antrian.monitor.data") }}')
                .then(res => res.json())
                .then(data => {
                    renderMonitor(data);
                    document.getElementById('conn-status').textContent = 'Live';
                    document.getElementById('conn-status').className = 'text-xs bg-green-500 text-white px-2 py-0.5 rounded-full';
                })
                .catch(() => {
                    document.getElementById('conn-status').textContent = 'Offline';
                    document.getElementById('conn-status').className = 'text-xs bg-red-500 text-white px-2 py-0.5 rounded-full';
                });
        }

        // Ambil data saat halaman dibuka & ulangi setiap 5 detik
        fetchMonitorData();
        setInterval(fetchMonitorData, 5000);
    </script>

</body>
</html>