<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Lahan extends Model
{
    use HasFactory;

    protected $fillable = [
        'petani_id',
        'nama_lahan',
        'komoditas',
        'luas_lahan',
        'latitude',
        'longitude',
        'tanggal_tanam',
        'status_fase',
    ];

    public function petani()
    {
        return $this->belongsTo(Petani::class);
    }

    public function kunjunganLahans()
    {
        return $this->hasMany(KunjunganLahan::class);
    }
}
