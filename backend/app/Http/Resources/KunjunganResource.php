<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class KunjunganResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'lahan_id' => $this->lahan_id,
            'lahan' => new LahanResource($this->whenLoaded('lahan')),
            'user_id' => $this->user_id,
            'user_name' => $this->user ? $this->user->name : null,
            'tanggal_kunjungan' => $this->tanggal_kunjungan,
            'kondisi_lahan' => $this->kondisi_lahan,
            'catatan_lapangan' => $this->catatan_lapangan,
            'foto_dokumentasi' => $this->foto_dokumentasi ? asset('storage/' . $this->foto_dokumentasi) : null,
            'status_tindak_lanjut' => $this->status_tindak_lanjut,
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
        ];
    }
}
