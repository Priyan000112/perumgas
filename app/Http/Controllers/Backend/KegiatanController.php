<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\Kegiatan;
use Illuminate\Http\Request;
use CloudinaryLabs\CloudinaryLaravel\Facades\Cloudinary;

class KegiatanController extends Controller
{
    public function index()
    {
        $kegiatan = Kegiatan::latest()->paginate(10);
        return view('backend.kegiatan.index', compact('kegiatan'));
    }

    public function create()
    {
        return view('backend.kegiatan.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_kegiatan' => 'required|string|max:255',
            'deskripsi' => 'required|string',
            'tanggal_mulai' => 'required|date',
            'tanggal_selesai' => 'nullable|date|after_or_equal:tanggal_mulai',
            'lokasi' => 'required|string|max:255',
            'gambar' => 'nullable|image|max:2048',
            'status' => 'required|in:akan_datang,berlangsung,selesai',
        ]);

        $validated['created_by'] = auth()->id();

        if ($request->hasFile('gambar')) {
            try {
                $uploadedFileUrl = Cloudinary::upload($request->file('gambar')->getRealPath(), [
                    'folder' => 'rtrw/kegiatan'
                ])->getSecurePath();
                $validated['gambar'] = $uploadedFileUrl;
            } catch (\Exception $e) {
                // Fallback to local storage if Cloudinary fails
                $validated['gambar'] = $request->file('gambar')->store('kegiatan', 'public');
            }
        }

        Kegiatan::create($validated);

        return redirect()->route('backend.kegiatan.index')
            ->with('success', 'Kegiatan berhasil ditambahkan!');
    }

    public function edit(Kegiatan $kegiatan)
    {
        return view('backend.kegiatan.edit', compact('kegiatan'));
    }

    public function update(Request $request, Kegiatan $kegiatan)
    {
        $validated = $request->validate([
            'nama_kegiatan' => 'required|string|max:255',
            'deskripsi' => 'required|string',
            'tanggal_mulai' => 'required|date',
            'tanggal_selesai' => 'nullable|date|after_or_equal:tanggal_mulai',
            'lokasi' => 'required|string|max:255',
            'gambar' => 'nullable|image|max:2048',
            'status' => 'required|in:akan_datang,berlangsung,selesai',
        ]);

        if ($request->hasFile('gambar')) {
            try {
                $uploadedFileUrl = Cloudinary::upload($request->file('gambar')->getRealPath(), [
                    'folder' => 'rtrw/kegiatan'
                ])->getSecurePath();
                $validated['gambar'] = $uploadedFileUrl;
            } catch (\Exception $e) {
                // Fallback to local storage if Cloudinary fails
                $validated['gambar'] = $request->file('gambar')->store('kegiatan', 'public');
            }
        }

        $kegiatan->update($validated);

        return redirect()->route('backend.kegiatan.index')
            ->with('success', 'Kegiatan berhasil diupdate!');
    }

    public function destroy(Kegiatan $kegiatan)
    {
        $kegiatan->delete();

        return redirect()->route('backend.kegiatan.index')
            ->with('success', 'Kegiatan berhasil dihapus!');
    }
}
