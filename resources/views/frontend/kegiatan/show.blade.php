@extends('frontend.layouts.app')

@section('title', $kegiatan->nama_kegiatan)

@section('content')
<div class="container my-5">
    <div class="row">
        <div class="col-lg-8 mx-auto">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('home') }}">Beranda</a></li>
                    <li class="breadcrumb-item"><a href="{{ route('kegiatan.index') }}">Kegiatan</a></li>
                    <li class="breadcrumb-item active">{{ $kegiatan->nama_kegiatan }}</li>
                </ol>
            </nav>

            <span class="badge bg-{{ $kegiatan->status == 'akan_datang' ? 'primary' : ($kegiatan->status == 'berlangsung' ? 'success' : 'secondary') }}">
                {{ ucfirst(str_replace('_', ' ', $kegiatan->status)) }}
            </span>
            <h1 class="mt-2">{{ $kegiatan->nama_kegiatan }}</h1>

            @if($kegiatan->gambar)
                <img src="{{ str_starts_with($kegiatan->gambar, 'http') ? $kegiatan->gambar : asset('storage/' . $kegiatan->gambar) }}" class="img-fluid rounded mb-4" alt="{{ $kegiatan->nama_kegiatan }}">
            @endif

            <div class="card mb-4">
                <div class="card-body">
                    <h5>Informasi Kegiatan</h5>
                    <table class="table table-borderless">
                        <tr>
                            <td width="150"><i class="fas fa-calendar-alt"></i> Tanggal Mulai</td>
                            <td>: {{ $kegiatan->tanggal_mulai->format('d M Y, H:i') }}</td>
                        </tr>
                        @if($kegiatan->tanggal_selesai)
                        <tr>
                            <td><i class="fas fa-calendar-check"></i> Tanggal Selesai</td>
                            <td>: {{ $kegiatan->tanggal_selesai->format('d M Y, H:i') }}</td>
                        </tr>
                        @endif
                        <tr>
                            <td><i class="fas fa-map-marker-alt"></i> Lokasi</td>
                            <td>: {{ $kegiatan->lokasi }}</td>
                        </tr>
                    </table>
                </div>
            </div>

            <div class="content">
                <h5>Deskripsi</h5>
                {!! nl2br(e($kegiatan->deskripsi)) !!}
            </div>

            <div class="mt-4">
                <a href="{{ route('kegiatan.index') }}" class="btn btn-secondary">Kembali</a>
            </div>
        </div>
    </div>
</div>
@endsection
