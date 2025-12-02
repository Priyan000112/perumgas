@extends('frontend.layouts.app')

@section('title', $laporan->judul)

@section('content')
<div class="container my-5">
    <div class="row">
        <div class="col-lg-8 mx-auto">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('home') }}">Beranda</a></li>
                    <li class="breadcrumb-item"><a href="{{ route('laporan-keuangan.index') }}">Laporan Keuangan</a></li>
                    <li class="breadcrumb-item active">{{ $laporan->judul }}</li>
                </ol>
            </nav>

            <span class="badge bg-{{ $laporan->periode == 'bulanan' ? 'primary' : 'success' }}">
                {{ ucfirst($laporan->periode) }}
            </span>
            <h1 class="mt-2">{{ $laporan->judul }}</h1>
            <p class="text-muted">
                @if($laporan->periode == 'bulanan')
                    {{ $laporan->getNamaBulan() }} {{ $laporan->tahun }}
                @else
                    Tahun {{ $laporan->tahun }}
                @endif
            </p>

            <div class="card mb-4">
                <div class="card-body">
                    <h5>Ringkasan Keuangan</h5>
                    <table class="table">
                        <tr>
                            <td width="200">Saldo Awal</td>
                            <td class="text-end fw-bold">Rp {{ number_format($laporan->saldo_awal, 0, ',', '.') }}</td>
                        </tr>
                        <tr>
                            <td>Pemasukan</td>
                            <td class="text-end text-success fw-bold">+ Rp {{ number_format($laporan->pemasukan, 0, ',', '.') }}</td>
                        </tr>
                        <tr>
                            <td>Pengeluaran</td>
                            <td class="text-end text-danger fw-bold">- Rp {{ number_format($laporan->pengeluaran, 0, ',', '.') }}</td>
                        </tr>
                        <tr class="table-primary">
                            <td class="fw-bold">Saldo Akhir</td>
                            <td class="text-end fw-bold">Rp {{ number_format($laporan->saldo_akhir, 0, ',', '.') }}</td>
                        </tr>
                    </table>
                </div>
            </div>

            @if($laporan->keterangan)
            <div class="card mb-4">
                <div class="card-body">
                    <h5>Keterangan</h5>
                    {!! nl2br(e($laporan->keterangan)) !!}
                </div>
            </div>
            @endif

            @if($laporan->file_lampiran)
            <div class="alert alert-info">
                <i class="fas fa-file-pdf"></i> 
                <a href="{{ asset('storage/' . $laporan->file_lampiran) }}" target="_blank">Download Lampiran</a>
            </div>
            @endif

            <div class="mt-4">
                <a href="{{ route('laporan-keuangan.index') }}" class="btn btn-secondary">Kembali</a>
            </div>
        </div>
    </div>
</div>
@endsection
