<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class Loket extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'nama_loket',
        'kode_loket',
        'deskripsi',
        'status_loket',
        'kuota_layanan',
        'layanan_buka',
        'layanan_tutup',
    ];

    protected $casts = [
        'status_loket'  => 'boolean',
        'layanan_buka'  => 'string',
        'layanan_tutup' => 'string',
    ];

    protected $appends = ['is_buka'];

    // Relasi Status Loket dengan Layanan Buka dan Tutup
    public function getIsBukaAttribute(): bool
    {
        $now = Carbon::now()->format('H:i:s');

        return $this->status_loket
            && $now >= $this->layanan_buka
            && $now <= $this->layanan_tutup;
    }

    // Relasi ke Tabel Antrian
    public function antrians()
    {
        return $this->hasMany(Antrian::class, 'id_loket');
    }

    // Relasi Setiap Loket Memiliki Petugas Masing-Masing
    public function petugas()
    {
        return $this->hasMany(User::class, 'id_loket');
    }
}