<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\DonationCampaign;
use App\Models\Donation;
use Illuminate\Support\Str;

class DonationController extends Controller
{
    

    public function index()
    {
        $campaigns = DonationCampaign::orderBy('created_at', 'desc')->get();
        $donations = Donation::with('campaign')->orderBy('created_at', 'desc')->get();
        return view('admin.donations.index', compact('campaigns', 'donations'));
    }

    // Campaign CRUD
    public function createCampaign()
    {
        return view('admin.donations.create_campaign');
    }

    public function storeCampaign(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'photo' => 'nullable',
            'target_amount' => 'required|numeric|min:0',
            'status' => 'required|in:active,inactive',
            'end_date' => 'nullable|date',
        ]);

        $photoPath = null;
        if ($request->hasFile('photo')) {
            $photoPath = '/storage/' . $request->file('photo')->store('campaigns', 'public');
        } elseif ($request->photo_url) {
            $photoPath = $request->photo_url;
        }

        DonationCampaign::create([
            'title' => $request->title,
            'slug' => Str::slug($request->title) . '-' . rand(100, 999),
            'description' => $request->description,
            'photo' => $photoPath,
            'target_amount' => $request->target_amount,
            'status' => $request->status,
            'end_date' => $request->end_date,
        ]);

        return redirect()->route('admin.donations.index')->with('success', 'Campaign donasi berhasil dibuat.');
    }

    public function editCampaign($id)
    {
        $campaign = DonationCampaign::findOrFail($id);
        return view('admin.donations.edit_campaign', compact('campaign'));
    }

    public function updateCampaign(Request $request, $id)
    {
        $campaign = DonationCampaign::findOrFail($id);
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'target_amount' => 'required|numeric|min:0',
            'status' => 'required|in:active,inactive',
            'end_date' => 'nullable|date',
        ]);

        $photoPath = $campaign->photo;
        if ($request->hasFile('photo')) {
            $photoPath = '/storage/' . $request->file('photo')->store('campaigns', 'public');
        } elseif ($request->photo_url) {
            $photoPath = $request->photo_url;
        }

        $campaign->update([
            'title' => $request->title,
            'slug' => Str::slug($request->title) . '-' . $campaign->id,
            'description' => $request->description,
            'photo' => $photoPath,
            'target_amount' => $request->target_amount,
            'status' => $request->status,
            'end_date' => $request->end_date,
        ]);

        return redirect()->route('admin.donations.index')->with('success', 'Campaign donasi berhasil diperbarui.');
    }

    public function destroyCampaign($id)
    {
        $campaign = DonationCampaign::findOrFail($id);
        $campaign->delete();
        return redirect()->route('admin.donations.index')->with('success', 'Campaign donasi berhasil dihapus.');
    }

    // Verify / Reject Donatur Receipt
    public function verifyDonation($id)
    {
        $donation = Donation::findOrFail($id);
        
        // Prevent double verify
        if ($donation->status === 'verified') {
            return back()->with('error', 'Donasi ini sudah diverifikasi sebelumnya.');
        }

        $donation->update(['status' => 'verified']);

        // Auto increment campaign raised amount if it belongs to one
        if ($donation->campaign_id) {
            $campaign = DonationCampaign::find($donation->campaign_id);
            if ($campaign) {
                $campaign->increment('raised_amount', $donation->amount);
            }
        }

        return back()->with('success', 'Donasi berhasil diverifikasi dan ditambahkan ke total dana campaign.');
    }

    public function rejectDonation($id)
    {
        $donation = Donation::findOrFail($id);
        
        // If it was verified before, decrement raised amount
        if ($donation->status === 'verified' && $donation->campaign_id) {
            $campaign = DonationCampaign::find($donation->campaign_id);
            if ($campaign) {
                $campaign->decrement('raised_amount', $donation->amount);
            }
        }

        $donation->update(['status' => 'rejected']);
        return back()->with('success', 'Donasi telah ditolak.');
    }
}
