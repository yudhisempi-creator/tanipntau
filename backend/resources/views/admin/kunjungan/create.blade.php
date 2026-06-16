@extends('layouts.admin')

@section('title', 'Input Hasil Kunjungan')

@section('content')
<div class="row">
    <div class="col-md-8 mx-auto">
        <div class="card p-4">
            <form action="{{ route('kunjungan.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <input type="hidden" name="user_id" value="{{ Auth::id() }}">
                
                <div class="row g-3">
                    <div class="col-12">
                        <label class="form-label fw-semibold">Pilih Lahan Pertanian</label>
                        <select name="lahan_id" class="form-select" required>
                            <option value="">-- Pilih Lahan --</option>
                            @foreach($lahans as $lahan)
                                <option value="{{ $lahan->id }}" {{ old('lahan_id') == $lahan->id ? 'selected' : '' }}>
                                    {{ $lahan->nama_lahan }} ({{ $lahan->petani->nama_petani }})
                                </option>
                            @endforeach
                        </select>
                    </div>
                    
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Tanggal Kunjungan</label>
                        <input type="date" name="tanggal_kunjungan" class="form-control" value="{{ date('Y-m-d') }}" required>
                    </div>
                    
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Status Tindak Lanjut</label>
                        <select name="status_tindak_lanjut" class="form-select" required>
                            <option value="aman">Aman</option>
                            <option value="perlu pemantauan">Perlu Pemantauan</option>
                            <option value="perlu tindakan">Perlu Tindakan</option>
                        </select>
                    </div>

                    <div class="col-12">
                        <label class="form-label fw-semibold">Kondisi Lahan Secara Visual</label>
                        <textarea name="kondisi_lahan" class="form-control" rows="3" placeholder="Deskripsikan apa yang terlihat di lahan..." required>{{ old('kondisi_lahan') }}</textarea>
                    </div>

                    <div class="col-12">
                        <label class="form-label fw-semibold">Catatan Lapangan / Rekomendasi</label>
                        <textarea name="catatan_lapangan" class="form-control" rows="3" placeholder="Saran atau catatan tambahan..." required>{{ old('catatan_lapangan') }}</textarea>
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
                        <small class="text-muted">Jika diisi, status fase pada data lahan akan otomatis ikut berubah.</small>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Foto Dokumentasi</label>
                        <input type="file" name="foto_dokumentasi" class="form-control">
                        <small class="text-muted">Format: JPG, PNG. Max: 5MB.</small>
                    </div>
                </div>

                <div class="mt-4 pt-3 border-top d-flex justify-content-end">
                    <a href="{{ route('kunjungan.index') }}" class="btn btn-light me-2">Batal</a>
                    <button type="submit" class="btn btn-success px-4">Simpan Laporan</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
