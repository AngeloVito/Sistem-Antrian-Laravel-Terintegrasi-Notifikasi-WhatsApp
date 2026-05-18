<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Model;
use App\Models\Loket;

class Antrian extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'id_loket',
        'nama_pengunjung',
        'no_whatsapp_pengunjung',
        'nomor_antrian',
        'urutan_antrian',
        'tanggal_antrian',
        'status',
        'waktu_registrasi',
        'waktu_dipanggil',
        'waktu_dilayani',
        'waktu_selesai',
    ];

    protected $casts = [
        'tanggal_antrian'  => 'date',
        'waktu_registrasi' => 'datetime:H:i:s',
        'waktu_dilayani'   => 'datetime:H:i:s',
        'waktu_dipanggil'  => 'datetime:H:i:s',
        'waktu_selesai'    => 'datetime:H:i:s',
    ];

    public function loket()
    {
        return $this->belongsTo(Loket::class, 'id_loket');
    }

    public function notifikasi()
    {
        return $this->hasMany(NotifikasiLog::class);
    }
}