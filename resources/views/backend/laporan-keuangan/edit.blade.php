@extends('backend.layouts.app')

@section('title', 'Edit Laporan Keuangan')

@section('content')
<h1 class="mb-4">Edit Laporan Keuangan</h1>

<div class="card">
    <div class="card-body">
        <form method="POST" action="{{ route('backend.laporan-keuangan.update', $laporanKeuangan->id) }}" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label">Judul <span class="text-danger">*</span></label>
                    <input type="text" name="judul" class="form-control @error('judul') is-invalid @enderror" 
                           value="{{ old('judul', $laporanKeuangan->judul) }}" required>
                    @error('judul')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-3 mb-3">
                    <label class="form-label">Periode <span class="text-danger">*</span></label>
                    <select name="periode" id="periode" class="form-select @error('periode') is-invalid @enderror" required>
                        <option value="bulanan" {{ old('periode', $laporanKeuangan->periode) == 'bulanan' ? 'selected' : '' }}>Bulanan</option>
                        <option value="tahunan" {{ old('periode', $laporanKeuangan->periode) == 'tahunan' ? 'selected' : '' }}>Tahunan</option>
                    </select>
                    @error('periode')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-3 mb-3" id="bulan-field">
                    <label class="form-label">Bulan</label>
                    <select name="bulan" class="form-select @error('bulan') is-invalid @enderror">
                        <option value="">Pilih Bulan</option>
                        @for($i = 1; $i <= 12; $i++)
                            <option value="{{ $i }}" {{ old('bulan', $laporanKeuangan->bulan) == $i ? 'selected' : '' }}>
                                {{ date('F', mktime(0, 0, 0, $i, 1)) }}
                            </option>
                        @endfor
                    </select>
                    @error('bulan')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <div class="row">
                <div class="col-md-3 mb-3">
                    <label class="form-label">Tahun <span class="text-danger">*</span></label>
                    <input type="number" name="tahun" class="form-control @error('tahun') is-invalid @enderror" 
                           value="{{ old('tahun', $laporanKeuangan->tahun) }}" min="2000" required>
                    @error('tahun')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-3 mb-3">
                    <label class="form-label">Saldo Awal <span class="text-danger">*</span></label>
                    <input type="number" name="saldo_awal" class="form-control @error('saldo_awal') is-invalid @enderror" 
                           value="{{ old('saldo_awal', $laporanKeuangan->saldo_awal) }}" min="0" step="0.01" required>
                    @error('saldo_awal')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-3 mb-3">
                    <label class="form-label">Pemasukan <span class="text-danger">*</span></label>
                    <input type="number" name="pemasukan" class="form-control @error('pemasukan') is-invalid @enderror" 
                           value="{{ old('pemasukan', $laporanKeuangan->pemasukan) }}" min="0" step="0.01" required>
                    @error('pemasukan')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-3 mb-3">
                    <label class="form-label">Pengeluaran <span class="text-danger">*</span></label>
                    <input type="number" name="pengeluaran" class="form-control @error('pengeluaran') is-invalid @enderror" 
                           value="{{ old('pengeluaran', $laporanKeuangan->pengeluaran) }}" min="0" step="0.01" required>
                    @error('pengeluaran')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <div class="mb-3">
                <label class="form-label">Keterangan</label>
                <textarea name="keterangan" class="form-control @error('keterangan') is-invalid @enderror" 
                          rows="4">{{ old('keterangan', $laporanKeuangan->keterangan) }}</textarea>
                @error('keterangan')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            @if($laporanKeuangan->file_lampiran)
            <div class="mb-3">
                <label class="form-label">File Lampiran Saat Ini</label><br>
                <a href="{{ asset('storage/' . $laporanKeuangan->file_lampiran) }}" target="_blank">
                    <i class="bi bi-file-earmark"></i> Lihat File
                </a>
            </div>
            @endif

            <div class="mb-3">
                <label class="form-label">File Lampiran Baru (PDF/Excel)</label>
                <input type="file" name="file_lampiran" class="form-control @error('file_lampiran') is-invalid @enderror" 
                       accept=".pdf,.xlsx,.xls">
                @error('file_lampiran')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-primary">Update</button>
                <a href="{{ route('backend.laporan-keuangan.index') }}" class="btn btn-secondary">Batal</a>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
    document.getElementById('periode').addEventListener('change', function() {
        const bulanField = document.getElementById('bulan-field');
        if (this.value === 'tahunan') {
            bulanField.style.display = 'none';
        } else {
            bulanField.style.display = 'block';
        }
    });
</script>
@endpush
