@extends('backend.layouts.app')

@section('title', 'Kelola Laporan Keuangan')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1>Kelola Laporan Keuangan</h1>
    <a href="{{ route('backend.laporan-keuangan.create') }}" class="btn btn-primary">
        <i class="fas fa-plus-circle"></i> Tambah Laporan
    </a>
</div>

<div class="card">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th>Judul</th>
                        <th>Periode</th>
                        <th>Tahun</th>
                        <th>Saldo Akhir</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($laporan as $item)
                    <tr>
                        <td>{{ $item->judul }}</td>
                        <td>
                            <span class="badge bg-{{ $item->periode == 'bulanan' ? 'primary' : 'success' }}">
                                {{ ucfirst($item->periode) }}
                            </span>
                            @if($item->periode == 'bulanan')
                                - {{ $item->getNamaBulan() }}
                            @endif
                        </td>
                        <td>{{ $item->tahun }}</td>
                        <td>Rp {{ number_format($item->saldo_akhir, 0, ',', '.') }}</td>
                        <td>
                            <a href="{{ route('backend.laporan-keuangan.edit', $item->id) }}" class="btn btn-sm btn-warning">
                                <i class="fas fa-edit"></i>
                            </a>
                            <form action="{{ route('backend.laporan-keuangan.destroy', $item->id) }}" method="POST" class="d-inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Yakin hapus?')">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="text-center">Belum ada laporan keuangan.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-3">
            {{ $laporan->links() }}
        </div>
    </div>
</div>
@endsection
