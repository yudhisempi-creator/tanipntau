<?php

namespace App\Http\Controllers;

use App\Models\KunjunganLahan;
use App\Models\Lahan;
use App\Http\Requests\KunjunganRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Auth;

class KunjunganController extends Controller
{
    public function index(Request $request)
    {
        $query = KunjunganLahan::with(['lahan.petani', 'user']);
        $kunjungans = $query->latest()->paginate(10);
        return view('admin.kunjungan.index', compact('kunjungans'));
    }

    public function show(KunjunganLahan $kunjungan)
    {
        $kunjungan->load(['lahan.petani', 'user']);
        return view('admin.kunjungan.show', compact('kunjungan'));
    }

    public function create()
    {
        abort_if(Auth::user()->role === 'manager', 403);
        $lahans = Lahan::with('petani')->get();
        return view('admin.kunjungan.create', compact('lahans'));
    }

    public function store(KunjunganRequest $request)
    {
        abort_if(Auth::user()->role === 'manager', 403);
        $data = $request->validated();

        if ($request->hasFile('foto_dokumentasi')) {
            $path = $request->file('foto_dokumentasi')->store('kunjungan', 'public');
            $data['foto_dokumentasi'] = $path;
        }

        $kunjungan = KunjunganLahan::create($data);

        // Business Logic: update status_fase_baru
        if ($request->has('status_fase_baru') && !empty($request->status_fase_baru)) {
            $kunjungan->lahan->update(['status_fase' => $request->status_fase_baru]);
        }

        return redirect()->route('kunjungan.index')->with('success', 'Data Kunjungan berhasil ditambahkan.');
    }

    public function edit(KunjunganLahan $kunjungan)
    {
        abort_if(Auth::user()->role === 'manager', 403);
        if (Auth::user()->role === 'petugas') {
            abort_if($kunjungan->user_id !== Auth::id(), 403);
        }
        
        $lahans = Lahan::with('petani')->get();
        return view('admin.kunjungan.edit', compact('kunjungan', 'lahans'));
    }

    public function update(KunjunganRequest $request, KunjunganLahan $kunjungan)
    {
        abort_if(Auth::user()->role === 'manager', 403);
        if (Auth::user()->role === 'petugas') {
            abort_if($kunjungan->user_id !== Auth::id(), 403);
        }

        $data = $request->validated();

        if ($request->hasFile('foto_dokumentasi')) {
            // Delete old photo
            if ($kunjungan->foto_dokumentasi) {
                Storage::disk('public')->delete($kunjungan->foto_dokumentasi);
            }
            $path = $request->file('foto_dokumentasi')->store('kunjungan', 'public');
            $data['foto_dokumentasi'] = $path;
        }

        $kunjungan->update($data);

        // Business Logic: update status_fase_baru
        if ($request->has('status_fase_baru') && !empty($request->status_fase_baru)) {
            $kunjungan->lahan->update(['status_fase' => $request->status_fase_baru]);
        }

        return redirect()->route('kunjungan.show', $kunjungan->id)->with('success', 'Data Kunjungan berhasil diperbarui.');
    }

    public function destroy(KunjunganLahan $kunjungan)
    {
        abort_if(Auth::user()->role !== 'admin', 403);
        if ($kunjungan->foto_dokumentasi) {
            Storage::disk('public')->delete($kunjungan->foto_dokumentasi);
        }
        $kunjungan->delete();
        return redirect()->route('kunjungan.index')->with('success', 'Data Kunjungan berhasil dihapus.');
    }
}
