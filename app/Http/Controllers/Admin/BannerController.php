<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Banner;

class BannerController extends Controller
{
    

    public function index()
    {
        $banners = Banner::orderBy('order')->get();
        return view('admin.banners.index', compact('banners'));
    }

    public function create()
    {
        return view('admin.banners.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'subtitle' => 'nullable|string|max:255',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:10240',
            'image_url' => 'nullable|string',
            'cta_link' => 'nullable|string|max:255',
            'cta_text' => 'nullable|string|max:100',
            'order' => 'required|integer',
            'is_active' => 'required|boolean',
        ]);

        $imagePath = null;
        if ($request->hasFile('image')) {
            $imagePath = '/storage/' . $request->file('image')->store('banners', 'public');
        } elseif ($request->image_url) {
            $imagePath = $request->image_url;
        }

        Banner::create([
            'title' => $request->title,
            'subtitle' => $request->subtitle,
            'image' => $imagePath,
            'cta_link' => $request->cta_link,
            'cta_text' => $request->cta_text,
            'order' => $request->order,
            'is_active' => $request->is_active,
        ]);

        return redirect()->route('admin.banners.index')->with('success', 'Banner berhasil ditambahkan.');
    }

    public function edit(Banner $banner)
    {
        return view('admin.banners.edit', compact('banner'));
    }

    public function update(Request $request, Banner $banner)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'subtitle' => 'nullable|string|max:255',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:10240',
            'image_url' => 'nullable|string',
            'cta_link' => 'nullable|string|max:255',
            'cta_text' => 'nullable|string|max:100',
            'order' => 'required|integer',
            'is_active' => 'required|boolean',
        ]);

        $imagePath = $banner->image;
        if ($request->hasFile('image')) {
            $imagePath = '/storage/' . $request->file('image')->store('banners', 'public');
        } elseif ($request->image_url) {
            $imagePath = $request->image_url;
        }

        $banner->update([
            'title' => $request->title,
            'subtitle' => $request->subtitle,
            'image' => $imagePath,
            'cta_link' => $request->cta_link,
            'cta_text' => $request->cta_text,
            'order' => $request->order,
            'is_active' => $request->is_active,
        ]);

        return redirect()->route('admin.banners.index')->with('success', 'Banner berhasil diperbarui.');
    }

    public function destroy(Banner $banner)
    {
        $banner->delete();
        return redirect()->route('admin.banners.index')->with('success', 'Banner berhasil dihapus.');
    }
}
