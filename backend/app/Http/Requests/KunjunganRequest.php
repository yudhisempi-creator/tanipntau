<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class KunjunganRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'lahan_id' => 'required|exists:lahans,id',
            'user_id' => 'required|exists:users,id',
            'tanggal_kunjungan' => 'required|date',
            'kondisi_lahan' => 'required',
            'catatan_lapangan' => 'required',
            'status_tindak_lanjut' => 'required|in:aman,perlu pemantauan,perlu tindakan',
            'foto_dokumentasi' => 'nullable|image|max:5120',
        ];
    }
}
