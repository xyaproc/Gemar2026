<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Gallery;

class GalleryController extends Controller
{
    

    public function index()
    {
        $galleries = Gallery::orderBy('created_at', 'desc')->get();
        return view('admin.galleries.index', compact('galleries'));
    }

    public function create()
    {
        return view('admin.galleries.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'nullable|string|max:255',
            'type' => 'required|in:photo,video',
            'file_path_or_url' => 'required|string',
            'is_featured' => 'required|boolean',
        ]);

        Gallery::create([
            'title' => $request->title,
            'type' => $request->type,
            'file_path_or_url' => $request->file_path_or_url,
            'is_featured' => $request->is_featured,
        ]);

        return redirect()->route('admin.galleries.index')->with('success', 'Item galeri berhasil ditambahkan.');
    }

    public function edit(Gallery $gallery)
    {
        return view('admin.galleries.edit', compact('gallery'));
    }

    public function update(Request $request, Gallery $gallery)
    {
        $request->validate([
            'title' => 'nullable|string|max:255',
            'type' => 'required|in:photo,video',
            'file_path_or_url' => 'required|string',
            'is_featured' => 'required|boolean',
        ]);

        $gallery->update([
            'title' => $request->title,
            'type' => $request->type,
            'file_path_or_url' => $request->file_path_or_url,
            'is_featured' => $request->is_featured,
        ]);

        return redirect()->route('admin.galleries.index')->with('success', 'Item galeri berhasil diperbarui.');
    }

    public function destroy(Gallery $gallery)
    {
        $gallery->delete();
        return redirect()->route('admin.galleries.index')->with('success', 'Item galeri berhasil dihapus.');
    }
}
