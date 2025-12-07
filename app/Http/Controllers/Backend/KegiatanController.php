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
                // Check if Cloudinary is configured via environment variables
                if (env('CLOUDINARY_CLOUD_NAME') && env('CLOUDINARY_API_KEY') && env('CLOUDINARY_API_SECRET')) {
                    $uploadedFileUrl = Cloudinary::upload($request->file('gambar')->getRealPath(), [
                        'folder' => 'rtrw/kegiatan'
                    ])->getSecurePath();
                    $validated['gambar'] = $uploadedFileUrl;
                    \Log::info('Cloudinary upload success: ' . $uploadedFileUrl);
                } else {
                    // Cloudinary not configured, use local storage
                    \Log::warning('Cloudinary not configured, using local storage');
                    $validated['gambar'] = $request->file('gambar')->store('kegiatan', 'public');
                }
            } catch (\Exception $e) {
                // Fallback to local storage if Cloudinary fails
                \Log::error('Cloudinary upload failed: ' . $e->getMessage());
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
                // Check if Cloudinary is configured via environment variables
                if (env('CLOUDINARY_CLOUD_NAME') && env('CLOUDINARY_API_KEY') && env('CLOUDINARY_API_SECRET')) {
                    $uploadedFileUrl = Cloudinary::upload($request->file('gambar')->getRealPath(), [
                        'folder' => 'rtrw/kegiatan'
                    ])->getSecurePath();
                    $validated['gambar'] = $uploadedFileUrl;
                    \Log::info('Cloudinary upload success: ' . $uploadedFileUrl);
                } else {
                    // Cloudinary not configured, use local storage
                    \Log::warning('Cloudinary not configured, using local storage');
                    $validated['gambar'] = $request->file('gambar')->store('kegiatan', 'public');
                }
            } catch (\Exception $e) {
                // Fallback to local storage if Cloudinary fails
                \Log::error('Cloudinary upload failed: ' . $e->getMessage());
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
