<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\LaporanKeuangan;

class LaporanKeuanganController extends Controller
{
    public function index()
    {
        $laporan = LaporanKeuangan::latest()
            ->paginate(12);

        return view('frontend.laporan-keuangan.index', compact('laporan'));
    }

    public function show($id)
    {
        $laporan = LaporanKeuangan::findOrFail($id);

        return view('frontend.laporan-keuangan.show', compact('laporan'));
    }
}
