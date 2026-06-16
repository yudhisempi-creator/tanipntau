@extends('layouts.admin')

@section('title', 'Riwayat Kunjungan Lahan')

@section('content')
<div class="card">
    <div class="card-header bg-white border-0 py-3 d-flex justify-content-between align-items-center">
        <h5 class="fw-bold mb-0">Semua Data Kunjungan</h5>
        @if(Auth::user()->role !== 'manager')
            <a href="{{ route('kunjungan.create') }}" class="btn btn-success"><i class="bi bi-plus-lg me-1"></i> Input Kunjungan Baru</a>
        @endif
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th>Tanggal</th>
                        <th>Lahan</th>
                        <th>Petugas</th>
                        <th>Kondisi Lahan</th>
                        <th>Tindak Lanjut</th>
                        <th>Foto</th>
                        @if(Auth::user()->role !== 'manager')
                            <th>Aksi</th>
                        @endif
                    </tr>
                </thead>
                <tbody>
                    @forelse($kunjungans as $visit)
                    <tr>
                        <td>{{ \Carbon\Carbon::parse($visit->tanggal_kunjungan)->format('d/m/Y') }}</td>
                        <td>
                            <div class="fw-bold">{{ $visit->lahan->nama_lahan }}</div>
                            <small class="text-muted">{{ $visit->lahan->petani->nama_petani }}</small>
                        </td>
                        <td>{{ $visit->user->name }}</td>
                        <td>{{ Str::limit($visit->kondisi_lahan, 50) }}</td>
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
                            @if($visit->foto_dokumentasi)
                                <i class="bi bi-image text-primary"></i>
                            @else
                                <i class="bi bi-image text-muted"></i>
                            @endif
                        </td>
                        @if(Auth::user()->role !== 'manager')
                        <td>
                            <div class="btn-group">
                                <a href="{{ route('kunjungan.show', $visit->id) }}" class="btn btn-sm btn-outline-info"><i class="bi bi-eye"></i></a>
                                
                                @if(Auth::user()->role === 'admin' || (Auth::user()->role === 'petugas' && $visit->user_id === Auth::id()))
                                    <a href="{{ route('kunjungan.edit', $visit->id) }}" class="btn btn-sm btn-outline-warning"><i class="bi bi-pencil"></i></a>
                                @endif

                                @if(Auth::user()->role === 'admin')
                                <form action="{{ route('kunjungan.destroy', $visit->id) }}" method="POST" onsubmit="return confirm('Hapus riwayat kunjungan ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                                </form>
                                @endif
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
        {{ $kunjungans->links() }}
    </div>
</div>
@endsection
