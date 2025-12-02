<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Kegiatan;

class KegiatanController extends Controller
{
    public function index()
    {
        $kegiatan = Kegiatan::latest()
            ->paginate(9);

        return view('frontend.kegiatan.index', compact('kegiatan'));
    }

    public function show($id)
    {
        $kegiatan = Kegiatan::findOrFail($id);

        return view('frontend.kegiatan.show', compact('kegiatan'));
    }
}
