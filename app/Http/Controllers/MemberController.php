<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Member;
use App\Models\Setting;
use App\Models\Batch;

class MemberController extends Controller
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

    public function registerForm()
    {
        $member = auth()->user()->member;
        
        // If approved, redirect to dashboard
        if ($member && $member->status === 'approved') {
            return redirect()->route('member.dashboard');
        }

        $provinces = $this->getIndonesianProvinces();

        return view('member.register', compact('member', 'provinces'));
    }

    public function storeRegister(Request $request)
    {
        $user = auth()->user();
        $member = $user->member;

        // Custom validation check: at least one of proof_link or proof_image is required
        $hasExistingProof = $member && ($member->proof_link || $member->proof_image);
        
        $request->validate([
            'full_name' => 'required|string|max:255',
            'phone' => 'required|string|max:20',
            'birth_date' => 'required|date|before:today',
            'age' => 'required|integer|min:1|max:120',
            'gender' => 'required|in:Laki-laki,Perempuan',
            'institution' => 'required|string|max:255',
            'province' => 'required|string|in:' . implode(',', $this->getIndonesianProvinces()),
            'city_domicile' => 'required|string|max:255',
            'proof_link' => 'nullable|url|max:1000',
            'proof_image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:5120', // 5MB max
            'instagram_confirm' => 'required|accepted',
        ], [
            'instagram_confirm.accepted' => 'Anda wajib menyetujui konfirmasi follow Instagram Gemar.',
            'province.in' => 'Provinsi yang Anda pilih tidak valid.',
        ]);

        if (!$request->proof_link && !$request->hasFile('proof_image') && !$hasExistingProof) {
            return back()->withErrors([
                'proof_link' => 'Anda harus mencantumkan link bukti atau mengunggah berkas gambar bukti salah satu.',
                'proof_image' => 'Anda harus mencantumkan link bukti atau mengunggah berkas gambar bukti salah satu.',
            ])->withInput();
        }

        // Upload file if present
        $proofImagePath = $member ? $member->proof_image : null;
        if ($request->hasFile('proof_image')) {
            $proofImagePath = $request->file('proof_image')->store('proofs', 'public');
        }

        // Save or update member profile
        Member::updateOrCreate(
            ['user_id' => $user->id],
            [
                'full_name' => $request->full_name,
                'phone' => $request->phone,
                'birth_date' => $request->birth_date,
                'age' => $request->age,
                'gender' => $request->gender,
                'institution' => $request->institution,
                'province' => $request->province,
                'city_domicile' => $request->city_domicile,
                'proof_link' => $request->proof_link,
                'proof_image' => $proofImagePath,
                'is_instagram_followed' => true,
                'status' => 'pending', // resets status to pending for admin re-verification
                'admin_notes' => null, // clears previous rejection notes
            ]
        );

        return redirect()->route('member.status')->with('success', 'Pendaftaran member berhasil disimpan dan sedang menunggu verifikasi admin.');
    }

    public function status()
    {
        $member = auth()->user()->member;

        if (!$member) {
            return redirect()->route('member.register');
        }

        // Approved member should go to the dashboard
        if ($member->status === 'approved') {
            return redirect()->route('member.dashboard');
        }

        $whatsappGroupLink = Setting::get('whatsapp_group_link', '#');

        return view('member.status', compact('member', 'whatsappGroupLink'));
    }

    public function dashboard()
    {
        $user = auth()->user();
        $member = $user->member;

        if (!$member || $member->status !== 'approved') {
            return redirect()->route('member.status');
        }

        $whatsappGroupLink = Setting::get('whatsapp_group_link', '#');

        // Fetch batches the member is enrolled in
        $myParticipants = $member->participants()->with('batch')->get();

        // Fetch other open batches that member is NOT enrolled in yet
        $registeredBatchIds = $myParticipants->pluck('batch_id')->toArray();
        
        $openBatches = Batch::where('status', '!=', 'completed')
            ->whereNotIn('id', $registeredBatchIds)
            ->get();

        return view('member.dashboard', compact('member', 'whatsappGroupLink', 'myParticipants', 'openBatches'));
    }
}
