<?php

namespace App\Listeners;

use App\Models\Antrian;
use App\Events\AntrianSelesai;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;
use Carbon\Carbon;

class NotifikasiSelesai
{
    use InteractsWithQueue;

    public function handle(AntrianSelesai $event): void
    {
        $antrian = $event->antrian->load('loket');
        $today = Carbon::today()->toDateString();

        $pesan =
            "🎉 *Pelayanan Selesai*\n\n" .
            "Nomor Antrian : *{$antrian->nomor_antrian}*\n" .
            "Loket         : {$antrian->loket->nama_loket}\n\n" .
            "Terima kasih telah menggunakan layanan kami.\n" .
            "_Semoga pelayanan kami memuaskan._";

        $this->kirim($antrian->no_whatsapp_pengunjung, $pesan);

        // Pengingat ke 3 Antrian Berikutnya
        $antrianMenunggu = Antrian::with('loket')
            ->where('id_loket', $antrian->id_loket)
            ->where('tanggal_antrian', $today)
            ->where('status', 'Menunggu')
            ->orderBy('urutan_antrian', 'asc')
            ->take(3)
            ->get();

        foreach ($antrianMenunggu as $index => $next) {
            $pesanPengingat =
                "⏰ *Bersiap! Antrian Anda Hampir Tiba*\n\n" .
                "Nomor Antrian : *{$next->nomor_antrian}*\n" .
                "Loket         : {$next->loket->nama_loket}\n" .
                "Sisa antrian di depan Anda: *{$index}*\n\n" .
                "Harap segera menuju area tunggu loket.";

            $this->kirim($next->no_whatsapp_pengunjung, $pesanPengingat);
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
            Log::error('WhatsApp KirimSelesai error: ' . $e->getMessage());
        }
    }
}