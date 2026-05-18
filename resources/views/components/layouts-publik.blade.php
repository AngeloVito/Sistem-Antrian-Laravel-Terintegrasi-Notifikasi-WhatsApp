<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title ?? 'Antrian Online' }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-50 font-sans min-h-screen">

    {{-- Navbar --}}
    <nav class="bg-white shadow-sm border-b border-gray-200 sticky top-0 z-50">
        <div class="max-w-5xl mx-auto px-4 py-3 flex items-center justify-between">
            <a href="{{ route('publik.index') }}" class="flex items-center gap-2 font-semibold text-gray-800">
                <div class="w-7 h-7 bg-blue-600 rounded-lg flex items-center justify-center text-white text-xs font-bold">A</div>
                Antrian Online
            </a>
            <div class="flex items-center gap-7 text-sm">
                <a href="{{ route('publik.index') }}"
                class="{{ request()->routeIs('publik.index') ? 'text-blue-600 font-medium' : 'text-gray-500 hover:text-gray-800' }} transition">
                    Daftar Antrian
                </a>
                <a href="{{ route('antrian.track') }}"
                class="{{ request()->routeIs('antrian.track') ? 'text-blue-600 font-medium' : 'text-gray-500 hover:text-gray-800' }} transition">
                    Cek Status
                </a>
                <a href="{{ route('publik.monitor') }}"
                class="{{ request()->routeIs('publik.monitor') ? 'text-blue-600 font-medium' : 'text-gray-500 hover:text-gray-800' }} transition">
                    Monitor
                </a>
                @auth
                    {{-- Sudah login — tampilkan info & tombol ke dashboard --}}
                    <div class="flex items-center gap-3">
                        <span class="text-sm text-gray-600">
                            {{ Auth::user()->name }}
                            <span class="text-xs text-gray-400">({{ Auth::user()->role }})</span>
                        </span>

                        {{-- Tombol ke Dashboard sesuai role --}}
                        @if(Auth::user()->role === 'admin')
                            <a href="{{ route('admin.dashboard') }}"
                            class="bg-blue-600 hover:bg-blue-700 text-white text-xs font-medium px-3 py-1.5 rounded-lg transition">
                                Dashboard Admin
                            </a>
                        @elseif(Auth::user()->role === 'petugas')
                            <a href="{{ route('loket.index') }}"
                            class="bg-green-600 hover:bg-green-700 text-white text-xs font-medium px-3 py-1.5 rounded-lg transition">
                                Dashboard Loket
                            </a>
                        @endif

                        {{-- Logout --}}
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit"
                                    class="bg-red-100 hover:bg-red-200 text-red-700 text-xs font-medium px-3 py-1.5 rounded-lg transition">
                                Logout
                            </button>
                        </form>
                    </div>
                @else
                    {{-- Belum login — tampilkan tombol login --}}
                    <a href="{{ route('login') }}"
                    class="bg-blue-600 hover:bg-blue-700 text-white text-xs font-medium px-3 py-1.5 rounded-lg transition">
                        Login Petugas
                    </a>
                @endauth
            </div>
        </div>
    </nav>

    {{-- Flash Message --}}
    <div class="max-w-5xl mx-auto px-4 pt-4">
        @if(session('success'))
            <div class="bg-green-50 border border-green-200 text-green-800 rounded-lg px-4 py-3 text-sm mb-4 flex items-center gap-2">
                <svg class="w-4 h-4 text-green-500 shrink-0" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                </svg>
                {{ session('success') }}
            </div>
        @endif
        @if(session('error'))
            <div class="bg-red-50 border border-red-200 text-red-800 rounded-lg px-4 py-3 text-sm mb-4 flex items-center gap-2">
                <svg class="w-4 h-4 text-red-500 shrink-0" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"/>
                </svg>
                {{ session('error') }}
            </div>
        @endif
    </div>

    {{-- Konten --}}
    <main class="max-w-5xl mx-auto px-4 py-4 pb-10">
        {{ $slot }}
    </main>

</body>
</html>