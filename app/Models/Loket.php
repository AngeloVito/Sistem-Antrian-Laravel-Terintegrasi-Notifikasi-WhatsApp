<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Model;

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
        'layanan_buka'  => 'datetime:H:i:s',
        'layanan_tutup' => 'datetime:H:i:s',
    ];

    // Relasi ke Tabel Antrian
    public function antrians()
    {
        return $this->hasMany(Antrian::class);
    }
}