@extends('frontend.layouts.app')

@section('title', 'Beranda - RT/RW Management')

@section('content')
<div class="hero-section-bg" style="background-image: url('{{ asset('images/Jakarta.jpg') }}');">
    <div class="hero-overlay"></div>
    <div class="container position-relative">
        <div class="row align-items-center min-vh-60">
            <div class="col-lg-8 mx-auto text-center">
                <div class="hero-content">
                    <h1 class="display-3 fw-bold mb-4 animate-fade-in">Selamat Datang di Website RT/RW</h1>
                    <p class="lead mb-4 animate-fade-in-delay fs-4">Sistem informasi dan administrasi untuk warga RT/RW</p>
                    @auth
                        <a href="{{ route('pengajuan-surat.create') }}" class="btn btn-hero btn-lg animate-fade-in-delay-2 me-3">
                            <i class="fas fa-paper-plane me-2"></i>Ajukan Surat
                        </a>
                    @else
                        <a href="{{ route('login') }}" class="btn btn-hero btn-lg animate-fade-in-delay-2 me-3">
                            <i class="fas fa-sign-in-alt me-2"></i>Login
                        </a>
                        <a href="{{ route('register') }}" class="btn btn-hero-outline btn-lg animate-fade-in-delay-2">
                            <i class="fas fa-user-plus me-2"></i>Daftar
                        </a>
                    @endauth
                </div>
            </div>
        </div>
    </div>
</div>

<div class="features-section">
    <div class="features-overlay"></div>
    <div class="container my-5 position-relative">
        <div class="row">
            <div class="col-md-4 mb-4">
                <div class="card h-100 feature-card">
                    <div class="card-body text-center">
                        <i class="fas fa-newspaper display-4 text-primary"></i>
                        <h5 class="card-title mt-3">Berita & Pengumuman</h5>
                        <p class="card-text">Informasi terbaru seputar kegiatan RT/RW</p>
                        <a href="{{ route('berita.index') }}" class="btn btn-primary">Lihat Berita</a>
                    </div>
                </div>
            </div>
            <div class="col-md-4 mb-4">
                <div class="card h-100 feature-card">
                    <div class="card-body text-center">
                        <i class="fas fa-chart-line display-4 text-success"></i>
                        <h5 class="card-title mt-3">Laporan Keuangan</h5>
                        <p class="card-text">Transparansi keuangan RT/RW</p>
                        <a href="{{ route('laporan-keuangan.index') }}" class="btn btn-success">Lihat Laporan</a>
                    </div>
                </div>
            </div>
            <div class="col-md-4 mb-4">
                <div class="card h-100 feature-card">
                    <div class="card-body text-center">
                        <i class="fas fa-file-signature display-4 text-warning"></i>
                        <h5 class="card-title mt-3">Pengajuan Surat</h5>
                        <p class="card-text">Ajukan surat domisili, pengantar, dll</p>
                        @auth
                            <a href="{{ route('pengajuan-surat.create') }}" class="btn btn-warning">Ajukan Surat</a>
                        @else
                            <a href="{{ route('login') }}" class="btn btn-warning">Login Dulu</a>
                        @endauth
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="content-section">
    
    @if($beritaTerbaru->count() > 0)
    <div class="container my-5 position-relative">
        <h2 class="mb-4 text-center">Berita Terbaru</h2>
        <div class="row">
            @foreach($beritaTerbaru as $berita)
            <div class="col-md-4 mb-4">
                <div class="card h-100 feature-card">
                    @if($berita->gambar)
                        <img src="{{ asset('storage/' . $berita->gambar) }}" class="card-img-top" alt="{{ $berita->judul }}">
                    @endif
                    <div class="card-body">
                        <span class="badge bg-{{ $berita->kategori == 'pengumuman' ? 'warning' : 'info' }}">
                            {{ ucfirst($berita->kategori) }}
                        </span>
                        <h5 class="card-title mt-2">{{ $berita->judul }}</h5>
                        <p class="card-text">{{ Str::limit(strip_tags($berita->konten), 100) }}</p>
                        <a href="{{ route('berita.show', $berita->slug) }}" class="btn btn-sm btn-primary">Baca Selengkapnya</a>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
    @endif

    @if($kegiatanMendatang->count() > 0)
    <div class="container my-5 position-relative">
    <h2 class="mb-4">Kegiatan Mendatang</h2>
    <div class="row">
        @foreach($kegiatanMendatang as $kegiatan)
        <div class="col-md-4 mb-4">
            <div class="card h-100">
                @if($kegiatan->gambar)
                    <img src="{{ asset('storage/' . $kegiatan->gambar) }}" class="card-img-top" alt="{{ $kegiatan->nama_kegiatan }}">
                @endif
                <div class="card-body">
                    <h5 class="card-title">{{ $kegiatan->nama_kegiatan }}</h5>
                    <p class="card-text">
                        <i class="fas fa-calendar-alt"></i> {{ $kegiatan->tanggal_mulai->format('d M Y, H:i') }}<br>
                        <i class="fas fa-map-marker-alt"></i> {{ $kegiatan->lokasi }}
                    </p>
                    <a href="{{ route('kegiatan.show', $kegiatan->id) }}" class="btn btn-sm btn-primary">Detail</a>
                </div>
            </div>
        </div>
        @endforeach
    </div>
</div>
@endif

</div>
@endsection
