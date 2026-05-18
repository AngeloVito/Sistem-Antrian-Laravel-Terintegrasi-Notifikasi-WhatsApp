<?php

namespace App\Listeners;

use App\Events\AntrianDilewati;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;

class NotifikasiDilewati
{ 
    use InteractsWithQueue;

    public function handle(AntrianDilewati $event): void
    {
        $antrian = $event->antrian->load('loket');

        $pesan =
            "⚠️ *Antrian Anda Dilewati*\n\n" .
            "Nomor Antrian : *{$antrian->nomor_antrian}*\n" .
            "Loket         : {$antrian->loket->nama_loket}\n" .
            "Urutan baru   : {$antrian->urutan_antrian}\n\n" .
            "Antrian Anda dipindah ke urutan paling belakang.\n" .
            "_Segera menuju loket agar tidak dilewati kembali._";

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
            Log::error('WhatsApp KirimDilewati error: ' . $e->getMessage());
        }
    }
}