<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Menunggu Penugasan</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-50 font-sans min-h-screen flex items-center justify-center">
    <div class="bg-white rounded-x1 shadow-sm p-8 max-w-md w-full text-center">

        <div class="w-16 h-16 bg-yellow-100 rounded-full flex items-center justify-center mx-auto mb-4">
            <svg class="w-8 h-8 text-yellow-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
            </svg>
        </div>

        <h1 class="text-xl font-bold text-gray-800 mb-2">Menunggu Penugasan</h1>
        <p class="text-sm text-gray-500 mb-2">
            Akun Anda belum ditugaskan ke Loket manapun.
        </p>
        <p class="text-sm text-gray-500 mb-6">
            Hubungi Admin untuk mendapatkan akses ke Loket.
        </p>

        <div class="bg-gray-50 rounded-lg p-3 mb-5 text-left">
            <p class="text-xs text-gray-400">Login sebagai</p>
            <p class="text-sm font-medium text-gray-700">{{ Auth::user()->name }}</p>
            <p class="text-xs text-gray-400">{{ Auth::user()->email }}</p>
        </div>

        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="w-full bg-red-600 hover:bg-red-700 text-white font-medium py-2.5 rounded-lg text-sm transition">
                Logout
            </button>
        </form>

    </div>
    
</body>
</html>