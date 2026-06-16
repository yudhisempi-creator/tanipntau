<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class LahanRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'petani_id' => 'required|exists:petanis,id',
            'nama_lahan' => 'required|max:100',
            'komoditas' => 'required|in:padi,jagung,hortikultura',
            'luas_lahan' => 'required|numeric|min:0.01',
            'latitude' => 'required|numeric|between:-90,90',
            'longitude' => 'required|numeric|between:-180,180',
            'tanggal_tanam' => 'required|date',
            'status_fase' => 'required|in:persiapan,tanam,pemeliharaan,panen',
        ];
    }
}
