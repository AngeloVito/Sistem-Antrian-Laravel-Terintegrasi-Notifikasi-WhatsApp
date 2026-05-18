<x-layouts-admin title="Kelola Petugas">

    <div class="flex items-center justify-between mb-5">
        <p class="text-sm text-gray-500">Daftar semua akun petugas loket.</p>
        <a href="{{ route('admin.petugas.create') }}"
        class="bg-blue-600 hover:bg-blue-700 text-white text-sm font-medium px-4 py-2 rounded-lg transition">
            + Tambah Petugas
        </a>
    </div>

    <div class="bg-white rounded-xl shadow-sm overflow-hidden">
        <table class="w-full text-sm">
            <thead class="bg-gray-50 border-b border-gray-200">
                <tr>
                    <th class="text-center px-5 py-3 text-gray-500 font-medium">Nama</th>
                    <th class="text-center px-5 py-3 text-gray-500 font-medium">Email</th>
                    <th class="text-center px-5 py-3 text-gray-500 font-medium">Loket</th>
                    <th class="text-center px-5 py-3 text-gray-500 font-medium">Status Loket</th>
                    <th class="text-center px-5 py-3 text-gray-500 font-medium">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @forelse($petugas as $p)
                    <tr class="hover:bg-gray-50 transition">
                        <td class="px-5 py-4">
                            <div class="flex items-center gap-3">
                                <div class="w-8 h-8 bg-gray-200 rounded-full flex items-center justify-center text-gray-600 font-semibold text-xs">
                                    {{ strtoupper(substr($p->name, 0, 1)) }}
                                </div>
                                <span class="font-medium text-gray-800">{{ $p->name }}</span>
                            </div>
                        </td>
                        <td class="px-5 py-4 text-gray-600">{{ $p->email }}</td>
                        <td class="px-5 py-4">
                            @if($p->loket)
                                <span class="bg-blue-100 text-blue-700 text-xs px-2 py-1 rounded-full font-medium">
                                    {{ $p->loket->nama_loket }}
                                </span>
                            @else
                                <span class="text-xs text-gray-400">Belum ditugaskan</span>
                            @endif
                        </td>
                        <td class="px-5 py-4">
                            @if($p->loket)
                                @if($p->loket->status_loket)
                                    <span class="bg-green-100 text-green-700 text-xs px-2 py-1 rounded-full font-medium">Terhubung</span>
                                @else
                                    <span class="bg-red-100 text-red-700 text-xs px-2 py-1 rounded-full font-medium">Terputus</span>
                                @endif
                            @else
                                <span class="text-xs text-gray-600">—</span>
                            @endif
                        </td>
                        <td class="px-5 py-4">
                            <div class="flex items-center gap-2">
                                <a href="{{ route('admin.petugas.edit', $p) }}"
                                class="text-xs bg-yellow-100 text-yellow-700 hover:bg-yellow-200 px-3 py-1.5 rounded-lg transition font-medium">
                                    Edit
                                </a>
                                <form method="POST" action="{{ route('admin.petugas.destroy', $p) }}"
                                    onsubmit="return confirm('Yakin ingin menghapus akun {{ $p->name }}?')">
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
                        <td colspan="5" class="px-5 py-10 text-center text-gray-400">
                            Belum ada akun petugas yang terdaftar.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

</x-layouts-admin>