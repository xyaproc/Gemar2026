<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Member;
use App\Models\Setting;
use App\Models\WaGroupLinkLog;

class MemberVerificationController extends Controller
{
    private function getIndonesianProvinces()
    {
        return [
            'Aceh', 'Sumatera Utara', 'Sumatera Barat', 'Riau', 'Kepulauan Riau',
            'Jambi', 'Sumatera Selatan', 'Kepulauan Bangka Belitung', 'Bengkulu', 'Lampung',
            'DKI Jakarta', 'Banten', 'Jawa Barat', 'Jawa Tengah', 'DI Yogyakarta', 'Jawa Timur',
            'Bali', 'Nusa Tenggara Barat', 'Nusa Tenggara Timur',
            'Kalimantan Barat', 'Kalimantan Tengah', 'Kalimantan Selatan', 'Kalimantan Timur', 'Kalimantan Utara',
            'Sulawesi Utara', 'Gorontalo', 'Sulawesi Tengah', 'Sulawesi Barat', 'Sulawesi Selatan', 'Sulawesi Tenggara',
            'Maluku', 'Maluku Utara',
            'Papua Barat', 'Papua', 'Papua Selatan', 'Papua Tengah', 'Papua Pegunungan', 'Papua Barat Daya'
        ];
    }

    public function index(Request $request)
    {
        $query = Member::with('user');

        // 1. Filter by Status
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        // 2. Filter by Province
        if ($request->filled('province')) {
            $query->where('province', $request->province);
        }

        // 3. Filter by Institution
        if ($request->filled('institution')) {
            $query->where('institution', 'like', '%' . $request->institution . '%');
        }

        // 4. Filter by Date Range
        if ($request->filled('start_date') && $request->filled('end_date')) {
            $query->whereBetween('created_at', [$request->start_date . ' 00:00:00', $request->end_date . ' 23:59:59']);
        }

        $members = $query->orderBy('created_at', 'desc')->paginate(15);
        $provinces = $this->getIndonesianProvinces();

        // Settings / WA Group Link values
        $whatsappLink = Setting::get('whatsapp_group_link', '');
        $waLogs = WaGroupLinkLog::with('changer')->orderBy('created_at', 'desc')->get();

        return view('admin.members.index', compact('members', 'provinces', 'whatsappLink', 'waLogs'));
    }

    public function show($id)
    {
        $member = Member::with('user')->findOrFail($id);
        return response()->json($member);
    }

    public function approve(Request $request, $id)
    {
        $member = Member::findOrFail($id);
        $member->status = 'approved';
        $member->admin_notes = $request->admin_notes;
        $member->save();

        return back()->with('success', 'Pendaftaran member atas nama ' . $member->full_name . ' berhasil disetujui.');
    }

    public function reject(Request $request, $id)
    {
        $member = Member::findOrFail($id);
        $member->status = 'rejected';
        $member->admin_notes = $request->admin_notes;
        $member->save();

        return back()->with('success', 'Pendaftaran member atas nama ' . $member->full_name . ' telah ditolak.');
    }

    public function updateWaLink(Request $request)
    {
        $request->validate([
            'new_link' => 'required|url|max:1000',
        ], [
            'new_link.url' => 'Format link WhatsApp group tidak valid.',
        ]);

        $oldLink = Setting::get('whatsapp_group_link', '');
        $newLink = $request->new_link;

        // Skip saving if no change
        if ($oldLink !== $newLink) {
            Setting::set('whatsapp_group_link', $newLink);

            // Log history
            WaGroupLinkLog::create([
                'old_link' => $oldLink ?: null,
                'new_link' => $newLink,
                'changed_by' => auth()->id(),
            ]);
        }

        return back()->with('success', 'Link WhatsApp Group berhasil diperbarui.');
    }
}
