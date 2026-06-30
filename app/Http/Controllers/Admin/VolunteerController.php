<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Volunteer;

class VolunteerController extends Controller
{
    

    public function index()
    {
        $volunteers = Volunteer::orderBy('created_at', 'desc')->get();
        return view('admin.volunteers.index', compact('volunteers'));
    }

    public function approve($id)
    {
        $volunteer = Volunteer::findOrFail($id);
        $volunteer->update(['status' => 'approved']);
        return back()->with('success', 'Relawan berhasil disetujui (Approved).');
    }

    public function reject($id)
    {
        $volunteer = Volunteer::findOrFail($id);
        $volunteer->update(['status' => 'rejected']);
        return back()->with('success', 'Relawan ditolak (Rejected).');
    }

    public function destroy($id)
    {
        $volunteer = Volunteer::findOrFail($id);
        $volunteer->delete();
        return back()->with('success', 'Data relawan berhasil dihapus.');
    }
}
