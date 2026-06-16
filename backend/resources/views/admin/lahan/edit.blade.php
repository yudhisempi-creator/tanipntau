@extends('layouts.admin')

@section('title', 'Edit Lahan Pertanian')

@section('content')
<div class="row">
    <div class="col-md-8 mx-auto">
        <div class="card p-4">
            <form action="{{ route('lahan.update', $lahan->id) }}" method="POST">
                @csrf
                @method('PUT')
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Nama Lahan</label>
                        <input type="text" name="nama_lahan" class="form-control" value="{{ old('nama_lahan', $lahan->nama_lahan) }}" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Pilih Petani</label>
                        <select name="petani_id" class="form-select" required>
                            @foreach($petanis as $petani)
                                <option value="{{ $petani->id }}" {{ $lahan->petani_id == $petani->id ? 'selected' : '' }}>{{ $petani->nama_petani }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-semibold">Komoditas</label>
                        <select name="komoditas" class="form-select" required>
                            <option value="padi" {{ $lahan->komoditas == 'padi' ? 'selected' : '' }}>Padi</option>
                            <option value="jagung" {{ $lahan->komoditas == 'jagung' ? 'selected' : '' }}>Jagung</option>
                            <option value="hortikultura" {{ $lahan->komoditas == 'hortikultura' ? 'selected' : '' }}>Hortikultura</option>
                        </select>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-semibold">Luas Lahan (Hektar)</label>
                        <input type="number" step="0.01" name="luas_lahan" class="form-control" value="{{ old('luas_lahan', $lahan->luas_lahan) }}" required>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-semibold">Tanggal Tanam</label>
                        <input type="date" name="tanggal_tanam" class="form-control" value="{{ old('tanggal_tanam', $lahan->tanggal_tanam) }}" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Latitude</label>
                        <input type="number" step="0.0000001" name="latitude" class="form-control" value="{{ old('latitude', $lahan->latitude) }}" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Longitude</label>
                        <input type="number" step="0.0000001" name="longitude" class="form-control" value="{{ old('longitude', $lahan->longitude) }}" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Fase Saat Ini</label>
                        <select name="status_fase" class="form-select">
                            <option value="persiapan" {{ $lahan->status_fase == 'persiapan' ? 'selected' : '' }}>Persiapan</option>
                            <option value="tanam" {{ $lahan->status_fase == 'tanam' ? 'selected' : '' }}>Tanam</option>
                            <option value="pemeliharaan" {{ $lahan->status_fase == 'pemeliharaan' ? 'selected' : '' }}>Pemeliharaan</option>
                            <option value="panen" {{ $lahan->status_fase == 'panen' ? 'selected' : '' }}>Panen</option>
                        </select>
                    </div>
                </div>
                <div class="mt-4 pt-3 border-top d-flex justify-content-end">
                    <a href="{{ route('lahan.index') }}" class="btn btn-light me-2">Batal</a>
                    <button type="submit" class="btn btn-success px-4">Update Lahan</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
