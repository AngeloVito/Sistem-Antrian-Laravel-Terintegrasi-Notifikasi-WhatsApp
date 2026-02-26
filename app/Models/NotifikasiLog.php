<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Model;

class Notifikasi_Log extends Model
{
    protected $fillable = [
        'id_antrian',
        'tipe',
        'no_whatsapp_tujuan',
        'pesan',
        'status',
        'response',
        'sent_at',
    ];

    protected $casts = [
        'sent_at' => 'datetime:H:i'
    ];

    public function antrian()
    {
        return $this->belongsTo(Antrian::class);
    }
}