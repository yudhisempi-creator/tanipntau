<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Petani extends Model
{
    use HasFactory;

    protected $fillable = [
        'nama_petani',
        'nik_dummy',
        'alamat',
        'desa',
        'kecamatan',
        'nomor_hp_dummy',
        'status_aktif',
    ];

    public function lahans()
    {
        return $this->hasMany(Lahan::class);
    }
}
