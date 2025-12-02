@extends('frontend.layouts.app')

@section('title', 'Laporan Keuangan')

@section('content')
<div class="container my-5">
    <h1 class="mb-4">Laporan Keuangan RT/RW</h1>

    <div class="row">
        @forelse($laporan as $item)
        <div class="col-md-6 mb-4">
            <div class="card">
                <div class="card-body">
                    <span class="badge bg-{{ $item->periode == 'bulanan' ? 'primary' : 'success' }}">
                        {{ ucfirst($item->periode) }}
                    </span>
                    <h5 class="card-title mt-2">{{ $item->judul }}</h5>
                    <p class="text-muted">
                        @if($item->periode == 'bulanan')
                            {{ $item->getNamaBulan() }} {{ $item->tahun }}
                        @else
                            Tahun {{ $item->tahun }}
                        @endif
                    </p>
                    <table class="table table-sm">
                        <tr>
                            <td>Saldo Awal</td>
                            <td class="text-end">Rp {{ number_format($item->saldo_awal, 0, ',', '.') }}</td>
                        </tr>
                        <tr>
                            <td>Pemasukan</td>
                            <td class="text-end text-success">Rp {{ number_format($item->pemasukan, 0, ',', '.') }}</td>
                        </tr>
                        <tr>
                            <td>Pengeluaran</td>
                            <td class="text-end text-danger">Rp {{ number_format($item->pengeluaran, 0, ',', '.') }}</td>
                        </tr>
                        <tr class="fw-bold">
                            <td>Saldo Akhir</td>
                            <td class="text-end">Rp {{ number_format($item->saldo_akhir, 0, ',', '.') }}</td>
                        </tr>
                    </table>
                    <a href="{{ route('laporan-keuangan.show', $item->id) }}" class="btn btn-primary btn-sm">Detail</a>
                </div>
            </div>
        </div>
        @empty
        <div class="col-12">
            <div class="alert alert-info">Belum ada laporan keuangan.</div>
        </div>
        @endforelse
    </div>

    <div class="mt-4">
        {{ $laporan->links() }}
    </div>
</div>
@endsection
