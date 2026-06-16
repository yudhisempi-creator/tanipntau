<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class KunjunganLahan extends Model
{
    use HasFactory;

    protected $table = 'kunjungan_lahans';

    protected $fillable = [
        'lahan_id',
        'user_id',
        'tanggal_kunjungan',
        'kondisi_lahan',
        'catatan_lapangan',
        'foto_dokumentasi',
        'status_tindak_lanjut',
    ];

    public function lahan()
    {
        return $this->belongsTo(Lahan::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
