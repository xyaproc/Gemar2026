<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Program;
use Illuminate\Support\Str;

class ProgramController extends Controller
{
    

    public function index()
    {
        $programs = Program::orderBy('created_at', 'desc')->get();
        return view('admin.programs.index', compact('programs'));
    }

    public function create()
    {
        return view('admin.programs.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'required|string',
            'photo' => 'nullable', // Allow file upload or text URL
            'target' => 'required|integer|min:0',
            'status' => 'required|in:active,inactive',
        ]);

        $photoPath = null;
        if ($request->hasFile('photo')) {
            $photoPath = '/storage/' . $request->file('photo')->store('programs', 'public');
        } elseif ($request->photo_url) {
            $photoPath = $request->photo_url;
        }

        Program::create([
            'name' => $request->name,
            'slug' => Str::slug($request->name) . '-' . rand(100, 999),
            'description' => $request->description,
            'photo' => $photoPath,
            'target' => $request->target,
            'status' => $request->status,
        ]);

        return redirect()->route('admin.programs.index')->with('success', 'Program berhasil ditambahkan.');
    }

    public function edit(Program $program)
    {
        return view('admin.programs.edit', compact('program'));
    }

    public function update(Request $request, Program $program)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'required|string',
            'target' => 'required|integer|min:0',
            'status' => 'required|in:active,inactive',
        ]);

        $photoPath = $program->photo;
        if ($request->hasFile('photo')) {
            $photoPath = '/storage/' . $request->file('photo')->store('programs', 'public');
        } elseif ($request->photo_url) {
            $photoPath = $request->photo_url;
        }

        $program->update([
            'name' => $request->name,
            'slug' => Str::slug($request->name) . '-' . $program->id,
            'description' => $request->description,
            'photo' => $photoPath,
            'target' => $request->target,
            'status' => $request->status,
        ]);

        return redirect()->route('admin.programs.index')->with('success', 'Program berhasil diperbarui.');
    }

    public function destroy(Program $program)
    {
        $program->delete();
        return redirect()->route('admin.programs.index')->with('success', 'Program berhasil dihapus.');
    }
}
