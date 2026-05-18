<?php

namespace App\Listeners;

use App\Events\AntrianDipanggil;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;

class NotifikasiDipanggil
{
    use InteractsWithQueue;

    public function handle(AntrianDipanggil $event): void
    {
        $antrian = $event->antrian->load('loket');

        $pesan =
            "🔔 *Nomor Antrian Anda Dipanggil!*\n\n" .
            "Nomor Antrian : *{$antrian->nomor_antrian}*\n" .
            "Loket         : {$antrian->loket->nama_loket}\n\n" .
            "Segera menuju loket.\n" .
            "_Jika tidak hadir, antrian Anda akan dilewati._";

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
            Log::error('WhatsApp KirimDipanggil error: ' . $e->getMessage());
        }
    }
}