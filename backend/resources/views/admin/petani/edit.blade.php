@extends('layouts.admin')

@section('title', 'Edit Data Petani')

@section('content')
<div class="row">
    <div class="col-md-8 mx-auto">
        <div class="card p-4">
            <form action="{{ route('petani.update', $petani->id) }}" method="POST">
                @csrf
                @method('PUT')
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Nama Lengkap Petani</label>
                        <input type="text" name="nama_petani" class="form-control" value="{{ old('nama_petani', $petani->nama_petani) }}" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">NIK (Dummy)</label>
                        <input type="text" name="nik_dummy" class="form-control" maxlength="16" value="{{ old('nik_dummy', $petani->nik_dummy) }}" required>
                    </div>
                    <div class="col-12">
                        <label class="form-label fw-semibold">Alamat Lengkap</label>
                        <textarea name="alamat" class="form-control" rows="3" required>{{ old('alamat', $petani->alamat) }}</textarea>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Desa</label>
                        <input type="text" name="desa" class="form-control" value="{{ old('desa', $petani->desa) }}" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Kecamatan</label>
                        <input type="text" name="kecamatan" class="form-control" value="{{ old('kecamatan', $petani->kecamatan) }}" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Nomor HP</label>
                        <input type="text" name="nomor_hp_dummy" class="form-control" value="{{ old('nomor_hp_dummy', $petani->nomor_hp_dummy) }}" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Status Aktif</label>
                        <select name="status_aktif" class="form-select">
                            <option value="1" {{ $petani->status_aktif ? 'selected' : '' }}>Aktif</option>
                            <option value="0" {{ !$petani->status_aktif ? 'selected' : '' }}>Nonaktif</option>
                        </select>
                    </div>
                </div>
                <div class="mt-4 pt-3 border-top d-flex justify-content-end">
                    <a href="{{ route('petani.index') }}" class="btn btn-light me-2">Batal</a>
                    <button type="submit" class="btn btn-success px-4">Update Data</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
