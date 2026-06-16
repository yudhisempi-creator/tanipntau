@extends('layouts.admin')

@section('title', 'Detail Kunjungan')

@section('content')
<div class="row">
    <div class="col-md-6">
        <div class="card mb-4">
            <div class="card-header bg-white fw-bold">Informasi Kunjungan</div>
            <div class="card-body">
                <table class="table table-borderless">
                    <tr>
                        <td width="150" class="text-muted">Tanggal</td>
                        <td class="fw-bold">{{ \Carbon\Carbon::parse($kunjungan->tanggal_kunjungan)->format('d F Y') }}</td>
                    </tr>
                    <tr>
                        <td class="text-muted">Petugas</td>
                        <td class="fw-bold">{{ $kunjungan->user->name }}</td>
                    </tr>
                    <tr>
                        <td class="text-muted">Lahan</td>
                        <td>
                            <div class="fw-bold text-success">{{ $kunjungan->lahan->nama_lahan }}</div>
                            <div class="small">Pemilik: {{ $kunjungan->lahan->petani->nama_petani }}</div>
                        </td>
                    </tr>
                    <tr>
                        <td class="text-muted">Status Lahan Saat Ini</td>
                        <td>
                             <span class="badge bg-success">{{ strtoupper($kunjungan->lahan->status_fase) }}</span>
                        </td>
                    </tr>
                    <tr>
                        <td class="text-muted">Tindak Lanjut</td>
                        <td>
                            @php
                                $badge = match($kunjungan->status_tindak_lanjut) {
                                    'aman' => 'success',
                                    'perlu pemantauan' => 'warning',
                                    'perlu tindakan' => 'danger',
                                    default => 'secondary'
                                };
                            @endphp
                            <span class="badge bg-{{ $badge }}">{{ strtoupper($kunjungan->status_tindak_lanjut) }}</span>
                        </td>
                    </tr>
                </table>
                <hr>
                <div class="mb-3">
                    <label class="text-muted small d-block mb-1">Kondisi Lahan</label>
                    <p class="mb-0">{{ $kunjungan->kondisi_lahan }}</p>
                </div>
                <div class="mb-0">
                    <label class="text-muted small d-block mb-1">Catatan Lapangan</label>
                    <p class="mb-0 italic"><em>"{{ $kunjungan->catatan_lapangan }}"</em></p>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="card">
            <div class="card-header bg-white fw-bold">Foto Dokumentasi</div>
            <div class="card-body text-center">
                @if($kunjungan->foto_dokumentasi)
                    <img src="{{ asset('storage/' . $kunjungan->foto_dokumentasi) }}" class="img-fluid rounded shadow-sm" alt="Foto Lahan">
                @else
                    <div class="py-5 bg-light rounded">
                        <i class="bi bi-image h1 text-muted"></i>
                        <p class="text-muted small">Tidak ada foto dokumentasi</p>
                    </div>
                @endif
            </div>
        </div>
        <div class="mt-4 d-flex justify-content-end">
            <a href="{{ route('kunjungan.index') }}" class="btn btn-secondary me-2">Kembali</a>
            <button onclick="window.print()" class="btn btn-outline-dark"><i class="bi bi-printer me-1"></i> Cetak Laporan</button>
        </div>
    </div>
</div>
@endsection
