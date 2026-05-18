<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class PetugasMiddleware
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        // Cek Apakah sudah Login
        if (!$user) {
            abort(401, 'Silahkan Login terlebih dahulu.');
        }

        // Cek Apakah Role = Petugas
        if ($user->role !== 'petugas') {
            abort(403, 'Hanya Petugas Loket yang dapat mengoperasikan antiran');
        }

        // Cek Apakah Petugas terhubung ke Loket
        if (is_null($user->id_loket)) {
            // Redirect ke Halaman Abort
            return redirect()->route('petugas.unassigned');
        }

        return $next($request);
    }
}