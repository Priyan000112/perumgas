@extends('frontend.layouts.app')

@section('title', $berita->judul)

@section('content')
<div class="container my-5">
    <div class="row">
        <div class="col-lg-8 mx-auto">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('home') }}">Beranda</a></li>
                    <li class="breadcrumb-item"><a href="{{ route('berita.index') }}">Berita</a></li>
                    <li class="breadcrumb-item active">{{ $berita->judul }}</li>
                </ol>
            </nav>

            <span class="badge bg-{{ $berita->kategori == 'pengumuman' ? 'warning' : 'info' }}">
                {{ ucfirst($berita->kategori) }}
            </span>
            <h1 class="mt-2">{{ $berita->judul }}</h1>
            <p class="text-muted">
                <i class="fas fa-calendar-alt"></i> {{ $berita->created_at->format('d M Y, H:i') }}
                <i class="fas fa-user ms-3"></i> {{ $berita->creator->name }}
            </p>

            @if($berita->gambar)
                <img src="{{ str_starts_with($berita->gambar, 'http') ? $berita->gambar : asset('storage/' . $berita->gambar) }}" class="img-fluid rounded mb-4" alt="{{ $berita->judul }}">
            @endif

            <div class="content">
                {!! nl2br(e($berita->konten)) !!}
            </div>

            <div class="mt-4">
                <a href="{{ route('berita.index') }}" class="btn btn-secondary">Kembali</a>
            </div>
        </div>
    </div>
</div>
@endsection
