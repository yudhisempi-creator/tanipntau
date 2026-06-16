<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class PetaniRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'nama_petani' => 'required|string|max:100',
            'nik_dummy' => 'required|string|size:16',
            'alamat' => 'required',
            'desa' => 'required',
            'kecamatan' => 'required',
            'nomor_hp_dummy' => 'required|max:20',
        ];
    }
}
