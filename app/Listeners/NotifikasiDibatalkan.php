<?php

namespace App\Listeners;

use App\Events\AntrianDibatalkan;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;

class NotifikasiDibatalkan
{
    use InteractsWithQueue;

    public function handle(AntrianDibatalkan $event): void
    {
        $antrian = $event->antrian->load('loket');

        $pesan =
            "❌ *Antrian Anda Dibatalkan*\n\n" .
            "Nomor Antrian : *{$antrian->nomor_antrian}*\n" .
            "Loket         : {$antrian->loket->nama_loket}\n\n" .
            "Antrian Anda dibatalkan karena tidak hadir.\n" .
            "_Silakan ambil nomor antrian baru jika masih membutuhkan layanan._";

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
            Log::error('WhatsApp KirimDibatalkan error: ' . $e->getMessage());
        }
    }
}