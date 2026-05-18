<?php

namespace App\Http\Controllers;

use App\Models\Loket;
use App\Models\Antrian;
use App\Events\AntrianDibuat;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class AntrianController extends Controller
{
    // Menampilkan Daftar Antrian Hari Ini
    public function index()
    {
        // Redirect ke dashboard jika sudah login
        if (Auth::check()) {
            return match(Auth::user()->role) {
                'admin'   => redirect()->route('admin.dashboard'),
                'petugas' => redirect()->route('loket.index'),
                default   => null,
            };
        }

        $today = Carbon::today()->toDateString();
        $lokets = Loket::all();

        $antrians = Antrian::with('loket')
            ->where('tanggal_antrian', $today)
            ->whereIn('status', ['Menunggu', 'Dilewati'])
            ->orderBy('urutan_antrian', 'asc')
            ->get()
            ->groupBy('id_loket');

        $antrianSaatIni = Antrian::with('loket')
            ->where('tanggal_antrian', $today)
            ->where('status', 'Dilayani')
            ->get()
            ->keyBy('id_loket');

        return view('publik.index', compact('lokets', 'antrians', 'antrianSaatIni'));
    }

    // Mendaftar dan Menyimpan Antrian Baru yang Diambil Publik
    public function store(Request $request)
    {
        $request->validate([
            'id_loket'               => 'required|exists:lokets,id',
            'nama_pengunjung'        => 'required|string|max:255',
            'no_whatsapp_pengunjung' => 'required|string|max:12',
            ],[
            'id_loket.required'               => 'Silakan pilih loket tujuan.',
            'nama_pengunjung.required'        => 'Nama lengkap wajib diisi.',
            'no_whatsapp_pengunjung.required' => 'Nomor WhatsApp wajib diisi.',
        ]);

        $loket = Loket::findOrFail($request->id_loket);
        $today = Carbon::today()->toDateString();

        // Cek Status Loket
        if (!$loket->is_buka) {
            $now = Carbon::now()->format('H:i:s');
            if (!$loket->status_loket) {
                return redirect()->back()->with('error', "Loket {$loket->nama_loket} sedang ditutup oleh Petugas.");
            }
            return redirect()->back()->with('error',
                "Loket hanya melayani antara " .
                substr($loket->layanan_buka, 0, 5) . " - " .
                substr($loket->layanan_tutup, 0, 5) . "."
            );
        }

        return DB::transaction(function () use ($request, $loket, $today) {
            $jumlahHariIni = Antrian::where('id_loket', $loket->id)
                ->where('tanggal_antrian', $today)
                ->lockForUpdate()
                ->count();

            // Cek Kuota Antrian per Loket
            if ($jumlahHariIni >= $loket->kuota_layanan) {
                return redirect()->back()->with('error', 'Kuota antrian hari sudah penuh.');
            }

            $urutan = $jumlahHariIni + 1;
            $nomorAntrian = strtoupper($loket->kode_loket) . '-' . str_pad($urutan, 3, '0', STR_PAD_LEFT);

            $antrian = Antrian::create([
                'id_loket'               => $loket->id,
                'nama_pengunjung'        => $request->nama_pengunjung,
                'no_whatsapp_pengunjung' => $request->no_whatsapp_pengunjung,
                'nomor_antrian'          => $nomorAntrian,
                'urutan_antrian'         => $urutan,
                'tanggal_antrian'        => $today,
                'status'                 => 'Menunggu',
                'waktu_registrasi'       => Carbon::now(),
            ]);

            // Fitur Notifikasi Antrian dibuat
            AntrianDibuat::dispatch($antrian);

            return redirect()->route('publik.index')->with('success', "Nomor antrian Anda: {$nomorAntrian}");
        });
    }

    // Tracking Status berdasarkan Nomor Antrian
    public function track(Request $request)
    {
        if (!$request->filled('nomor_antrian')) {
            return view('publik.track');
        }
        
        $request->validate([
            'nomor_antrian' => 'required|string',
        ]);

        $today = Carbon::today()->toDateString();
        $antrian = Antrian::with('loket')
            ->where('nomor_antrian', $request->nomor_antrian)
            ->whereDate('tanggal_antrian', $today)
            ->first();

        if (!$antrian) {
            return redirect()->back()->with('error', 'Nomor antrian tidak ditemukan.');
        }

        $antrianDidepan = Antrian::where('id_loket', $antrian->id_loket)
            ->whereDate('tanggal_antrian', $today)
            ->whereIn('status', ['Menunggu', 'Dilewati'])
            ->where('urutan_antrian', '<', $antrian->urutan_antrian)
            ->count();

        return view('publik.track', compact('antrian', 'antrianDidepan'));
    }

    public function monitor()
    {
        return view('publik.monitor');
    }

    // Menampilkan Data ke Monitor
    public function getMonitorData()
    {
        $today = Carbon::today()->toDateString();
        $lokets = Loket::all();

        $data = $lokets->map(function ($loket ) use ($today) {
            $antrianMenunggu = Antrian::where('id_loket', $loket->id)
                ->whereIn('status', ['Menunggu', 'Dilewati'])
                ->where('tanggal_antrian', $today)
                ->orderBy('urutan_antrian', 'asc')
                ->limit(5)
                ->get();

            $antrianDipanggil = Antrian::where('id_loket', $loket->id)
                ->where('tanggal_antrian', $today)
                ->where('status', 'Dipanggil')
                ->orderBy('waktu_dipanggil', 'desc')
                ->first();

            $antrianDilayani = Antrian::where('id_loket', $loket->id)
                ->where('tanggal_antrian', $today)
                ->where('status', 'Dilayani')
                ->first();

            return [
                'loket' => [
                    'id'            => $loket->id,
                    'nama_loket'    => $loket->nama_loket,
                    'kode_loket'    => $loket->kode_loket,
                    'layanan_buka'  => $loket->layanan_buka,
                    'layanan_tutup' => $loket->layanan_tutup,
                ],
                'antrian_menunggu'  => $antrianMenunggu,
                'antrian_dipanggil' => $antrianDipanggil,
                'antrian_dilayani'  => $antrianDilayani,
            ];
        });

        return response()->json([
            'timestamp' => Carbon::now()->toDateTimeString(),
            'lokets'    => $data,
        ]);
    }
}