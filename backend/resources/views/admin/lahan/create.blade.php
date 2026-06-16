@extends('layouts.admin')

@section('title', 'Tambah Lahan Baru')

@section('content')
<div class="row">
    <div class="col-md-8 mx-auto">
        <div class="card p-4">
            <form action="{{ route('lahan.store') }}" method="POST">
                @csrf
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Nama Lahan</label>
                        <input type="text" name="nama_lahan" class="form-control" placeholder="Contoh: Lahan Barat Desa" value="{{ old('nama_lahan') }}" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Pilih Petani</label>
                        <select name="petani_id" class="form-select" required>
                            <option value="">-- Pilih Petani --</option>
                            @foreach($petanis as $petani)
                                <option value="{{ $petani->id }}" {{ old('petani_id') == $petani->id ? 'selected' : '' }}>{{ $petani->nama_petani }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-semibold">Komoditas</label>
                        <select name="komoditas" class="form-select" required>
                            <option value="padi">Padi</option>
                            <option value="jagung">Jagung</option>
                            <option value="hortikultura">Hortikultura</option>
                        </select>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-semibold">Luas Lahan (Hektar)</label>
                        <input type="number" step="0.01" name="luas_lahan" class="form-control" value="{{ old('luas_lahan') }}" required>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-semibold">Tanggal Tanam</label>
                        <input type="date" name="tanggal_tanam" class="form-control" value="{{ old('tanggal_tanam') }}" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Latitude</label>
                        <input type="number" step="0.0000001" name="latitude" class="form-control" placeholder="-7.xxxxxxx" value="{{ old('latitude') }}" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Longitude</label>
                        <input type="number" step="0.0000001" name="longitude" class="form-control" placeholder="112.xxxxxxx" value="{{ old('longitude') }}" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Fase Saat Ini</label>
                        <select name="status_fase" class="form-select">
                            <option value="persiapan">Persiapan</option>
                            <option value="tanam">Tanam</option>
                            <option value="pemeliharaan">Pemeliharaan</option>
                            <option value="panen">Panen</option>
                        </select>
                    </div>
                </div>
                <div class="mt-4 pt-3 border-top d-flex justify-content-end">
                    <a href="{{ route('lahan.index') }}" class="btn btn-light me-2">Batal</a>
                    <button type="submit" class="btn btn-success px-4">Simpan Lahan</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
