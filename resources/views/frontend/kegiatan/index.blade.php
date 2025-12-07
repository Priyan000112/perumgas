@extends('frontend.layouts.app')

@section('title', 'Kegiatan RT/RW')

@section('content')
<div class="container my-5">
    <h1 class="mb-4">Kegiatan RT/RW</h1>

    <div class="row">
        @forelse($kegiatan as $item)
        <div class="col-md-4 mb-4">
            <div class="card h-100">
                @if($item->gambar)
                    <img src="{{ str_starts_with($item->gambar, 'http') ? $item->gambar : asset('storage/' . $item->gambar) }}" class="card-img-top" alt="{{ $item->nama_kegiatan }}">
                @endif
                <div class="card-body">
                    <span class="badge bg-{{ $item->status == 'akan_datang' ? 'primary' : ($item->status == 'berlangsung' ? 'success' : 'secondary') }}">
                        {{ ucfirst(str_replace('_', ' ', $item->status)) }}
                    </span>
                    <h5 class="card-title mt-2">{{ $item->nama_kegiatan }}</h5>
                    <p class="card-text">
                        <i class="fas fa-calendar-alt"></i> {{ $item->tanggal_mulai->format('d M Y, H:i') }}<br>
                        <i class="fas fa-map-marker-alt"></i> {{ $item->lokasi }}
                    </p>
                    <p class="card-text">{{ Str::limit($item->deskripsi, 100) }}</p>
                    <a href="{{ route('kegiatan.show', $item->id) }}" class="btn btn-primary">Detail</a>
                </div>
            </div>
        </div>
        @empty
        <div class="col-12">
            <div class="alert alert-info">Belum ada kegiatan.</div>
        </div>
        @endforelse
    </div>

    <div class="mt-4">
        {{ $kegiatan->links() }}
    </div>
</div>
@endsection
