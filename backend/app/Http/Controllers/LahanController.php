<?php

namespace App\Http\Controllers;

use App\Models\Lahan;
use App\Models\Petani;
use App\Http\Requests\LahanRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LahanController extends Controller
{
    public function index(Request $request)
    {
        $query = Lahan::with('petani');
        if ($request->has('search')) {
            $query->where('nama_lahan', 'like', '%' . $request->search . '%')
                  ->orWhereHas('petani', function($q) use ($request) {
                      $q->where('nama_petani', 'like', '%' . $request->search . '%');
                  });
        }
        $lahans = $query->latest()->paginate(10);
        return view('admin.lahan.index', compact('lahans'));
    }

    public function create()
    {
        abort_if(Auth::user()->role !== 'admin', 403);
        $petanis = Petani::where('status_aktif', true)->get();
        return view('admin.lahan.create', compact('petanis'));
    }

    public function store(LahanRequest $request)
    {
        abort_if(Auth::user()->role !== 'admin', 403);
        Lahan::create($request->validated());
        return redirect()->route('lahan.index')->with('success', 'Data Lahan berhasil ditambahkan.');
    }

    public function edit(Lahan $lahan)
    {
        abort_if(Auth::user()->role !== 'admin', 403);
        $petanis = Petani::where('status_aktif', true)->get();
        return view('admin.lahan.edit', compact('lahan', 'petanis'));
    }

    public function update(LahanRequest $request, Lahan $lahan)
    {
        abort_if(Auth::user()->role !== 'admin', 403);
        $lahan->update($request->validated());
        return redirect()->route('lahan.index')->with('success', 'Data Lahan berhasil diperbarui.');
    }

    public function destroy(Lahan $lahan)
    {
        abort_if(Auth::user()->role !== 'admin', 403);
        $lahan->delete();
        return redirect()->route('lahan.index')->with('success', 'Data Lahan berhasil dihapus.');
    }
}
