<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Testimonial;

class TestimonialController extends Controller
{
    

    public function index()
    {
        $testimonials = Testimonial::orderBy('created_at', 'desc')->get();
        return view('admin.testimonials.index', compact('testimonials'));
    }

    public function create()
    {
        return view('admin.testimonials.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'client_name' => 'required|string|max:255',
            'role_or_title' => 'nullable|string|max:255',
            'quote' => 'required|string',
            'photo' => 'nullable|string', // URL or local path
            'rating' => 'required|integer|min:1|max:5',
        ]);

        Testimonial::create([
            'client_name' => $request->client_name,
            'role_or_title' => $request->role_or_title,
            'quote' => $request->quote,
            'photo' => $request->photo,
            'rating' => $request->rating,
        ]);

        return redirect()->route('admin.testimonials.index')->with('success', 'Testimonial berhasil ditambahkan.');
    }

    public function edit(Testimonial $testimonial)
    {
        return view('admin.testimonials.edit', compact('testimonial'));
    }

    public function update(Request $request, Testimonial $testimonial)
    {
        $request->validate([
            'client_name' => 'required|string|max:255',
            'role_or_title' => 'nullable|string|max:255',
            'quote' => 'required|string',
            'rating' => 'required|integer|min:1|max:5',
        ]);

        $photoPath = $testimonial->photo;
        if ($request->photo) {
            $photoPath = $request->photo;
        }

        $testimonial->update([
            'client_name' => $request->client_name,
            'role_or_title' => $request->role_or_title,
            'quote' => $request->quote,
            'photo' => $photoPath,
            'rating' => $request->rating,
        ]);

        return redirect()->route('admin.testimonials.index')->with('success', 'Testimonial berhasil diperbarui.');
    }

    public function destroy(Testimonial $testimonial)
    {
        $testimonial->delete();
        return redirect()->route('admin.testimonials.index')->with('success', 'Testimonial berhasil dihapus.');
    }
}
