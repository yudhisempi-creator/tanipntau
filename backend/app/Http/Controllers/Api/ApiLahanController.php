<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Lahan;
use App\Http\Resources\LahanResource;
use App\Http\Resources\KunjunganResource;
use App\Http\Requests\LahanRequest;
use Illuminate\Http\Request;

class ApiLahanController extends Controller
{
    public function index()
    {
        $lahans = Lahan::with('petani')->latest()->get();
        return LahanResource::collection($lahans)->additional(['success' => true, 'message' => 'success']);
    }

    public function show($id)
    {
        $lahan = Lahan::with('petani')->find($id);
        if (!$lahan) {
            return response()->json(['success' => false, 'message' => 'Data not found'], 404);
        }
        return (new LahanResource($lahan))->additional(['success' => true, 'message' => 'success']);
    }

    public function getKunjungan($id)
    {
        $lahan = Lahan::find($id);
        if (!$lahan) {
            return response()->json(['success' => false, 'message' => 'Lahan not found'], 404);
        }
        $kunjungan = $lahan->kunjunganLahans()->with('user')->latest()->get();
        return KunjunganResource::collection($kunjungan)->additional(['success' => true, 'message' => 'success']);
    }

    public function store(LahanRequest $request)
    {
        $lahan = Lahan::create($request->validated());
        return (new LahanResource($lahan))->additional(['success' => true, 'message' => 'Data created']);
    }

    public function update(LahanRequest $request, $id)
    {
        $lahan = Lahan::find($id);
        if (!$lahan) {
            return response()->json(['success' => false, 'message' => 'Data not found'], 404);
        }
        $lahan->update($request->validated());
        return (new LahanResource($lahan))->additional(['success' => true, 'message' => 'Data updated']);
    }

    public function destroy($id)
    {
        $lahan = Lahan::find($id);
        if (!$lahan) {
            return response()->json(['success' => false, 'message' => 'Data not found'], 404);
        }
        $lahan->delete();
        return response()->json(['success' => true, 'message' => 'Data deleted']);
    }
}
