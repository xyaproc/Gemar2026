<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Partner;

class PartnerController extends Controller
{
    

    public function index()
    {
        $partners = Partner::orderBy('created_at', 'desc')->get();
        return view('admin.partners.index', compact('partners'));
    }

    public function create()
    {
        return view('admin.partners.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'logo' => 'required|string', // URL or local path
            'website_url' => 'nullable|url',
            'is_active' => 'required|boolean',
        ]);

        Partner::create([
            'name' => $request->name,
            'logo' => $request->logo,
            'website_url' => $request->website_url,
            'is_active' => $request->is_active,
        ]);

        return redirect()->route('admin.partners.index')->with('success', 'Partner berhasil ditambahkan.');
    }

    public function edit(Partner $partner)
    {
        return view('admin.partners.edit', compact('partner'));
    }

    public function update(Request $request, Partner $partner)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'logo' => 'required|string',
            'website_url' => 'nullable|url',
            'is_active' => 'required|boolean',
        ]);

        $partner->update([
            'name' => $request->name,
            'logo' => $request->logo,
            'website_url' => $request->website_url,
            'is_active' => $request->is_active,
        ]);

        return redirect()->route('admin.partners.index')->with('success', 'Partner berhasil diperbarui.');
    }

    public function destroy(Partner $partner)
    {
        $partner->delete();
        return redirect()->route('admin.partners.index')->with('success', 'Partner berhasil dihapus.');
    }
}
