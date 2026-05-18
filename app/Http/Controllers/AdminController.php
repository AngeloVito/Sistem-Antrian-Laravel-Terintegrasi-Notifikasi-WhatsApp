<?php

namespace App\Http\Controllers;

use App\Models\Loket;
use App\Models\Antrian;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Carbon\Carbon;

class AdminController extends Controller
{
    public static function middleware(): array
    {
        return['admin'];
    }

    // Menampilkan Dasboard Admin yang berisi Statistik Antrian Semua Loket
    public function index()
    {
        $today = Carbon::today()->toDateString();
        $lokets = Loket::all();

        // Tampilkan Statistik Antrian dari Semua Loket
        $lokets->each(function ($loket) use ($today) {
            $base = Antrian::where('id_loket', $loket->id)
                ->where('tanggal_antrian', $today);

            $loket->statistik = [
                'menunggu'   => (clone $base)->where('status', 'Menunggu')->count(),
                'dipanggil'  => (clone $base)->where('status', 'Dipanggil')->count(),
                'dilayani'   => (clone $base)->where('status', 'Dilayani')->count(),
                'selesai'    => (clone $base)->where('status', 'Selesai')->count(),
                'dilewati'   => (clone $base)->where('status', 'Dilewati')->count(),
                'dibatalkan' => (clone $base)->where('status', 'Dibatalkan')->count(),
                'total'      => (clone $base)->count(),
            ];
        });

        // Total Antrian dari Semua Loket per Hari Ini
        $totalHariIni = Antrian::whereDate('tanggal_antrian', $today)->count();
        $totalSelesai = Antrian::whereDate('tanggal_antrian', $today)->where('status', 'Selesai')->count();

        return view('admin.dashboard', compact('lokets', 'totalHariIni', 'totalSelesai'));
    }

    // CRUD - LOKET
    // Menampilkan Petugas yang Berada di Loketnya
    public function loketIndex()
    {
        $lokets = Loket::all();

        $lokets->each(function($loket) {
            $loket->petugas = User::where('id_loket', $loket->id)
                ->where('role', 'petugas')
                ->get();
        });

        return view('admin.loket.index', compact('lokets'));
    }

    public function loketCreate()
    {
        return view('admin.loket.create');
    }

    public function loketStore(Request $request)
    {
        $request->validate([
            'nama_loket'    => 'required|string|max:255',
            'kode_loket'    => 'required|string|size:1|alpha|unique:lokets,kode_loket',
            'deskripsi'     => 'nullable|string',
            'status_loket'  => 'boolean',
            'kuota_layanan' => 'required|integer|min:1',
            'layanan_buka'  => 'required|date_format:H:i',
            'layanan_tutup' => 'required|date_format:H:i|after:layanan_buka',
        ]);

        Loket::create([
            'nama_loket'    => $request->nama_loket,
            'kode_loket'    => strtoupper($request->kode_loket),
            'deskripsi'     => $request->deskripsi,
            'status_loket'  => $request->boolean('status_loket', true),
            'kuota_layanan' => $request->kuota_layanan,
            'layanan_buka'  => $request->layanan_buka,
            'layanan_tutup' => $request->layanan_tutup,
        ]);

        return redirect()->route('admin.loket.index')->with('success', "Loket {$request->nama_loket} berhasil ditambahkan.");
    }

    public function loketEdit(Loket $loket)
    {
        // Petugas yang Sudah di Tugaskan di Loket Ini
        $petugas = User::where('id_loket', $loket->id)
            ->where('role', 'petugas')
            ->get();

        // Petugas yang Belum di Tugaskan ke Loket Manapun
        $petugasTersedia = User::where('role', 'petugas')
            ->whereNull('id_loket')
            ->get();

        return view('admin.loket.edit', compact('loket', 'petugas', 'petugasTersedia'));
    }

    public function loketUpdate(Request $request, Loket $loket)
    {
        $request->validate([
            'nama_loket'    => 'required|string|max:255',
            'kode_loket'    => 'required|string|size:1|alpha|unique:lokets,kode_loket,' . $loket->id,
            'deskripsi'     => 'nullable|string',
            'kuota_layanan' => 'required|integer|min:1',
            'layanan_buka'  => 'required|date_format:H:i',
            'layanan_tutup' => 'required|date_format:H:i|after:layanan_buka',
        ]);

        $loket->update([
            'nama_loket'    => $request->nama_loket,
            'kode_loket'    => strtoupper($request->kode_loket),
            'deskripsi'     => $request->deskripsi,
            'kuota_layanan' => $request->kuota_layanan,
            'layanan_buka'  => $request->layanan_buka,
            'layanan_tutup' => $request->layanan_tutup,
        ]);

        return redirect()->route('admin.loket.index')->with('success', "Loket {$loket->nama_loket} berhasil diperbarui.");
    }

    public function loketDestroy(Loket $loket)
    {
        // Cek Apakah Loket masih memiliki Antrian Sebelum di Hapus
        $antrianAktif = Antrian::where('id_loket', $loket->id)
            ->whereDate('tanggal_antrian', Carbon::today())
            ->whereIn('status', ['Menunggu', 'Dipanggil', 'Dilayani', 'Dilewati'])
            ->exists();

        if ($antrianAktif) {
            return redirect()->back()->with('error', "Loket {$loket->nama_loket} tidak dapat dihapus karena masih memiliki antrian aktif hari ini.");
        }

        // Lepas Petugas dari Loket Sebelum Loket di Hapus
        User::where('id_loket', $loket->id)
            ->where('role', 'petugas')
            ->update(['id_loket' => null]);

        $loket->delete();

        return redirect()->route('admin.loket.index')->with('success', "Loket {$loket->nama_loket} berhasil dihapus.");
    }

    // Menugaskan Petugas Baru ke Loket
    public function assignPetugas(Request $request, Loket $loket)
    {
        $request->validate([
            'user_id' => 'required|exists:users,id',
        ]);

        $petugas = User::where('id', $request->user_id)
            ->where('role', 'petugas')
            ->firstOrFail();

        $petugas->update(['id_loket' => $loket->id]);

        return redirect()->back()->with('success', "{$petugas->name} berhasil ditugaskan ke Loket {$loket->nama_loket}.");
    }

    // Melepaskan Petugas dari Loket
    public function unassignPetugas(Request $request, Loket $loket)
    {
        $request->validate([
            'user_id' => 'required|exists:users,id',
        ]);

        $petugas = User::where('id', $request->user_id)
            ->where('role', 'petugas')
            ->where('id_loket', $loket->id)
            ->firstOrFail();

        $petugas->update(['id_loket' => null]);

        return redirect()->back()->with('success', "{$petugas->name} berhasil dilepas dari Loket {$loket->nama_loket}.");
    }

    // CRUD - PETUGAS
    // Menampilkan Dasboard Admin yang berisi Data Petugas Loket
    public function petugasIndex()
    {
        // Menampilkan Petugas di Loket yang ditugaskan
        $petugas = User::where('role', 'petugas')
            ->with('loket')
            ->get();

        return view('admin.petugas.index', compact('petugas'));
    }

    public function petugasCreate()
    {
        $lokets = Loket::where('status_loket', true)->get();

        return view('admin.petugas.create', compact('lokets'));
    }

    public function petugasStore(Request $request)
    {
        $request->validate([
            'name'     => 'required|string|max:255',
            'email'    => 'required|email|unique:users,email',
            'password' => 'required|string|min:8|confirmed',
            'id_loket' => 'nullable|exists:lokets,id',
        ]);

        User::create([
            'name'     => $request->name,
            'email'    => $request->email,
            'password' => Hash::make($request->password),
            'role'     => 'petugas',
            'id_loket' => $request->id_loket,
        ]);

        return redirect()->route('admin.petugas.index')->with('success', "Akun petugas {$request->name} berhasil dibuat.");
    }

    public function petugasEdit(User $user)
    {
        if ($user->role !== 'petugas') {
            abort(403, 'Hanya akun petugas yang dapat diedit.');
        }

        $lokets = Loket::where('status_loket', true)->get();

        return view('admin.petugas.edit', compact('user', 'lokets'));
    }

    public function petugasUpdate(Request $request, User $user)
    {
        if ($user->role !== 'petugas') {
            abort(403, 'Hanya akun petugas yang dapat diubah.');
        }

        $request->validate([
            'name'     => 'required|string|max:255',
            'email'    => 'required|email|unique:users,email,' . $user->id,
            'password' => 'nullable|string|min:8|confirmed',
            'id_loket' => 'nullable|exists:lokets,id',
        ]);

        $user->update([
            'name'     => $request->name,
            'email'    => $request->email,
            'password' => $request->filled('password') ? Hash::make($request->password) : $user->password,
            'id_loket' => $request->id_loket,
        ]);

        return redirect()->route('admin.petugas.index')->with('success', "Akun petugas {$user->name} berhasil diupdate.");
    }

    public function petugasDestroy(User $user)
    {
        if ($user->role !== 'petugas') {
            abort(403, 'Hanya akun petugas yang dapat dihapus.');
        }

        $nama = $user->name;
        $user->delete();

        return redirect()->route('admin.petugas.index')->with('success', "Akun petugas {$nama} berhasil dihapus.");
    }
}