<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\LearningCategory;
use App\Models\LearningContent;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;

class AdminRuangBelajarContentController extends Controller
{
    public function index(Request $request)
    {
        $query = LearningContent::with('category');

        if ($request->filled('category_id')) {
            $query->where('category_id', $request->category_id);
        }

        if ($request->filled('search')) {
            $query->where('title', 'like', '%' . $request->search . '%');
        }

        $contents = $query->orderBy('category_id')->orderBy('sort_order')->paginate(15);
        $categories = LearningCategory::orderBy('name')->get();

        return view('admin.ruang-belajar.contents.index', compact('contents', 'categories'));
    }

    public function create()
    {
        $categories = LearningCategory::orderBy('name')->get();
        return view('admin.ruang-belajar.contents.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'category_id' => 'required|exists:learning_categories,id',
            'title' => 'required|string|max:255',
            'content_type' => 'required|in:soal,inspirasi,video,lainnya',
            'body' => 'nullable|string',
            'file' => 'nullable|file|mimes:pdf,doc,docx,ppt,pptx,zip,jpeg,png,jpg|max:10240', // 10MB max
            'link_url' => 'nullable|url|max:1000',
            'status' => 'required|in:draft,published',
            'sort_order' => 'required|integer|min:0',
        ]);

        $filePath = null;
        if ($request->hasFile('file')) {
            $filePath = $request->file('file')->store('contents', 'public');
        }

        LearningContent::create([
            'category_id' => $request->category_id,
            'title' => $request->title,
            'slug' => Str::slug($request->title) . '-' . Str::random(5), // ensure unique slug
            'content_type' => $request->content_type,
            'body' => $request->body,
            'file_path' => $filePath,
            'link_url' => $request->link_url,
            'status' => $request->status,
            'published_at' => $request->status === 'published' ? now() : null,
            'sort_order' => $request->sort_order,
        ]);

        return redirect()->route('admin.ruang-belajar-contents.index')->with('success', 'Konten materi berhasil ditambahkan.');
    }

    public function edit($id)
    {
        $content = LearningContent::findOrFail($id);
        $categories = LearningCategory::orderBy('name')->get();

        return view('admin.ruang-belajar.contents.edit', compact('content', 'categories'));
    }

    public function update(Request $request, $id)
    {
        $content = LearningContent::findOrFail($id);

        $request->validate([
            'category_id' => 'required|exists:learning_categories,id',
            'title' => 'required|string|max:255',
            'content_type' => 'required|in:soal,inspirasi,video,lainnya',
            'body' => 'nullable|string',
            'file' => 'nullable|file|mimes:pdf,doc,docx,ppt,pptx,zip,jpeg,png,jpg|max:10240',
            'link_url' => 'nullable|url|max:1000',
            'status' => 'required|in:draft,published',
            'sort_order' => 'required|integer|min:0',
        ]);

        $filePath = $content->file_path;
        if ($request->hasFile('file')) {
            // Delete old file
            if ($content->file_path) {
                Storage::disk('public')->delete($content->file_path);
            }
            $filePath = $request->file('file')->store('contents', 'public');
        }

        $publishedAt = $content->published_at;
        if ($request->status === 'published' && $content->status !== 'published') {
            $publishedAt = now();
        }

        $content->update([
            'category_id' => $request->category_id,
            'title' => $request->title,
            'slug' => Str::slug($request->title) . '-' . Str::random(5),
            'content_type' => $request->content_type,
            'body' => $request->body,
            'file_path' => $filePath,
            'link_url' => $request->link_url,
            'status' => $request->status,
            'published_at' => $publishedAt,
            'sort_order' => $request->sort_order,
        ]);

        return redirect()->route('admin.ruang-belajar-contents.index')->with('success', 'Konten materi berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $content = LearningContent::findOrFail($id);

        if ($content->file_path) {
            Storage::disk('public')->delete($content->file_path);
        }

        $content->delete();

        return redirect()->route('admin.ruang-belajar-contents.index')->with('success', 'Konten materi berhasil dihapus.');
    }

    public function reorder(Request $request)
    {
        $request->validate([
            'orders' => 'required|array',
            'orders.*.id' => 'required|exists:learning_contents,id',
            'orders.*.sort_order' => 'required|integer|min:0',
        ]);

        foreach ($request->orders as $order) {
            LearningContent::where('id', $order['id'])->update(['sort_order' => $order['sort_order']]);
        }

        return response()->json(['success' => true]);
    }
}
