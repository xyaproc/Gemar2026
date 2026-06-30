<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\News;
use Illuminate\Support\Str;

class NewsController extends Controller
{
    

    public function index()
    {
        $news = News::with('author')->orderBy('created_at', 'desc')->get();
        return view('admin.news.index', compact('news'));
    }

    public function create()
    {
        return view('admin.news.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'content' => 'required|string',
            'photo' => 'nullable',
            'status' => 'required|in:draft,published',
        ]);

        $photoPath = null;
        if ($request->hasFile('photo')) {
            $photoPath = '/storage/' . $request->file('photo')->store('news', 'public');
        } elseif ($request->photo_url) {
            $photoPath = $request->photo_url;
        }

        News::create([
            'title' => $request->title,
            'slug' => Str::slug($request->title) . '-' . rand(100, 999),
            'content' => $request->content,
            'photo' => $photoPath,
            'author_id' => auth()->user()->id,
            'status' => $request->status,
            'published_at' => $request->status === 'published' ? now() : null,
        ]);

        return redirect()->route('admin.news.index')->with('success', 'Berita berhasil ditambahkan.');
    }

    public function edit(News $news)
    {
        return view('admin.news.edit', compact('news'));
    }

    public function update(Request $request, News $news)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'content' => 'required|string',
            'status' => 'required|in:draft,published',
        ]);

        $photoPath = $news->photo;
        if ($request->hasFile('photo')) {
            $photoPath = '/storage/' . $request->file('photo')->store('news', 'public');
        } elseif ($request->photo_url) {
            $photoPath = $request->photo_url;
        }

        $news->update([
            'title' => $request->title,
            'slug' => Str::slug($request->title) . '-' . $news->id,
            'content' => $request->content,
            'photo' => $photoPath,
            'status' => $request->status,
            'published_at' => $request->status === 'published' && !$news->published_at ? now() : $news->published_at,
        ]);

        return redirect()->route('admin.news.index')->with('success', 'Berita berhasil diperbarui.');
    }

    public function destroy(News $news)
    {
        $news->delete();
        return redirect()->route('admin.news.index')->with('success', 'Berita berhasil dihapus.');
    }
}
