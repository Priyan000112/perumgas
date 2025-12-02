@extends('backend.layouts.app')

@section('title', 'Kelola Kegiatan')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1>Kelola Kegiatan</h1>
    <a href="{{ route('backend.kegiatan.create') }}" class="btn btn-primary">
        <i class="fas fa-plus-circle"></i> Tambah Kegiatan
    </a>
</div>

<div class="card">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th>Nama Kegiatan</th>
                        <th>Tanggal</th>
                        <th>Lokasi</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($kegiatan as $item)
                    <tr>
                        <td>{{ $item->nama_kegiatan }}</td>
                        <td>{{ $item->tanggal_mulai->format('d M Y, H:i') }}</td>
                        <td>{{ $item->lokasi }}</td>
                        <td>
                            <span class="badge bg-{{ $item->status == 'akan_datang' ? 'primary' : ($item->status == 'berlangsung' ? 'success' : 'secondary') }}">
                                {{ ucfirst(str_replace('_', ' ', $item->status)) }}
                            </span>
                        </td>
                        <td>
                            <a href="{{ route('backend.kegiatan.edit', $item->id) }}" class="btn btn-sm btn-warning">
                                <i class="fas fa-edit"></i>
                            </a>
                            <form action="{{ route('backend.kegiatan.destroy', $item->id) }}" method="POST" class="d-inline">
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
                        <td colspan="5" class="text-center">Belum ada kegiatan.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-3">
            {{ $kegiatan->links() }}
        </div>
    </div>
</div>
@endsection
