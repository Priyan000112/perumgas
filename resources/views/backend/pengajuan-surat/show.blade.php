@extends('backend.layouts.app')

@section('title', 'Detail Pengajuan Surat')

@section('content')
<h1 class="mb-4">Detail Pengajuan Surat</h1>

<div class="row">
    <div class="col-lg-8">
        <div class="card mb-4">
            <div class="card-header">
                <h5 class="mb-0">Informasi Surat</h5>
            </div>
            <div class="card-body">
                <table class="table table-borderless">
                    <tr>
                        <td width="200">Nomor Surat</td>
                        <td>: <strong>{{ $pengajuanSurat->nomor_surat }}</strong></td>
                    </tr>
                    <tr>
                        <td>Jenis Surat</td>
                        <td>: {{ $pengajuanSurat->getJenisSuratLabel() }}</td>
                    </tr>
                    <tr>
                        <td>Keperluan</td>
                        <td>: {{ $pengajuanSurat->keperluan }}</td>
                    </tr>
                    <tr>
                        <td>Keterangan</td>
                        <td>: {{ $pengajuanSurat->keterangan ?? '-' }}</td>
                    </tr>
                    <tr>
                        <td>Status</td>
                        <td>: 
                            @if($pengajuanSurat->status == 'pending')
                                <span class="badge bg-warning">Pending</span>
                            @elseif($pengajuanSurat->status == 'disetujui')
                                <span class="badge bg-success">Disetujui</span>
                            @else
                                <span class="badge bg-danger">Ditolak</span>
                            @endif
                        </td>
                    </tr>
                    <tr>
                        <td>Tanggal Pengajuan</td>
                        <td>: {{ $pengajuanSurat->created_at->format('d M Y, H:i') }}</td>
                    </tr>
                    @if($pengajuanSurat->tanggal_disetujui)
                    <tr>
                        <td>Tanggal Diproses</td>
                        <td>: {{ $pengajuanSurat->tanggal_disetujui->format('d M Y, H:i') }}</td>
                    </tr>
                    @endif
                </table>
            </div>
        </div>

        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">Data Pemohon</h5>
            </div>
            <div class="card-body">
                <table class="table table-borderless">
                    <tr>
                        <td width="200">Nama</td>
                        <td>: {{ $pengajuanSurat->user->name }}</td>
                    </tr>
                    <tr>
                        <td>NIK</td>
                        <td>: {{ $pengajuanSurat->user->nik ?? '-' }}</td>
                    </tr>
                    <tr>
                        <td>No. KK</td>
                        <td>: {{ $pengajuanSurat->user->no_kk ?? '-' }}</td>
                    </tr>
                    <tr>
                        <td>Alamat</td>
                        <td>: {{ $pengajuanSurat->user->alamat ?? '-' }}</td>
                    </tr>
                    <tr>
                        <td>No. Telepon</td>
                        <td>: {{ $pengajuanSurat->user->no_telepon ?? '-' }}</td>
                    </tr>
                </table>
            </div>
        </div>
    </div>

    <div class="col-lg-4">
        @if($pengajuanSurat->status == 'pending')
        <div class="card mb-3">
            <div class="card-header bg-success text-white">
                <h5 class="mb-0">Setujui Pengajuan</h5>
            </div>
            <div class="card-body">
                <form method="POST" action="{{ route('backend.pengajuan-surat.approve', $pengajuanSurat->id) }}">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label">Catatan (Opsional)</label>
                        <textarea name="catatan_admin" class="form-control" rows="3"></textarea>
                    </div>
                    <button type="submit" class="btn btn-success w-100">
                        <i class="fas fa-check-circle"></i> Setujui
                    </button>
                </form>
            </div>
        </div>

        <div class="card">
            <div class="card-header bg-danger text-white">
                <h5 class="mb-0">Tolak Pengajuan</h5>
            </div>
            <div class="card-body">
                <form method="POST" action="{{ route('backend.pengajuan-surat.reject', $pengajuanSurat->id) }}">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label">Alasan Penolakan <span class="text-danger">*</span></label>
                        <textarea name="catatan_admin" class="form-control" rows="3" required></textarea>
                    </div>
                    <button type="submit" class="btn btn-danger w-100">
                        <i class="fas fa-times-circle"></i> Tolak
                    </button>
                </form>
            </div>
        </div>
        @elseif($pengajuanSurat->status == 'disetujui')
        <div class="card">
            <div class="card-header bg-primary text-white">
                <h5 class="mb-0">Cetak Surat</h5>
            </div>
            <div class="card-body">
                <p>Surat telah disetujui dan siap dicetak.</p>
                <a href="{{ route('backend.pengajuan-surat.print', $pengajuanSurat->id) }}" 
                   class="btn btn-primary w-100" target="_blank">
                    <i class="fas fa-print"></i> Cetak PDF
                </a>
            </div>
        </div>
        @else
        <div class="card">
            <div class="card-header bg-danger text-white">
                <h5 class="mb-0">Surat Ditolak</h5>
            </div>
            <div class="card-body">
                <p><strong>Alasan:</strong></p>
                <p>{{ $pengajuanSurat->catatan_admin }}</p>
            </div>
        </div>
        @endif

        @if($pengajuanSurat->catatan_admin && $pengajuanSurat->status == 'disetujui')
        <div class="card mt-3">
            <div class="card-header">
                <h5 class="mb-0">Catatan Admin</h5>
            </div>
            <div class="card-body">
                {{ $pengajuanSurat->catatan_admin }}
            </div>
        </div>
        @endif
    </div>
</div>

<div class="mt-3">
    <a href="{{ route('backend.pengajuan-surat.index') }}" class="btn btn-secondary">Kembali</a>
</div>
@endsection
