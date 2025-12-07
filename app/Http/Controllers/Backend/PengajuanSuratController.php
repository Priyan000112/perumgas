<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\PengajuanSurat;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;

class PengajuanSuratController extends Controller
{
    public function index()
    {
        $pengajuan = PengajuanSurat::with('user')
            ->latest()
            ->paginate(15);

        return view('backend.pengajuan-surat.index', compact('pengajuan'));
    }

    public function show(PengajuanSurat $pengajuanSurat)
    {
        $pengajuanSurat->load('user', 'approver');
        return view('backend.pengajuan-surat.show', compact('pengajuanSurat'));
    }

    public function approve(Request $request, PengajuanSurat $pengajuanSurat)
    {
        $validated = $request->validate([
            'catatan_admin' => 'nullable|string',
        ]);

        $pengajuanSurat->update([
            'status' => 'disetujui',
            'catatan_admin' => $validated['catatan_admin'] ?? null,
            'tanggal_disetujui' => now(),
            'disetujui_oleh' => auth()->id(),
        ]);

        return redirect()->route('backend.pengajuan-surat.index')
            ->with('success', 'Pengajuan surat berhasil disetujui!');
    }

    public function reject(Request $request, PengajuanSurat $pengajuanSurat)
    {
        $validated = $request->validate([
            'catatan_admin' => 'required|string',
        ]);

        $pengajuanSurat->update([
            'status' => 'ditolak',
            'catatan_admin' => $validated['catatan_admin'],
            'tanggal_disetujui' => now(),
            'disetujui_oleh' => auth()->id(),
        ]);

        return redirect()->route('backend.pengajuan-surat.index')
            ->with('success', 'Pengajuan surat ditolak!');
    }

    public function print(PengajuanSurat $pengajuanSurat)
    {
        if ($pengajuanSurat->status !== 'disetujui') {
            abort(403, 'Surat belum disetujui');
        }

        $pengajuanSurat->load('user', 'approver');

        $pdf = Pdf::loadView('backend.pengajuan-surat.pdf', compact('pengajuanSurat'));

        // Clean filename - remove / and \ characters
        $filename = 'surat-' . str_replace(['/', '\\'], '-', $pengajuanSurat->nomor_surat) . '.pdf';

        return $pdf->download($filename);
    }
}
