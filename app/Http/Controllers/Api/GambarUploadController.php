<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\tbl_gambar;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class GambarUploadController extends Controller
{
    // helper supaya URL konsisten & Intelephense tidak warning
    private function publicUrl(string $path): string
    {
        /** @var \Illuminate\Filesystem\FilesystemAdapter $disk */
        $disk = Storage::disk('public');
        return $disk->url($path);
    }

    // POST /api/gambars/upload
    public function store(Request $request)
    {
        $validated = $request->validate([
            'file'       => 'required|image|mimes:jpg,jpeg,png,webp|max:2048',
            'nama_gambar' => 'nullable|string|max:255',
            'folder'     => 'nullable|string|max:100',
        ]);

        $file = $request->file('file');

        // folder default: gambars (bisa dipakai semua menu)
        $folder = $validated['folder'] ?? 'gambars';

        // nama file unik (UUID)
        $filename = Str::uuid()->toString() . '.' . $file->getClientOriginalExtension();

        // simpan ke storage/app/public/<folder>/<filename>
        $path = $file->storeAs($folder, $filename, 'public');

        // simpan ke DB
        $gambar = tbl_gambar::create([
            'nama_gambar' => $validated['nama_gambar'] ?? $file->getClientOriginalName(),
            'path'        => $path, // contoh: gambars/uuid.png
        ]);

        return response()->json([
            'message' => 'Upload berhasil',
            'data' => [
                'id'         => $gambar->id,
                'nama_gambar' => $gambar->nama_gambar,
                'path'       => $gambar->path,
                'url'        => $this->publicUrl($gambar->path),
            ],
        ], 201);
    }

    // GET /api/gambars/{id}
    public function show(string $id)
    {
        $gambar = tbl_gambar::findOrFail($id);

        return response()->json([
            'data' => [
                'id'         => $gambar->id,
                'nama_gambar' => $gambar->nama_gambar,
                'path'       => $gambar->path,
                'url'        => $this->publicUrl($gambar->path),
            ]
        ]);
    }

    // DELETE /api/gambars/{id}
    public function destroy(string $id)
    {
        $gambar = tbl_gambar::findOrFail($id);

        /** @var \Illuminate\Filesystem\FilesystemAdapter $disk */
        $disk = Storage::disk('public');

        // hapus file fisik (delete aman walau file tidak ada)
        if ($gambar->path) {
            $disk->delete($gambar->path);
        }

        // hapus record db
        $gambar->delete();

        return response()->json(['message' => 'Gambar berhasil dihapus']);
    }
}
