<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Model;

class Antrian_Setting extends Model
{
    protected $fillable = [
        'key',
        'value',
        'type',
        'deskripsi',
    ];

    public function antrian()
    {
        return $this->belongsTo(Antrian::class);
    }
}