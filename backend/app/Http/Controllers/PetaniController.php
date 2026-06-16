<?php

namespace App\Http\Controllers;

use App\Models\Petani;
use App\Http\Requests\PetaniRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PetaniController extends Controller
{
    public function index(Request $request)
    {
        $query = Petani::query();
        if ($request->has('search')) {
            $query->where('nama_petani', 'like', '%' . $request->search . '%')
                  ->orWhere('desa', 'like', '%' . $request->search . '%');
        }
        $petanis = $query->latest()->paginate(10);
        return view('admin.petani.index', compact('petanis'));
    }

    public function create()
    {
        abort_if(Auth::user()->role !== 'admin', 403);
        return view('admin.petani.create');
    }

    public function store(PetaniRequest $request)
    {
        abort_if(Auth::user()->role !== 'admin', 403);
        Petani::create($request->validated());
        return redirect()->route('petani.index')->with('success', 'Data Petani berhasil ditambahkan.');
    }

    public function edit(Petani $petani)
    {
        abort_if(Auth::user()->role !== 'admin', 403);
        return view('admin.petani.edit', compact('petani'));
    }

    public function update(PetaniRequest $request, Petani $petani)
    {
        abort_if(Auth::user()->role !== 'admin', 403);
        $petani->update($request->validated());
        return redirect()->route('petani.index')->with('success', 'Data Petani berhasil diperbarui.');
    }

    public function destroy(Petani $petani)
    {
        abort_if(Auth::user()->role !== 'admin', 403);
        $petani->delete();
        return redirect()->route('petani.index')->with('success', 'Data Petani berhasil dihapus.');
    }
}
