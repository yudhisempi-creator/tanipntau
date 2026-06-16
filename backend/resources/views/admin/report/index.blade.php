@extends('layouts.admin')

@section('title', 'Report Dashboard')

@section('content')
<div class="row g-4 mb-4">
    <div class="col-md-4">
        <div class="card p-3 shadow-sm border-0">
            <div class="d-flex align-items-center">
                <div class="rounded-circle bg-success bg-opacity-10 p-3 me-3 text-success">
                    <i class="bi bi-people h1 mb-0"></i>
                </div>
                <div>
                    <p class="text-muted mb-0">Total Petani</p>
                    <h3 class="fw-bold mb-0">{{ $totalPetani }}</h3>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card p-3 shadow-sm border-0">
            <div class="d-flex align-items-center">
                <div class="rounded-circle bg-info bg-opacity-10 p-3 me-3 text-info">
                    <i class="bi bi-map h1 mb-0"></i>
                </div>
                <div>
                    <p class="text-muted mb-0">Total Lahan</p>
                    <h3 class="fw-bold mb-0">{{ $totalLahan }}</h3>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card p-3 shadow-sm border-0">
            <div class="d-flex align-items-center">
                <div class="rounded-circle bg-warning bg-opacity-10 p-3 me-3 text-warning">
                    <i class="bi bi-journal-text h1 mb-0"></i>
                </div>
                <div>
                    <p class="text-muted mb-0">Total Kunjungan</p>
                    <h3 class="fw-bold mb-0">{{ $totalKunjungan }}</h3>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row g-4">
    <div class="col-md-6">
        <div class="card h-100 shadow-sm border-0">
            <div class="card-header bg-white border-0 py-3">
                <h5 class="fw-bold mb-0">Statistik berdasarkan Komoditas</h5>
            </div>
            <div class="card-body p-0">
                <ul class="list-group list-group-flush">
                    @forelse($komoditasStats as $stat)
                        <li class="list-group-item d-flex justify-content-between align-items-center py-3">
                            {{ $stat->komoditas ?? 'Tidak Diketahui' }}
                            <span class="badge bg-primary rounded-pill">{{ $stat->count }} Lahan</span>
                        </li>
                    @empty
                        <li class="list-group-item text-center text-muted py-4">Data tidak tersedia</li>
                    @endforelse
                </ul>
            </div>
        </div>
    </div>
    
    <div class="col-md-6">
        <div class="card h-100 shadow-sm border-0">
            <div class="card-header bg-white border-0 py-3">
                <h5 class="fw-bold mb-0">Statistik berdasarkan Status Fase</h5>
            </div>
            <div class="card-body p-0">
                <ul class="list-group list-group-flush">
                    @forelse($faseStats as $stat)
                        <li class="list-group-item d-flex justify-content-between align-items-center py-3">
                            {{ $stat->status_fase ? ucfirst($stat->status_fase) : 'Tidak Diketahui' }}
                            <span class="badge bg-success rounded-pill">{{ $stat->count }} Lahan</span>
                        </li>
                    @empty
                        <li class="list-group-item text-center text-muted py-4">Data tidak tersedia</li>
                    @endforelse
                </ul>
            </div>
        </div>
    </div>
</div>
@endsection
