<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Akses Ditolak</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-50 font-sans min-h-screen flex items-center justify-center">
    
    <div class="bg-white rounded-x1 shadow-sm p-8 max-w-md w-full text-center">
        
        <div class="w-16 h-16 bg-red-100 rounded-full flex items-center justify-center mx-auto mb-4">
            <svg class="w-8 h-8 text-red-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M12 9v2m0 4h.01M10.29 3.86L1.82 18a2 2 0 001.71 3h16.94a2 2 0 001.71-3L13.71 3.86a2 2 0 00-3.42 0z"/>
            </svg>
        </div>

        <h1 class="text-x1 font-bold text-gray-800 mb-2">Akses Ditolak</h1>
        <p class="text-sm text-gray-500 mb-6">{{ $exception->getMessage() }}</p>

        @auth
            {{-- Tampilkan Info User yang Login --}}
            <div class="bg-gray-50 rounded-lg p-3 mb-5 text-left">
                <p class="text-xs text-gray-400">Login sebagai</p>
                <p class="text-sm font-medium text-gray-700">{{ Auth::user()->name }}</p>
                <p class="text-xs text-gray-400">{{ Auth::user()->email }}</p>
            </div>

            {{-- Tombol Logout --}}
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="w-full bg-red-600 hover:bg-red-700 text-white font-medium py-2.5 rounded-lg text-sm transition">
                    Logout dari Akun Ini</button>
            </form>
        @endauth

        <a href="{{ route('publik.index') }}"
            class="block mt-3 text-sm text-gray-500 hover:text-gray-700 transition">
            ← Kembali ke Halaman Utama
        </a>

    </div>
</body>
</html>