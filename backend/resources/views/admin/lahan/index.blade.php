@extends('layouts.admin')

@section('title', 'Daftar Lahan Pertanian')

@section('content')
<div class="card">
    <div class="card-header bg-white border-0 py-3 d-flex justify-content-between align-items-center">
        <form action="{{ route('lahan.index') }}" method="GET" class="d-flex" style="max-width: 400px;">
            <div class="input-group">
                <input type="text" name="search" class="form-control" placeholder="Cari lahan atau petani..." value="{{ request('search') }}">
                <button class="btn btn-outline-secondary" type="submit"><i class="bi bi-search"></i></button>
            </div>
        </form>
        @if(Auth::user()->role === 'admin')
            <a href="{{ route('lahan.create') }}" class="btn btn-success"><i class="bi bi-plus-lg me-1"></i> Tambah Lahan</a>
        @endif
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th>ID</th>
                        <th>Nama Lahan</th>
                        <th>Pemilik (Petani)</th>
                        <th>Komoditas</th>
                        <th>Luas (Ha)</th>
                        <th>Status Fase</th>
                        @if(Auth::user()->role === 'admin')
                            <th>Aksi</th>
                        @endif
                    </tr>
                </thead>
                <tbody>
                    @forelse($lahans as $lahan)
                    <tr>
                        <td>{{ $lahan->id }}</td>
                        <td class="fw-bold">{{ $lahan->nama_lahan }}</td>
                        <td>{{ $lahan->petani->nama_petani }}</td>
                        <td><span class="badge bg-light text-dark fw-normal border">{{ strtoupper($lahan->komoditas) }}</span></td>
                        <td>{{ $lahan->luas_lahan }}</td>
                        <td>
                            @php
                                $phaseBadge = match($lahan->status_fase) {
                                    'persiapan' => 'secondary',
                                    'tanam' => 'primary',
                                    'pemeliharaan' => 'warning',
                                    'panen' => 'success',
                                    default => 'secondary'
                                };
                            @endphp
                            <span class="badge bg-{{ $phaseBadge }}">{{ strtoupper($lahan->status_fase) }}</span>
                        </td>
                        @if(Auth::user()->role === 'admin')
                        <td>
                            <div class="btn-group">
                                <a href="{{ route('lahan.edit', $lahan->id) }}" class="btn btn-sm btn-outline-warning"><i class="bi bi-pencil"></i></a>
                                <form action="{{ route('lahan.destroy', $lahan->id) }}" method="POST" onsubmit="return confirm('Hapus data lahan ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                                </form>
                            </div>
                        </td>
                        @endif
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="text-center py-4 text-muted small">Belum ada data tersedia</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    <div class="card-footer bg-white py-3">
        {{ $lahans->links() }}
    </div>
</div>
@endsection
