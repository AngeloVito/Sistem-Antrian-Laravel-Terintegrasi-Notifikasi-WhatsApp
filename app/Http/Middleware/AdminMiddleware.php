<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class AdminMiddleware
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        // Cek Apakah sudah Login
        if (!$user) {
            abort(401, 'Silahkan login terlebih dahulu.');
        }

        // Cek Apakah Role = Admin
        if ($user->role !== 'admin') {
            abort(403, 'Hanya Admin yang dapat mengakses halaman ini.');
        }

        return $next($request);
    }
}