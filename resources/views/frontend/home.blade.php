@extends('frontend.layouts.app')

@section('title', 'Beranda - RT/RW Management')

@section('content')
<!-- Hero Section with Purple Gradient -->
<div style="position: relative; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); min-height: 70vh; display: flex; align-items: center;">
    <div style="position: absolute; top: 0; left: 0; right: 0; bottom: 0; background: linear-gradient(135deg, rgba(102, 126, 234, 0.85) 0%, rgba(118, 75, 162, 0.85) 100%);"></div>
    <div class="container position-relative" style="z-index: 2;">
        <div class="row align-items-center">
            <div class="col-lg-8 mx-auto text-center text-white">
                <div style="animation: fadeInUp 1s ease-out;">
                    <h1 class="display-3 fw-bold mb-4" style="text-shadow: 2px 2px 8px rgba(0,0,0,0.3);">Selamat Datang di Website RT/RW</h1>
                    <p class="lead mb-4 fs-4" style="text-shadow: 1px 1px 4px rgba(0,0,0,0.3);">Sistem informasi dan administrasi untuk warga RT/RW</p>
                    @auth
                        <a href="{{ route('pengajuan-surat.create') }}" class="btn btn-lg me-3" style="background: white; color: #667eea; font-weight: 700; padding: 14px 32px; border-radius: 50px; box-shadow: 0 8px 20px rgba(0,0,0,0.2); transition: all 0.3s;" onmouseover="this.style.transform='translateY(-3px)'; this.style.boxShadow='0 12px 30px rgba(0,0,0,0.3)';" onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='0 8px 20px rgba(0,0,0,0.2)';">
                            <i class="fas fa-paper-plane me-2"></i>Ajukan Surat
                        </a>
                    @else
                        <a href="{{ route('login') }}" class="btn btn-lg me-3" style="background: white; color: #667eea; font-weight: 700; padding: 14px 32px; border-radius: 50px; box-shadow: 0 8px 20px rgba(0,0,0,0.2); transition: all 0.3s;" onmouseover="this.style.transform='translateY(-3px)'; this.style.boxShadow='0 12px 30px rgba(0,0,0,0.3)';" onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='0 8px 20px rgba(0,0,0,0.2)';">
                            <i class="fas fa-sign-in-alt me-2"></i>Login
                        </a>
                        <a href="{{ route('register') }}" class="btn btn-lg" style="background: transparent; color: white; border: 2px solid white; font-weight: 700; padding: 14px 32px; border-radius: 50px; transition: all 0.3s;" onmouseover="this.style.background='white'; this.style.color='#667eea';" onmouseout="this.style.background='transparent'; this.style.color='white';">
                            <i class="fas fa-user-plus me-2"></i>Daftar
                        </a>
                    @endauth
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Features Section with Monas Background -->
<div style="position: relative; background-image: url('{{ asset('images/monas.jpg') }}'); background-size: cover; background-position: center; background-attachment: fixed; padding: 80px 0;">
    <div style="position: absolute; top: 0; left: 0; right: 0; bottom: 0; background: linear-gradient(135deg, rgba(102, 126, 234, 0.92) 0%, rgba(118, 75, 162, 0.92) 100%);"></div>
    <div class="container position-relative" style="z-index: 2;">
        <div class="row">
            <div class="col-md-4 mb-4">
                <div class="card h-100" style="border: none; border-radius: 20px; box-shadow: 0 10px 40px rgba(0,0,0,0.15); transition: all 0.3s; background: white;" onmouseover="this.style.transform='translateY(-10px)'; this.style.boxShadow='0 15px 50px rgba(0,0,0,0.25)';" onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='0 10px 40px rgba(0,0,0,0.15)';">
                    <div class="card-body text-center p-4">
                        <div style="width: 80px; height: 80px; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); border-radius: 50%; display: inline-flex; align-items: center; justify-content: center; margin-bottom: 20px;">
                            <i class="fas fa-newspaper" style="font-size: 32px; color: white;"></i>
                        </div>
                        <h5 class="card-title mt-3 fw-bold">Berita & Pengumuman</h5>
                        <p class="card-text text-muted">Informasi terbaru seputar kegiatan RT/RW</p>
                        <a href="{{ route('berita.index') }}" class="btn btn-primary" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); border: none; border-radius: 50px; padding: 10px 30px; font-weight: 600;">Lihat Berita</a>
                    </div>
                </div>
            </div>
            <div class="col-md-4 mb-4">
                <div class="card h-100" style="border: none; border-radius: 20px; box-shadow: 0 10px 40px rgba(0,0,0,0.15); transition: all 0.3s; background: white;" onmouseover="this.style.transform='translateY(-10px)'; this.style.boxShadow='0 15px 50px rgba(0,0,0,0.25)';" onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='0 10px 40px rgba(0,0,0,0.15)';">
                    <div class="card-body text-center p-4">
                        <div style="width: 80px; height: 80px; background: linear-gradient(135deg, #4ECDC4 0%, #44A08D 100%); border-radius: 50%; display: inline-flex; align-items: center; justify-content: center; margin-bottom: 20px;">
                            <i class="fas fa-chart-line" style="font-size: 32px; color: white;"></i>
                        </div>
                        <h5 class="card-title mt-3 fw-bold">Laporan Keuangan</h5>
                        <p class="card-text text-muted">Transparansi keuangan RT/RW</p>
                        <a href="{{ route('laporan-keuangan.index') }}" class="btn btn-success" style="background: linear-gradient(135deg, #4ECDC4 0%, #44A08D 100%); border: none; border-radius: 50px; padding: 10px 30px; font-weight: 600;">Lihat Laporan</a>
                    </div>
                </div>
            </div>
            <div class="col-md-4 mb-4">
                <div class="card h-100" style="border: none; border-radius: 20px; box-shadow: 0 10px 40px rgba(0,0,0,0.15); transition: all 0.3s; background: white;" onmouseover="this.style.transform='translateY(-10px)'; this.style.boxShadow='0 15px 50px rgba(0,0,0,0.25)';" onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='0 10px 40px rgba(0,0,0,0.15)';">
                    <div class="card-body text-center p-4">
                        <div style="width: 80px; height: 80px; background: linear-gradient(135deg, #FFD93D 0%, #F6D365 100%); border-radius: 50%; display: inline-flex; align-items: center; justify-content: center; margin-bottom: 20px;">
                            <i class="fas fa-file-signature" style="font-size: 32px; color: #2D3436;"></i>
                        </div>
                        <h5 class="card-title mt-3 fw-bold">Pengajuan Surat</h5>
                        <p class="card-text text-muted">Ajukan surat domisili, pengantar, dll</p>
                        @auth
                            <a href="{{ route('pengajuan-surat.create') }}" class="btn btn-warning" style="background: linear-gradient(135deg, #FFD93D 0%, #F6D365 100%); border: none; border-radius: 50px; padding: 10px 30px; font-weight: 600; color: #2D3436;">Ajukan Surat</a>
                        @else
                            <a href="{{ route('login') }}" class="btn btn-warning" style="background: linear-gradient(135deg, #FFD93D 0%, #F6D365 100%); border: none; border-radius: 50px; padding: 10px 30px; font-weight: 600; color: #2D3436;">Login Dulu</a>
                        @endauth
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Content Section -->
<div style="background: #f8f9fa; padding: 60px 0;">
    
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
