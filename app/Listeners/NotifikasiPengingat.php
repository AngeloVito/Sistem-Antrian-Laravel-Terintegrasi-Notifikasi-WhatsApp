<?php

namespace App\Listeners;

use App\Models\Antrian;
use App\Events\AntrianDilayani;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;
use Carbon\Carbon;

class NotifikasiPengingat
{
    use InteractsWithQueue;

    public function handle(AntrianDilayani $event): void
    {
        $antrian = $event->antrian;
        $today   = Carbon::today()->toDateString();

        // Ambil 3 Antrian Terdepan
        $antrianMenunggu = Antrian::with('loket')
            ->where('id_loket', $antrian->id_loket)
            ->where('tanggal_antrian', $today)
            ->where('status', 'Menunggu')
            ->orderBy('urutan_antrian', 'asc')
            ->take(3)
            ->get();

        foreach ($antrianMenunggu as $index => $next) {
            $pesan =
                "⏰ *Bersiap! Antrian Anda Hampir Tiba*\n\n" .
                "Nomor Antrian : *{$next->nomor_antrian}*\n" .
                "Loket         : {$next->loket->nama_loket}\n" .
                "Sisa antrian di depan Anda: *{$index}*\n\n" .
                "Harap segera menuju area tunggu loket.";

            $this->kirim($next->no_whatsapp_pengunjung, $pesan);
        }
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
            Log::error('WhatsApp KirimPengingat error: ' . $e->getMessage());
        }
    }
}