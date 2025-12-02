@extends('frontend.layouts.app')

@section('title', 'Status Pengajuan Surat')

@section('content')
<div class="container my-5">
    <h1 class="mb-4">Status Pengajuan Surat</h1>

    <div class="card">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>No. Surat</th>
                            <th>Jenis Surat</th>
                            <th>Keperluan</th>
                            <th>Tanggal Ajukan</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($pengajuan as $item)
                        <tr>
                            <td>{{ $item->nomor_surat }}</td>
                            <td>{{ $item->getJenisSuratLabel() }}</td>
                            <td>{{ $item->keperluan }}</td>
                            <td>{{ $item->created_at->format('d M Y') }}</td>
                            <td>
                                @if($item->status == 'pending')
                                    <span class="badge bg-warning">Menunggu</span>
                                @elseif($item->status == 'disetujui')
                                    <span class="badge bg-success">Disetujui</span>
                                @else
                                    <span class="badge bg-danger">Ditolak</span>
                                @endif
                            </td>
                            <td>
                                <button type="button" class="btn btn-sm btn-info" 
                                        data-bs-toggle="modal" data-bs-target="#detailModal{{ $item->id }}">
                                    <i class="fas fa-eye"></i> Detail
                                </button>
                                
                                @if($item->status == 'disetujui')
                                    <a href="{{ route('backend.pengajuan-surat.print', $item->id) }}" 
                                       class="btn btn-sm btn-success" target="_blank">
                                        <i class="fas fa-download"></i> Download
                                    </a>
                                @endif
                                
                                @if($item->status == 'pending')
                                    <form action="{{ route('pengajuan-surat.cancel', $item->id) }}" 
                                          method="POST" class="d-inline"
                                          onsubmit="return confirm('Yakin ingin membatalkan pengajuan ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-danger">
                                            <i class="fas fa-times"></i> Batalkan
                                        </button>
                                    </form>
                                @endif
                            </td>
                        </tr>

                        <!-- Modal Detail -->
                        <div class="modal fade" id="detailModal{{ $item->id }}" tabindex="-1">
                            <div class="modal-dialog">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <h5 class="modal-title">Detail Pengajuan Surat</h5>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                    </div>
                                    <div class="modal-body">
                                        <table class="table table-borderless">
                                            <tr>
                                                <th width="40%">No. Surat</th>
                                                <td>{{ $item->nomor_surat }}</td>
                                            </tr>
                                            <tr>
                                                <th>Jenis Surat</th>
                                                <td>{{ $item->getJenisSuratLabel() }}</td>
                                            </tr>
                                            <tr>
                                                <th>Keperluan</th>
                                                <td>{{ $item->keperluan }}</td>
                                            </tr>
                                            <tr>
                                                <th>Keterangan</th>
                                                <td>{{ $item->keterangan ?? '-' }}</td>
                                            </tr>
                                            <tr>
                                                <th>Tanggal Ajukan</th>
                                                <td>{{ $item->created_at->format('d M Y H:i') }}</td>
                                            </tr>
                                            <tr>
                                                <th>Status</th>
                                                <td>
                                                    @if($item->status == 'pending')
                                                        <span class="badge bg-warning">Menunggu</span>
                                                    @elseif($item->status == 'disetujui')
                                                        <span class="badge bg-success">Disetujui</span>
                                                    @else
                                                        <span class="badge bg-danger">Ditolak</span>
                                                    @endif
                                                </td>
                                            </tr>
                                            @if($item->catatan_admin)
                                            <tr>
                                                <th>Catatan Admin</th>
                                                <td>{{ $item->catatan_admin }}</td>
                                            </tr>
                                            @endif
                                            @if($item->tanggal_diproses)
                                            <tr>
                                                <th>Tanggal Diproses</th>
                                                <td>{{ \Carbon\Carbon::parse($item->tanggal_diproses)->format('d M Y H:i') }}</td>
                                            </tr>
                                            @endif
                                        </table>
                                    </div>
                                    <div class="modal-footer">
                                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
                                    </div>
                                </div>
                            </div>
                        </div>
                        @empty
                        <tr>
                            <td colspan="6" class="text-center">Belum ada pengajuan surat.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="mt-3">
                {{ $pengajuan->links() }}
            </div>
        </div>
    </div>
</div>
@endsection
