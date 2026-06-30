<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\TeamMember;

class TeamMemberController extends Controller
{
    public function index()
    {
        $members = TeamMember::orderBy('order')->get();
        return view('admin.team_members.index', compact('members'));
    }

    public function create()
    {
        return view('admin.team_members.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'position' => 'required|string|max:255',
            'photo' => 'nullable|string',
            'category' => 'required|in:founder,board,staff',
            'order' => 'required|integer|min:1',
            'is_active' => 'required|boolean',
        ]);

        TeamMember::create([
            'name' => $request->name,
            'position' => $request->position,
            'photo' => $request->photo,
            'category' => $request->category,
            'order' => $request->order,
            'is_active' => $request->is_active,
        ]);

        return redirect()->route('admin.team-members.index')->with('success', 'Anggota pengurus berhasil ditambahkan.');
    }

    public function edit(TeamMember $teamMember)
    {
        return view('admin.team_members.edit', compact('teamMember'));
    }

    public function update(Request $request, TeamMember $teamMember)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'position' => 'required|string|max:255',
            'category' => 'required|in:founder,board,staff',
            'order' => 'required|integer|min:1',
            'is_active' => 'required|boolean',
        ]);

        $photoPath = $teamMember->photo;
        if ($request->has('photo')) {
            $photoPath = $request->photo;
        }

        $teamMember->update([
            'name' => $request->name,
            'position' => $request->position,
            'photo' => $photoPath,
            'category' => $request->category,
            'order' => $request->order,
            'is_active' => $request->is_active,
        ]);

        return redirect()->route('admin.team-members.index')->with('success', 'Anggota pengurus berhasil diperbarui.');
    }

    public function destroy(TeamMember $teamMember)
    {
        $teamMember->delete();
        return redirect()->route('admin.team-members.index')->with('success', 'Anggota pengurus berhasil dihapus.');
    }
}
