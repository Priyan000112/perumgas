<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\PengajuanSurat;
use Illuminate\Http\Request;

class PengajuanSuratController extends Controller
{
    public function create()
    {
        return view('frontend.pengajuan-surat.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'jenis_surat' => 'required|in:domisili,pengantar,keterangan_lainnya',
            'keperluan' => 'required|string|max:255',
            'keterangan' => 'nullable|string',
        ]);

        $validated['user_id'] = auth()->id();

        PengajuanSurat::create($validated);

        return redirect()->route('pengajuan-surat.status')
            ->with('success', 'Pengajuan surat berhasil dikirim!');
    }

    public function status()
    {
        $pengajuan = PengajuanSurat::where('user_id', auth()->id())
            ->latest()
            ->paginate(10);

        return view('frontend.pengajuan-surat.status', compact('pengajuan'));
    }

    public function cancel($id)
    {
        $pengajuan = PengajuanSurat::where('user_id', auth()->id())
            ->where('id', $id)
            ->where('status', 'pending')
            ->firstOrFail();

        $pengajuan->delete();

        return redirect()->route('pengajuan-surat.status')
            ->with('success', 'Pengajuan surat berhasil dibatalkan!');
    }
}
