@extends('layouts.admin')

@section('title', 'Edit Hasil Kunjungan')

@section('content')
<div class="row">
    <div class="col-md-8 mx-auto">
        <div class="card p-4">
            <form action="{{ route('kunjungan.update', $kunjungan->id) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')
                <input type="hidden" name="user_id" value="{{ $kunjungan->user_id }}">
                
                <div class="row g-3">
                    <div class="col-12">
                        <label class="form-label fw-semibold">Lahan Pertanian</label>
                        <select name="lahan_id" class="form-select" required>
                            @foreach($lahans as $lahan)
                                <option value="{{ $lahan->id }}" {{ $kunjungan->lahan_id == $lahan->id ? 'selected' : '' }}>
                                    {{ $lahan->nama_lahan }} ({{ $lahan->petani->nama_petani }})
                                </option>
                            @endforeach
                        </select>
                    </div>
                    
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Tanggal Kunjungan</label>
                        <input type="date" name="tanggal_kunjungan" class="form-control" value="{{ $kunjungan->tanggal_kunjungan }}" required>
                    </div>
                    
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Status Tindak Lanjut</label>
                        <select name="status_tindak_lanjut" class="form-select" required>
                            <option value="aman" {{ $kunjungan->status_tindak_lanjut == 'aman' ? 'selected' : '' }}>Aman</option>
                            <option value="perlu pemantauan" {{ $kunjungan->status_tindak_lanjut == 'perlu pemantauan' ? 'selected' : '' }}>Perlu Pemantauan</option>
                            <option value="perlu tindakan" {{ $kunjungan->status_tindak_lanjut == 'perlu tindakan' ? 'selected' : '' }}>Perlu Tindakan</option>
                        </select>
                    </div>

                    <div class="col-12">
                        <label class="form-label fw-semibold">Kondisi Lahan Secara Visual</label>
                        <textarea name="kondisi_lahan" class="form-control" rows="3" required>{{ old('kondisi_lahan', $kunjungan->kondisi_lahan) }}</textarea>
                    </div>

                    <div class="col-12">
                        <label class="form-label fw-semibold">Catatan Lapangan / Rekomendasi</label>
                        <textarea name="catatan_lapangan" class="form-control" rows="3" required>{{ old('catatan_lapangan', $kunjungan->catatan_lapangan) }}</textarea>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Update Fase Lahan (Opsional)</label>
                        <select name="status_fase_baru" class="form-select">
                            <option value="">-- Tetap --</option>
                            <option value="persiapan">Persiapan</option>
                            <option value="tanam">Tanam</option>
                            <option value="pemeliharaan">Pemeliharaan</option>
                            <option value="panen">Panen</option>
                        </select>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Foto Dokumentasi</label>
                        <input type="file" name="foto_dokumentasi" class="form-control">
                        @if($kunjungan->foto_dokumentasi)
                            <small class="text-muted">Foto saat ini: <a href="{{ asset('storage/' . $kunjungan->foto_dokumentasi) }}" target="_blank">Lihat</a></small>
                        @endif
                    </div>
                </div>

                <div class="mt-4 pt-3 border-top d-flex justify-content-end">
                    <a href="{{ route('kunjungan.index') }}" class="btn btn-light me-2">Batal</a>
                    <button type="submit" class="btn btn-success px-4">Simpan Perubahan</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
