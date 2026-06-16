@extends('layouts.admin')

@section('title', 'Daftar Petani')

@section('content')
<div class="card">
    <div class="card-header bg-white border-0 py-3 d-flex justify-content-between align-items-center">
        <form action="{{ route('petani.index') }}" method="GET" class="d-flex" style="max-width: 400px;">
            <div class="input-group">
                <input type="text" name="search" class="form-control" placeholder="Cari nama atau desa..." value="{{ request('search') }}">
                <button class="btn btn-outline-secondary" type="submit"><i class="bi bi-search"></i></button>
            </div>
        </form>
        @if(Auth::user()->role === 'admin')
            <a href="{{ route('petani.create') }}" class="btn btn-success"><i class="bi bi-plus-lg me-1"></i> Tambah Petani</a>
        @endif
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th>ID</th>
                        <th>Nama Petani</th>
                        <th>NIK</th>
                        <th>Desa/Kecamatan</th>
                        <th>Nomor HP</th>
                        <th>Status</th>
                        @if(Auth::user()->role === 'admin')
                            <th>Aksi</th>
                        @endif
                    </tr>
                </thead>
                <tbody>
                    @forelse($petanis as $petani)
                    <tr>
                        <td>{{ $petani->id }}</td>
                        <td class="fw-bold">{{ $petani->nama_petani }}</td>
                        <td><code class="small">{{ $petani->nik_dummy }}</code></td>
                        <td>{{ $petani->desa }}, {{ $petani->kecamatan }}</td>
                        <td>{{ $petani->nomor_hp_dummy }}</td>
                        <td>
                            <span class="badge bg-{{ $petani->status_aktif ? 'success' : 'secondary' }}">
                                {{ $petani->status_aktif ? 'Aktif' : 'Nonaktif' }}
                            </span>
                        </td>
                        @if(Auth::user()->role === 'admin')
                        <td>
                            <div class="btn-group">
                                <a href="{{ route('petani.edit', $petani->id) }}" class="btn btn-sm btn-outline-warning"><i class="bi bi-pencil"></i></a>
                                <form action="{{ route('petani.destroy', $petani->id) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus data ini?')">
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
        {{ $petanis->links() }}
    </div>
</div>
@endsection
