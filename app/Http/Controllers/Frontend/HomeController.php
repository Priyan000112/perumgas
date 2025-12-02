<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Berita;
use App\Models\Kegiatan;

class HomeController extends Controller
{
    public function index()
    {
        $beritaTerbaru = Berita::where('is_published', true)
            ->latest()
            ->take(3)
            ->get();

        $kegiatanMendatang = Kegiatan::where('status', 'akan_datang')
            ->orderBy('tanggal_mulai')
            ->take(3)
            ->get();

        return view('frontend.home', compact('beritaTerbaru', 'kegiatanMendatang'));
    }
}
