<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\LearningCategory;
use App\Models\LearningContent;

class RuangBelajarController extends Controller
{
    public function index()
    {
        $categories = LearningCategory::withCount(['contents' => function ($q) {
            $q->where('status', 'published');
        }])->get();

        return view('member.ruang-belajar.index', compact('categories'));
    }

    public function category($slug)
    {
        $category = LearningCategory::where('slug', $slug)->firstOrFail();
        
        $contents = $category->contents()
            ->where('status', 'published')
            ->orderBy('sort_order')
            ->paginate(12);

        return view('member.ruang-belajar.category', compact('category', 'contents'));
    }

    public function show($slug)
    {
        $content = LearningContent::where('slug', $slug)
            ->where('status', 'published')
            ->firstOrFail();

        // Get related content in the same category
        $relatedContents = LearningContent::where('category_id', $content->category_id)
            ->where('id', '!=', $content->id)
            ->where('status', 'published')
            ->orderBy('sort_order')
            ->take(5)
            ->get();

        return view('member.ruang-belajar.show', compact('content', 'relatedContents'));
    }
}
