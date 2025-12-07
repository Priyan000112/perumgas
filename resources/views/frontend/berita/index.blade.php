@extends('frontend.layouts.app')

@section('title', 'Berita & Pengumuman')

@section('content')
<div class="container my-5">
    <h1 class="mb-4">Berita & Pengumuman</h1>

    <div class="row">
        @forelse($berita as $item)
        <div class="col-md-6 mb-4">
            <div class="card h-100">
                @if($item->gambar)
                    <img src="{{ str_starts_with($item->gambar, 'http') ? $item->gambar : asset('storage/' . $item->gambar) }}" class="card-img-top" alt="{{ $item->judul }}">
                @endif
                <div class="card-body">
                    <span class="badge bg-{{ $item->kategori == 'pengumuman' ? 'warning' : 'info' }}">
                        {{ ucfirst($item->kategori) }}
                    </span>
                    <h5 class="card-title mt-2">{{ $item->judul }}</h5>
                    <p class="text-muted small">
                        <i class="fas fa-calendar-alt"></i> {{ $item->created_at->format('d M Y') }}
                    </p>
                    <p class="card-text">{{ Str::limit(strip_tags($item->konten), 150) }}</p>
                    <a href="{{ route('berita.show', $item->slug) }}" class="btn btn-primary">Baca Selengkapnya</a>
                </div>
            </div>
        </div>
        @empty
        <div class="col-12">
            <div class="alert alert-info">Belum ada berita atau pengumuman.</div>
        </div>
        @endforelse
    </div>

    <div class="mt-4">
        {{ $berita->links() }}
    </div>
</div>
@endsection
