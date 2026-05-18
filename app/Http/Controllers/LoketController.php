<?php

namespace App\Http\Controllers;

use App\Models\Loket;
use App\Models\Antrian;
use App\Events\AntrianDipanggil;
use App\Events\AntrianDilayani;
use App\Events\AntrianSelesai;
use App\Events\AntrianDilewati;
use App\Events\AntrianDibatalkan;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class LoketController extends Controller
{
    // Memastikan Bahwa Hanya Petugas yang Dapat Mengoperasikan Loket
    public static function middleware(): array
    {
        return['petugas'];
    }

    // Function untuk Button Status Aktif/Nonaktif
    public function toggleStatus()
    {
        $user = Auth::user();
        $loket = Loket::findOrFail($user->id_loket);

        $loket->status_loket = !$loket->status_loket;
        $loket->save();

        $status = $loket->status_loket ? 'dibuka' : 'ditutup';

        return redirect()->back()->with('success', "Loket {$loket->nama_loket} berhasil {$status}.");
    }

    public function index()
    {
        $user  = Auth::user();
        $today = Carbon::today()->toDateString();

        $loket = Loket::findOrFail($user->id_loket);

        // Antrian di Loket Petugas
        $antrians = Antrian::with('loket')
            ->where('id_loket', $user->id_loket)
            ->where('tanggal_antrian', $today)
            ->whereIn('status', ['Menunggu', 'Dilewati'])
            ->orderBy('urutan_antrian', 'asc')
            ->get();

        // Antrian yang Sedang Dilayani per Loket
        $antrianSaatIni = Antrian::with('loket')
            ->where('id_loket', $user->id_loket)
            ->where('tanggal_antrian', $today)
            ->where('status', 'Dilayani')
            ->first();

        // Antrian yang Sedang di Panggil per Loket
        $antrianDipanggil = Antrian::with('loket')
            ->where('id_loket', $user->id_loket)
            ->where('tanggal_antrian', $today)
            ->where('status', 'Dipanggil')
            ->orderBy('waktu_dipanggil', 'desc')
            ->first();

        // Statistik Antrian Harian per Loket
        $statistik = [
            'menunggu'    => Antrian::where('id_loket', $user->id_loket)->where('tanggal_antrian', $today)->where('status', 'Menunggu')->count(),
            'dipanggil'   => Antrian::where('id_loket', $user->id_loket)->where('tanggal_antrian', $today)->where('status', 'Dipanggil')->count(),
            'dilayani'    => Antrian::where('id_loket', $user->id_loket)->where('tanggal_antrian', $today)->where('status', 'Dilayani')->count(),
            'selesai'     => Antrian::where('id_loket', $user->id_loket)->where('tanggal_antrian', $today)->where('status', 'Selesai')->count(),
            'dilewati'    => Antrian::where('id_loket', $user->id_loket)->where('tanggal_antrian', $today)->where('status', 'Dilewati')->count(),
            'dibatalkan'  => Antrian::where('id_loket', $user->id_loket)->where('tanggal_antrian', $today)->where('status', 'Dibatalkan')->count(),
            'total'       => Antrian::where('id_loket', $user->id_loket)->where('tanggal_antrian', $today)->count(),
        ];

        return view('petugas.dashboard', compact('loket', 'antrians', 'antrianSaatIni', 'antrianDipanggil', 'statistik'));
    }

    public function getData()
    {
        $user  = Auth::user();
        $today = Carbon::today()->toDateString();

        // Antrian di Loket Petugas
        $antrians = Antrian::where('id_loket', $user->id_loket)
            ->where('tanggal_antrian', $today)
            ->whereIn('status', ['Menunggu', 'Dilewati'])
            ->orderBy('urutan_antrian', 'asc')
            ->get();

        // Antrian yang Sedang Dilayani per Loket
        $antrianSaatIni = Antrian::where('id_loket', $user->id_loket)
            ->where('tanggal_antrian', $today)
            ->where('status', 'Dilayani')
            ->first();

        // Antrian yang Sedang di Panggil per Loket
        $antrianDipanggil = Antrian::where('id_loket', $user->id_loket)
            ->where('tanggal_antrian', $today)
            ->where('status', 'Dipanggil')
            ->orderBy('waktu_dipanggil', 'desc')
            ->first();

        // Statistik Antrian Harian per Loket
        $statistik = [
            'menunggu'    => Antrian::where('id_loket', $user->id_loket)->where('tanggal_antrian', $today)->where('status', 'Menunggu')->count(),
            'dipanggil'   => Antrian::where('id_loket', $user->id_loket)->where('tanggal_antrian', $today)->where('status', 'Dipanggil')->count(),
            'dilayani'    => Antrian::where('id_loket', $user->id_loket)->where('tanggal_antrian', $today)->where('status', 'Dilayani')->count(),
            'selesai'     => Antrian::where('id_loket', $user->id_loket)->where('tanggal_antrian', $today)->where('status', 'Selesai')->count(),
            'dilewati'    => Antrian::where('id_loket', $user->id_loket)->where('tanggal_antrian', $today)->where('status', 'Dilewati')->count(),
            'dibatalkan'  => Antrian::where('id_loket', $user->id_loket)->where('tanggal_antrian', $today)->where('status', 'Dibatalkan')->count(),
            'total'       => Antrian::where('id_loket', $user->id_loket)->where('tanggal_antrian', $today)->count(),
        ];

        return response()->json([
            'antrians'          => $antrians,
            'antrian_saat_ini'  => $antrianSaatIni,
            'antrian_dipanggil' => $antrianDipanggil,
            'statistik'         => $statistik,
        ]);
    }

    // Mengupdate Status Antrian Menjadi 'Dipanggil' dan Menyiarkan Event (Pusher).
    public function call(Antrian $antrian)
    {
        $this->authorize('call', $antrian);

        if (!in_array($antrian->status, ['Menunggu', 'Dilewati'])) {
            return redirect()->back()->with('error', 'Antrian tidak dapat dipanggil.');
        }

        $antrian->status = 'Dipanggil';
        $antrian->waktu_dipanggil = now();
        $antrian->save();

        // Broadcast ke Layar Monitor + Notifikasi Whatsapp
        AntrianDipanggil::dispatch($antrian);

        return redirect()->back()->with('success', "Antrian {$antrian->nomor_antrian} berhasil dipanggil.");
    }

    // Mengubah Status Antrian menjadi 'Dilayani' setelah 'Dipanggil'
    public function service(Antrian $antrian)
    {
        $this->authorize('service', $antrian);

        if ($antrian->status !== 'Dipanggil') {
            return redirect()->back()->with('error', 'Antrian harus berstatus dipanggil terlebih dahulu.');
        }

        $antrian->status = 'Dilayani';
        $antrian->waktu_dilayani = now();
        $antrian->save();

        // Kirim Notifikasi + Pengingat ke Antrian Selanjutnya
        AntrianDilayani::dispatch($antrian);

        return redirect()->back()->with('success', "Antrian {$antrian->nomor_antrian} sedang dilayani.");
    }

    // Mengupdate Status Antrian Menjadi 'Selesai'
    public function finish(Antrian $antrian)
    {
        $this->authorize('finish', $antrian);

        if ($antrian->status !== 'Dilayani') {
            return redirect()->back()->with('error', 'Antrian harus berstatus dilayani sebelum diselesaikan.');
        }

        $antrian->status = 'Selesai';
        $antrian->waktu_selesai = now();
        $antrian->save();

        // Kirim Notifikasi + Pengingat ke Antrian Selanjutnya
        AntrianSelesai::dispatch($antrian);

        return redirect()->back()->with('success', "Antrian {$antrian->nomor_antrian} berhasil diselesaikan.");
    }

    // Melewati Antrian Jika Tidak Hadir di Loket
    public function skip(Antrian $antrian)
    {
        $this->authorize('skip', $antrian);

        if (!in_array($antrian->status, ['Menunggu', 'Dipanggil'])) {
            return redirect()->back()->with('error', "Antrian dengan status '{$antrian->status}' tidak dapat dilewati.");
        }

        DB::transaction(function () use ($antrian) {
            // Mengambil Urutan Terbesar dari Loket yang Sama
            $urutan_terakhir = Antrian::where('id_loket', $antrian->id_loket)
                ->where('tanggal_antrian', $antrian->tanggal_antrian)
                ->lockForUpdate()
                ->max('urutan_antrian');

            // Pindahkan ke belakang antrian
            $antrian->status          = 'Dilewati';
            $antrian->urutan_antrian  = $urutan_terakhir + 1;
            $antrian->save();
        });

        // Kirim Notifikasi
        AntrianDilewati::dispatch($antrian);

        return redirect()->back()->with('success', "Antrian {$antrian->nomor_antrian} dilewati dan dipindah ke belakang antrian.");
    }

    // Membatalkan Antrian Jika Tidak Hadir Setelah di Panggil Kedua Kalinya
    public function canceled(Antrian $antrian)
    {
        $this->authorize('canceled', $antrian);

        // Cek Status Sebelum Dibatalkan
        if (!in_array($antrian->status, ['Dilewati', 'Dipanggil'])) {
            return redirect()->back()->with('error', "Antrian hanya dapat dibatalkan jika berstatus 'Dilewati' atau 'Dipanggil'.");
        }

        $antrian->status = 'Dibatalkan';
        $antrian->save();

        // Kirim Notifikasi
        AntrianDibatalkan::dispatch($antrian);

        return redirect()->back()->with('success', "Antrian {$antrian->nomor_antrian} telah dibatalkan.");
    }

    // Menghapus Antrian
    public function destroy(Antrian $antrian)
    {
        $this->authorize('delete', $antrian);

        $antrian->delete();

        return redirect()->back()->with('success', 'Antrian berhasil dihapus.');
    }
}