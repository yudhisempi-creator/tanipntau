@extends('layouts.admin')

@section('title', 'Dashboard Statistik')

@section('content')
<div class="row g-4 mb-4">
    <div class="col-md-4">
        <div class="card p-3">
            <div class="d-flex align-items-center">
                <div class="rounded-circle bg-success bg-opacity-10 p-3 me-3 text-success">
                    <i class="bi bi-people h1 mb-0"></i>
                </div>
                <div>
                    <p class="text-muted mb-0">Total Petani</p>
                    <h3 class="fw-bold mb-0">{{ $stats['total_petani'] }}</h3>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card p-3">
            <div class="d-flex align-items-center">
                <div class="rounded-circle bg-info bg-opacity-10 p-3 me-3 text-info">
                    <i class="bi bi-map h1 mb-0"></i>
                </div>
                <div>
                    <p class="text-muted mb-0">Total Lahan</p>
                    <h3 class="fw-bold mb-0">{{ $stats['total_lahan'] }}</h3>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card p-3">
            <div class="d-flex align-items-center">
                <div class="rounded-circle bg-warning bg-opacity-10 p-3 me-3 text-warning">
                    <i class="bi bi-journal-text h1 mb-0"></i>
                </div>
                <div>
                    @if(Auth::user()->role === 'petugas')
                        <p class="text-muted mb-0">Kunjungan Saya</p>
                        <h3 class="fw-bold mb-0">{{ $stats['total_kunjungan_saya'] }}</h3>
                    @else
                        <p class="text-muted mb-0">Total Kunjungan</p>
                        <h3 class="fw-bold mb-0">{{ $stats['total_kunjungan'] }}</h3>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

<div class="card h-100">
    <div class="card-header bg-white border-0 py-3">
        <h5 class="fw-bold mb-0">Riwayat Kunjungan Terbaru</h5>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th>Tanggal</th>
                        <th>Lahan</th>
                        <th>Petugas</th>
                        <th>Kondisi</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($recent_visits as $visit)
                    <tr>
                        <td>{{ \Carbon\Carbon::parse($visit->tanggal_kunjungan)->format('d M Y') }}</td>
                        <td>{{ $visit->lahan->nama_lahan }}</td>
                        <td>{{ $visit->user->name }}</td>
                        <td>{{ Str::limit($visit->kondisi_lahan, 40) }}</td>
                        <td>
                            @php
                                $badge = match($visit->status_tindak_lanjut) {
                                    'aman' => 'success',
                                    'perlu pemantauan' => 'warning',
                                    'perlu tindakan' => 'danger',
                                    default => 'secondary'
                                };
                            @endphp
                            <span class="badge bg-{{ $badge }}">{{ strtoupper($visit->status_tindak_lanjut) }}</span>
                        </td>
                        <td>
                            <a href="{{ route('kunjungan.show', $visit->id) }}" class="btn btn-sm btn-outline-primary"><i class="bi bi-eye"></i></a>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="text-center py-4 text-muted small">Belum ada riwayat kunjungan</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
