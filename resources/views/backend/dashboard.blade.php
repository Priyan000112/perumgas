@extends('backend.layouts.app')

@section('title', 'Dashboard Admin')

@section('content')
<h1 class="mb-4">Dashboard Admin</h1>

<div class="row mb-4">
    <div class="col-md-3">
        <div class="card bg-primary text-white">
            <div class="card-body">
                <h5 class="card-title">Total Warga</h5>
                <h2>{{ $stats['total_warga'] }}</h2>
                <i class="fas fa-users display-4 opacity-50"></i>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card bg-warning text-white">
            <div class="card-body">
                <h5 class="card-title">Surat Pending</h5>
                <h2>{{ $stats['surat_pending'] }}</h2>
                <i class="fas fa-clock display-4 opacity-50"></i>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card bg-success text-white">
            <div class="card-body">
                <h5 class="card-title">Surat Selesai</h5>
                <h2>{{ $stats['surat_selesai'] }}</h2>
                <i class="fas fa-check-circle display-4 opacity-50"></i>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card bg-info text-white">
            <div class="card-body">
                <h5 class="card-title">Kegiatan Aktif</h5>
                <h2>{{ $stats['kegiatan_aktif'] }}</h2>
                <i class="fas fa-calendar-check display-4 opacity-50"></i>
            </div>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-header">
        <h5 class="mb-0">Pengajuan Surat Terbaru</h5>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th>No. Surat</th>
                        <th>Pemohon</th>
                        <th>Jenis Surat</th>
                        <th>Status</th>
                        <th>Tanggal</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($suratTerbaru as $surat)
                    <tr>
                        <td>{{ $surat->nomor_surat }}</td>
                        <td>{{ $surat->user->name }}</td>
                        <td>{{ $surat->getJenisSuratLabel() }}</td>
                        <td>
                            @if($surat->status == 'pending')
                                <span class="badge bg-warning">Pending</span>
                            @elseif($surat->status == 'disetujui')
                                <span class="badge bg-success">Disetujui</span>
                            @else
                                <span class="badge bg-danger">Ditolak</span>
                            @endif
                        </td>
                        <td>{{ $surat->created_at->format('d M Y') }}</td>
                        <td>
                            <a href="{{ route('backend.pengajuan-surat.show', $surat->id) }}" class="btn btn-sm btn-primary">
                                <i class="fas fa-eye"></i>
                            </a>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="text-center">Belum ada pengajuan surat.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
