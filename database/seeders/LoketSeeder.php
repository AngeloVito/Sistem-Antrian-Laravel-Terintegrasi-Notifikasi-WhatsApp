<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class LoketSeeder extends Seeder
{
    public function run(): void
    {
        $lokets = [
            [
                'nama_loket'    => 'Loket Kecamatan',
                'kode_loket'    => 'A',
                'deskripsi'     => 'Layanan Administrasi Kecamatan (Surat Keterangan, Legalisir, Perizinan dan Lain-Lain)',
                'status_loket'  => true,
                'kuota_layanan' => 50,
                'layanan_buka'  => '08:00:00',
                'layanan_tutup' => '16:00:00',
                'created_at'    => now(),
                'updated_at'    => now(),
            ],
            [
                'nama_loket'    => 'Loket Samsat',
                'kode_loket'    => 'B',
                'deskripsi'     => 'Layanan Administrasi Kendaraan (Pajak Kendaraan, STNK, BPKB dan Lain-Lain)',
                'status_loket'  => true,
                'kuota_layanan' => 40,
                'layanan_buka'  => '08:00:00',
                'layanan_tutup' => '13:00:00',
                'created_at'    => now(),
                'updated_at'    => now(),
            ],
            [
                'nama_loket'    => 'Loket Capil',
                'kode_loket'    => 'C',
                'deskripsi'     => 'Layanan Kependudukan dan Pencatatan Sipil (KTP, KK, Akta Kelahiran dan Lain-Lain)',
                'status_loket'  => true,
                'kuota_layanan' => 50,
                'layanan_buka'  => '08:00:00',
                'layanan_tutup' => '16:00:00',
                'created_at'    => now(),
                'updated_at'    => now(),
            ],
        ];

        DB::table('lokets')->insert($lokets);
    }
}