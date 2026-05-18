<?php

namespace App\Listeners;

use App\Events\AntrianDibuat;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;

class KonfirmasiDaftar
{
    use InteractsWithQueue;

    public function handle(AntrianDibuat $event): void
    {
        $antrian = $event->antrian->load('loket');

        $pesan =
            "✅ *Antrian Berhasil Diambil*\n\n" .
            "Nomor Antrian : *{$antrian->nomor_antrian}*\n" .
            "Loket         : {$antrian->loket->nama_loket}\n" .
            "Urutan        : {$antrian->urutan_antrian}\n" .
            "Jam Layanan   : " . substr($antrian->loket->layanan_buka, 0, 5) .
            " - " . substr($antrian->loket->layanan_tutup, 0, 5) . "\n\n" .
            "Pantau status antrian Anda di:\n" .
            url('/antrian/track') . "?nomor_antrian={$antrian->nomor_antrian}\n\n" .
            "_Harap hadir saat nomor antrian Anda dipanggil._";

        $this->kirim($antrian->no_whatsapp_pengunjung, $pesan);
    }

    private function kirim(string $nomor, string $pesan): void
    {
        // Format Nomor Whatsapp
        if (str_starts_with($nomor, '0')) {
            $nomor = '62' . substr($nomor, 1);
        }

        try {
            Http::withHeaders([
                'Authorization' => env('FONNTE_TOKEN'),
            ])->post(env('FONNTE_URL', 'https://api.fonnte.com/send'), [
                'target'  => $nomor,
                'message' => $pesan,
            ]);
        } catch (\Exception $e) {
            Log::error('Whatsapp KirimKonfirmasi error: ' . $e->getMessage());
        }
    }
}