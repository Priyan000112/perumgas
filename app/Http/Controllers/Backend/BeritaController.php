<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\Berita;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use CloudinaryLabs\CloudinaryLaravel\Facades\Cloudinary;

class BeritaController extends Controller
{
    public function index()
    {
        $berita = Berita::latest()->paginate(10);
        return view('backend.berita.index', compact('berita'));
    }

    public function create()
    {
        return view('backend.berita.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'judul' => 'required|string|max:255',
            'konten' => 'required|string',
            'kategori' => 'required|in:berita,pengumuman',
            'gambar' => 'nullable|image|max:2048',
            'is_published' => 'boolean',
        ]);

        $validated['created_by'] = auth()->id();
        $validated['slug'] = Str::slug($validated['judul']);

        if ($request->hasFile('gambar')) {
            try {
                // Check if Cloudinary is configured via environment variables
                if (env('CLOUDINARY_CLOUD_NAME') && env('CLOUDINARY_API_KEY') && env('CLOUDINARY_API_SECRET')) {
                    $uploadedFileUrl = Cloudinary::upload($request->file('gambar')->getRealPath(), [
                        'folder' => 'rtrw/berita'
                    ])->getSecurePath();
                    $validated['gambar'] = $uploadedFileUrl;
                    \Log::info('Cloudinary upload success: ' . $uploadedFileUrl);
                } else {
                    // Cloudinary not configured, use local storage
                    \Log::warning('Cloudinary not configured, using local storage');
                    $validated['gambar'] = $request->file('gambar')->store('berita', 'public');
                }
            } catch (\Exception $e) {
                // Fallback to local storage if Cloudinary fails
                \Log::error('Cloudinary upload failed: ' . $e->getMessage());
                $validated['gambar'] = $request->file('gambar')->store('berita', 'public');
            }
        }

        Berita::create($validated);

        return redirect()->route('backend.berita.index')
            ->with('success', 'Berita berhasil ditambahkan!');
    }

    public function edit(Berita $berita)
    {
        return view('backend.berita.edit', compact('berita'));
    }

    public function update(Request $request, Berita $berita)
    {
        $validated = $request->validate([
            'judul' => 'required|string|max:255',
            'konten' => 'required|string',
            'kategori' => 'required|in:berita,pengumuman',
            'gambar' => 'nullable|image|max:2048',
            'is_published' => 'boolean',
        ]);

        $validated['slug'] = Str::slug($validated['judul']);

        if ($request->hasFile('gambar')) {
            try {
                // Check if Cloudinary is configured via environment variables
                if (env('CLOUDINARY_CLOUD_NAME') && env('CLOUDINARY_API_KEY') && env('CLOUDINARY_API_SECRET')) {
                    $uploadedFileUrl = Cloudinary::upload($request->file('gambar')->getRealPath(), [
                        'folder' => 'rtrw/berita'
                    ])->getSecurePath();
                    $validated['gambar'] = $uploadedFileUrl;
                    \Log::info('Cloudinary upload success: ' . $uploadedFileUrl);
                } else {
                    // Cloudinary not configured, use local storage
                    \Log::warning('Cloudinary not configured, using local storage');
                    $validated['gambar'] = $request->file('gambar')->store('berita', 'public');
                }
            } catch (\Exception $e) {
                // Fallback to local storage if Cloudinary fails
                \Log::error('Cloudinary upload failed: ' . $e->getMessage());
                $validated['gambar'] = $request->file('gambar')->store('berita', 'public');
            }
        }

        $berita->update($validated);

        return redirect()->route('backend.berita.index')
            ->with('success', 'Berita berhasil diupdate!');
    }

    public function destroy(Berita $berita)
    {
        $berita->delete();

        return redirect()->route('backend.berita.index')
            ->with('success', 'Berita berhasil dihapus!');
    }
}
