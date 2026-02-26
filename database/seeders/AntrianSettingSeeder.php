<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\DSupport\Facades\DB;

class AntrianSettingSeeder extends Seeder
{
    public function run(): void
    {
        $settings = [
            [
                'key'        => 'whatsapp_api_url',
                'value'      => 'https://api.fonnte.com/send',
                'type'       => 'string',
                'deskripsi'  => 'URL Endpoint WhatsApp API',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'key'        => 'whatsapp_api_token',
                'value'      => 'u944KP2khgweNBBzTyZv',
                'type'       => 'string',
                'deskripsi'  => 'Token Autentikasi Whatsapp API',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'key'        => 'pengingat_sebelum_giliran',
                'value'      => '2',
                'type'       => 'integer',
                'deskripsi'  => 'Kirim Pengingat Antrian',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'key'        => 'enable_whatsapp_notification',
                'value'      => 'true',
                'type'       => 'boolean',
                'deskripsi'  => 'Aktifkan/Nonaktifkan Notifikasi Whatsapp',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'key'        => 'nama_kantor',
                'value'      => 'Kantor Kecamatan Sayung',
                'type'       => 'string',
                'deskripsi'  => 'Nama Kantor untuk ditampilkan ke Notifikasi',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'key'        => 'alamat_kantor',
                'value'      => 'Jl. Raya Sayung Km. 10, Kabupaten Demak, Jawa Tengah',
                'type'       => 'string',
                'deskripsi'  => 'Alamat Kantor',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ];

        DB::table('antrian_settings')->insert($settings);
    }
}