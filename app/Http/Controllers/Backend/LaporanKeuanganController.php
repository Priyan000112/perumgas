<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\LaporanKeuangan;
use Illuminate\Http\Request;

class LaporanKeuanganController extends Controller
{
    public function index()
    {
        $laporan = LaporanKeuangan::latest()->paginate(10);
        return view('backend.laporan-keuangan.index', compact('laporan'));
    }

    public function create()
    {
        return view('backend.laporan-keuangan.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'judul' => 'required|string|max:255',
            'periode' => 'required|in:bulanan,tahunan',
            'bulan' => 'required_if:periode,bulanan|nullable|integer|min:1|max:12',
            'tahun' => 'required|integer|min:2000',
            'saldo_awal' => 'required|numeric|min:0',
            'pemasukan' => 'required|numeric|min:0',
            'pengeluaran' => 'required|numeric|min:0',
            'keterangan' => 'nullable|string',
            'file_lampiran' => 'nullable|file|mimes:pdf,xlsx,xls|max:5120',
        ]);

        $validated['created_by'] = auth()->id();
        $validated['saldo_akhir'] = $validated['saldo_awal'] + $validated['pemasukan'] - $validated['pengeluaran'];

        if ($request->hasFile('file_lampiran')) {
            $validated['file_lampiran'] = $request->file('file_lampiran')->store('laporan', 'public');
        }

        LaporanKeuangan::create($validated);

        return redirect()->route('backend.laporan-keuangan.index')
            ->with('success', 'Laporan keuangan berhasil ditambahkan!');
    }

    public function edit(LaporanKeuangan $laporanKeuangan)
    {
        return view('backend.laporan-keuangan.edit', compact('laporanKeuangan'));
    }

    public function update(Request $request, LaporanKeuangan $laporanKeuangan)
    {
        $validated = $request->validate([
            'judul' => 'required|string|max:255',
            'periode' => 'required|in:bulanan,tahunan',
            'bulan' => 'required_if:periode,bulanan|nullable|integer|min:1|max:12',
            'tahun' => 'required|integer|min:2000',
            'saldo_awal' => 'required|numeric|min:0',
            'pemasukan' => 'required|numeric|min:0',
            'pengeluaran' => 'required|numeric|min:0',
            'keterangan' => 'nullable|string',
            'file_lampiran' => 'nullable|file|mimes:pdf,xlsx,xls|max:5120',
        ]);

        $validated['saldo_akhir'] = $validated['saldo_awal'] + $validated['pemasukan'] - $validated['pengeluaran'];

        if ($request->hasFile('file_lampiran')) {
            $validated['file_lampiran'] = $request->file('file_lampiran')->store('laporan', 'public');
        }

        $laporanKeuangan->update($validated);

        return redirect()->route('backend.laporan-keuangan.index')
            ->with('success', 'Laporan keuangan berhasil diupdate!');
    }

    public function destroy(LaporanKeuangan $laporanKeuangan)
    {
        $laporanKeuangan->delete();

        return redirect()->route('backend.laporan-keuangan.index')
            ->with('success', 'Laporan keuangan berhasil dihapus!');
    }
}
