<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\PengajuanSurat;
use App\Models\Kegiatan;
use App\Models\Berita;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'total_warga' => User::where('role', 'user')->count(),
            'surat_pending' => PengajuanSurat::where('status', 'pending')->count(),
            'surat_selesai' => PengajuanSurat::whereIn('status', ['disetujui', 'ditolak'])->count(),
            'kegiatan_aktif' => Kegiatan::whereIn('status', ['akan_datang', 'berlangsung'])->count(),
        ];

        $suratTerbaru = PengajuanSurat::with('user')
            ->latest()
            ->take(5)
            ->get();

        return view('backend.dashboard', compact('stats', 'suratTerbaru'));
    }
}
