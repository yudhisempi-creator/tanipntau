<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class LahanResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'petani_id' => $this->petani_id,
            'petani' => new PetaniResource($this->whenLoaded('petani')),
            'nama_lahan' => $this->nama_lahan,
            'komoditas' => $this->komoditas,
            'luas_lahan' => $this->luas_lahan,
            'latitude' => $this->latitude,
            'longitude' => $this->longitude,
            'tanggal_tanam' => $this->tanggal_tanam,
            'status_fase' => $this->status_fase,
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
        ];
    }
}
