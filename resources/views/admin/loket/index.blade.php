<x-layouts-admin title="Kelola Loket">

    {{-- Header + Tombol Tambah --}}
    <div class="flex items-center justify-between mb-5">
        <p class="text-sm text-gray-500">Daftar semua loket yang terdaftar di sistem.</p>
        <a href="{{ route('admin.loket.create') }}"
        class="bg-blue-600 hover:bg-blue-700 text-white text-sm font-medium px-4 py-2 rounded-lg transition">
            + Tambah Loket
        </a>
    </div>

    {{-- Tabel Loket --}}
    <div class="bg-white rounded-xl shadow-sm overflow-hidden">
        <table class="w-full text-sm">
            <thead class="bg-gray-50 border-b border-gray-200">
                <tr>
                    <th class="text-left px-5 py-3 text-gray-500 font-medium">Kode</th>
                    <th class="text-left px-5 py-3 text-gray-500 font-medium">Nama Loket</th>
                    <th class="text-left px-5 py-3 text-gray-500 font-medium">Jam Layanan</th>
                    <th class="text-left px-5 py-3 text-gray-500 font-medium">Kuota</th>
                    <th class="text-left px-5 py-3 text-gray-500 font-medium">Petugas</th>
                    <th class="text-left px-5 py-3 text-gray-500 font-medium">Status Loket</th>
                    <th class="text-left px-5 py-3 text-gray-500 font-medium">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @forelse($lokets as $loket)
                    <tr class="hover:bg-gray-50 transition">
                        <td class="px-5 py-4">
                            <span class="w-8 h-8 bg-gray-800 text-white rounded-lg flex items-center justify-center font-bold text-xs">
                                {{ $loket->kode_loket }}
                            </span>
                        </td>
                        <td class="px-5 py-4">
                            <p class="font-medium text-gray-800">{{ $loket->nama_loket }}</p>
                            @if($loket->deskripsi)
                                <p class="text-xs text-gray-400 mt-0.5">{{ $loket->deskripsi }}</p>
                            @endif
                        </td>
                        <td class="px-5 py-4 text-gray-600">
                            {{ \Carbon\Carbon::parse($loket->layanan_buka)->format('H:i') }} - {{ \Carbon\Carbon::parse($loket->layanan_tutup)->format('H:i') }}
                        </td>
                        <td class="px-5 py-4 text-gray-600">
                            {{ $loket->kuota_layanan }} orang
                        </td>
                        <td class="px-5 py-4">
                            @forelse($loket->petugas ?? [] as $p)
                                <span class="inline-block bg-blue-100 text-blue-700 text-xs px-2 py-0.5 rounded-full mb-1">
                                    {{ $p->name }}
                                </span>
                            @empty
                                <span class="text-xs text-gray-400">Belum ada petugas</span>
                            @endforelse
                        </td>
                        <td class="px-5 py-4">
                            @if($loket->status_loket)
                                <span class="bg-green-100 text-green-700 text-xs px-2 py-1 rounded-full font-medium">Aktif</span>
                            @else
                                <span class="bg-red-100 text-red-700 text-xs px-2 py-1 rounded-full font-medium">Nonaktif</span>
                            @endif
                        </td>
                        <td class="px-5 py-4">
                            <div class="flex items-center gap-2">
                                {{-- Edit --}}
                                <a href="{{ route('admin.loket.edit', $loket) }}"
                                class="text-xs bg-yellow-100 text-yellow-700 hover:bg-yellow-200 px-3 py-1.5 rounded-lg transition font-medium">
                                    Edit
                                </a>
                                {{-- Hapus --}}
                                <form method="POST" action="{{ route('admin.loket.destroy', $loket) }}"
                                    onsubmit="return confirm('Yakin ingin menghapus loket {{ $loket->nama_loket }}?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit"
                                            class="text-xs bg-red-100 text-red-700 hover:bg-red-200 px-3 py-1.5 rounded-lg transition font-medium">
                                        Hapus
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="px-5 py-10 text-center text-gray-400">
                            Belum ada loket yang terdaftar.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

</x-layouts-admin>