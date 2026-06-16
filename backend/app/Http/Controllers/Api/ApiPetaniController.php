<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Petani;
use App\Http\Resources\PetaniResource;
use App\Http\Requests\PetaniRequest;
use Illuminate\Http\Request;

class ApiPetaniController extends Controller
{
    public function index()
    {
        $petanis = Petani::latest()->get();
        return PetaniResource::collection($petanis)->additional(['success' => true, 'message' => 'success']);
    }

    public function show($id)
    {
        $petani = Petani::find($id);
        if (!$petani) {
            return response()->json(['success' => false, 'message' => 'Data not found'], 404);
        }
        return (new PetaniResource($petani))->additional(['success' => true, 'message' => 'success']);
    }

    public function store(PetaniRequest $request)
    {
        $petani = Petani::create($request->validated());
        return (new PetaniResource($petani))->additional(['success' => true, 'message' => 'Data created']);
    }

    public function update(PetaniRequest $request, $id)
    {
        $petani = Petani::find($id);
        if (!$petani) {
            return response()->json(['success' => false, 'message' => 'Data not found'], 404);
        }
        $petani->update($request->validated());
        return (new PetaniResource($petani))->additional(['success' => true, 'message' => 'Data updated']);
    }

    public function destroy($id)
    {
        $petani = Petani::find($id);
        if (!$petani) {
            return response()->json(['success' => false, 'message' => 'Data not found'], 404);
        }
        $petani->delete();
        return response()->json(['success' => true, 'message' => 'Data deleted']);
    }
}
