<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\KunjunganLahan;
use App\Http\Resources\KunjunganResource;
use App\Http\Requests\KunjunganRequest;
use Illuminate\Http\Request;

class ApiKunjunganController extends Controller
{
    public function index()
    {
        $kunjungans = KunjunganLahan::with(['lahan', 'user'])->latest()->get();
        return KunjunganResource::collection($kunjungans)->additional(['success' => true, 'message' => 'success']);
    }

    public function show($id)
    {
        $kunjungan = KunjunganLahan::with(['lahan', 'user'])->find($id);
        if (!$kunjungan) {
            return response()->json(['success' => false, 'message' => 'Data not found'], 404);
        }
        return (new KunjunganResource($kunjungan))->additional(['success' => true, 'message' => 'success']);
    }

    public function store(KunjunganRequest $request)
    {
        $data = $request->validated();
        
        if ($request->hasFile('foto_dokumentasi')) {
            $path = $request->file('foto_dokumentasi')->store('kunjungan', 'public');
            $data['foto_dokumentasi'] = $path;
        }

        $kunjungan = KunjunganLahan::create($data);

        // Business Logic: update status_fase
        if ($request->has('status_fase_baru') && !empty($request->status_fase_baru)) {
            $kunjungan->lahan->update(['status_fase' => $request->status_fase_baru]);
        }

        return (new KunjunganResource($kunjungan))->additional(['success' => true, 'message' => 'Data created']);
    }

    public function destroy($id)
    {
        $kunjungan = KunjunganLahan::find($id);
        if (!$kunjungan) {
            return response()->json(['success' => false, 'message' => 'Data not found'], 404);
        }
        $kunjungan->delete();
        return response()->json(['success' => true, 'message' => 'Data deleted']);
    }
}
