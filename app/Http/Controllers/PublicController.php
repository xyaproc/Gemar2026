<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Banner;
use App\Models\Program;
use App\Models\Event;
use App\Models\EventRegistration;
use App\Models\News;
use App\Models\Gallery;
use App\Models\Product;
use App\Models\Volunteer;
use App\Models\DonationCampaign;
use App\Models\Donation;
use App\Models\Partner;
use App\Models\Testimonial;
use App\Models\Setting;
use App\Models\TeamMember;
use Illuminate\Support\Str;

class PublicController extends Controller
{
    public function home()
    {
        $banners = Banner::where('is_active', true)->orderBy('order')->get();
        $programs = Program::where('status', 'active')->take(3)->get();
        $events = Event::whereIn('status', ['upcoming', 'running'])->orderBy('start_date')->take(3)->get();
        $news = News::where('status', 'published')->orderBy('published_at', 'desc')->take(3)->get();
        $products = Product::where('is_active', true)->take(4)->get();
        $campaigns = DonationCampaign::where('status', 'active')->take(3)->get();
        $partners = Partner::where('is_active', true)->get();
        $testimonials = Testimonial::all();

        return view('public.home', compact('banners', 'programs', 'events', 'news', 'products', 'campaigns', 'partners', 'testimonials'));
    }

    public function about()
    {
        $history = Setting::get('history');
        $siteDesc = Setting::get('site_description');
        $siteTagline = Setting::get('site_tagline');
        
        $legalName = Setting::get('legal_name') ?? 'Yayasan Generasi Emas Berkarya';
        $skKemenkumham = Setting::get('sk_kemenkumham') ?? 'AHU-0012345.AH.01.04.Tahun 2021';
        $establishedYear = Setting::get('established_year') ?? '2021';
        $vision = Setting::get('vision') ?? 'Mempersiapkan generasi emas berkarya yang peduli bonus demografi.';
        
        $missionText = Setting::get('mission') ?? '';
        $missions = array_filter(array_map('trim', explode("\n", $missionText)));
        
        $bankName = Setting::get('bank_name') ?? 'Bank Mega';
        $bankAccountName = Setting::get('bank_account_name') ?? 'Generasi Emas Berkarya';
        $bankAccountNumber = Setting::get('bank_account_number') ?? '01.069.0016.000057';
        
        $founders = TeamMember::where('is_active', true)->where('category', 'founder')->orderBy('order')->get();
        $boardMembers = TeamMember::where('is_active', true)->where('category', 'board')->orderBy('order')->get();
        $staffMembers = TeamMember::where('is_active', true)->where('category', 'staff')->orderBy('order')->get();

        return view('public.about', compact(
            'history', 'siteDesc', 'siteTagline',
            'legalName', 'skKemenkumham', 'establishedYear', 'vision', 'missions',
            'bankName', 'bankAccountName', 'bankAccountNumber',
            'founders', 'boardMembers', 'staffMembers'
        ));
    }

    public function programs()
    {
        $programs = Program::where('status', 'active')->orderBy('created_at', 'desc')->paginate(6);
        return view('public.programs.index', compact('programs'));
    }

    public function programDetail($slug)
    {
        $program = Program::where('slug', $slug)->firstOrFail();
        $events = Event::where('program_id', $program->id)->orderBy('start_date', 'desc')->get();
        return view('public.programs.show', compact('program', 'events'));
    }

    public function events(Request $request)
    {
        $status = $request->get('status', 'all');
        $query = Event::orderBy('start_date', 'desc');

        if ($status !== 'all') {
            $query->where('status', $status);
        }

        $events = $query->paginate(6);
        return view('public.events.index', compact('events', 'status'));
    }

    public function eventDetail($slug)
    {
        $event = Event::where('slug', $slug)->firstOrFail();
        return view('public.events.show', compact('event'));
    }

    public function registerEvent(Request $request, $slug)
    {
        $event = Event::where('slug', $slug)->firstOrFail();
        
        if (!auth()->check()) {
            return redirect()->route('login')->with('error', 'Silakan login terlebih dahulu untuk mendaftar event.');
        }

        $member = auth()->user()->member;
        if (!$member) {
            return redirect()->route('member.register')->with('error', 'Anda harus mendaftar sebagai Member GEMAR terlebih dahulu.');
        }

        if ($member->status !== 'approved') {
            return redirect()->route('member.status')->with('error', 'Keanggotaan Member Anda harus aktif/terverifikasi untuk mendaftar event.');
        }

        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'phone' => 'required|string|max:20',
            'organization' => 'nullable|string|max:255',
        ]);

        EventRegistration::create([
            'event_id' => $event->id,
            'name' => $request->name,
            'email' => $request->email,
            'phone' => $request->phone,
            'organization' => $request->organization,
            'status' => 'registered',
        ]);

        return back()->with('success', 'Pendaftaran Anda berhasil dikirim! Kami akan menghubungi Anda segera.');
    }

    public function news(Request $request)
    {
        $search = $request->get('search');
        $query = News::where('status', 'published')->orderBy('published_at', 'desc');

        if ($search) {
            $query->where(function($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhere('content', 'like', "%{$search}%");
            });
        }

        $news = $query->paginate(6);
        return view('public.news.index', compact('news', 'search'));
    }

    public function newsDetail($slug)
    {
        $article = News::where('slug', $slug)->where('status', 'published')->firstOrFail();
        $recent = News::where('status', 'published')->where('id', '!=', $article->id)->orderBy('published_at', 'desc')->take(4)->get();
        return view('public.news.show', compact('article', 'recent'));
    }

    public function gallery()
    {
        $photos = Gallery::where('type', 'photo')->orderBy('created_at', 'desc')->get();
        $videos = Gallery::where('type', 'video')->orderBy('created_at', 'desc')->get();
        return view('public.gallery', compact('photos', 'videos'));
    }

    public function umkm()
    {
        $products = Product::where('is_active', true)->orderBy('created_at', 'desc')->paginate(12);
        return view('public.umkm', compact('products'));
    }

    public function campaigns()
    {
        $campaigns = DonationCampaign::where('status', 'active')->orderBy('created_at', 'desc')->get();
        return view('public.donations.index', compact('campaigns'));
    }

    public function campaignDetail($slug)
    {
        $campaign = DonationCampaign::where('slug', $slug)->firstOrFail();
        return view('public.donations.show', compact('campaign'));
    }

    public function confirmDonation(Request $request)
    {
        $request->validate([
            'campaign_id' => 'nullable|exists:donation_campaigns,id',
            'contributor_name' => 'required|string|max:255',
            'contributor_email' => 'required|email|max:255',
            'contributor_phone' => 'required|string|max:20',
            'amount' => 'required|numeric|min:1000',
            'payment_method' => 'required|in:bank_transfer,qris',
            'bank_name' => 'required|string|max:100',
            'proof_of_payment' => 'required|image|mimes:jpeg,png,jpg,gif|max:10240',
        ]);

        $proofPath = null;
        if ($request->hasFile('proof_of_payment')) {
            $proofPath = $request->file('proof_of_payment')->store('proofs', 'public');
        }

        Donation::create([
            'campaign_id' => $request->campaign_id,
            'contributor_name' => $request->contributor_name,
            'contributor_email' => $request->contributor_email,
            'contributor_phone' => $request->contributor_phone,
            'amount' => $request->amount,
            'payment_method' => $request->payment_method,
            'bank_name' => $request->bank_name,
            'proof_of_payment' => $proofPath,
            'status' => 'pending', // Needs admin verification
        ]);

        return back()->with('success', 'Konfirmasi donasi berhasil dikirim! Tim kami akan melakukan verifikasi segera.');
    }

    public function volunteer()
    {
        return view('public.volunteer');
    }

    public function registerVolunteer(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'phone' => 'required|string|max:20',
            'address' => 'required|string',
            'motivation' => 'required|string',
            'cv' => 'nullable|file|mimes:pdf,doc,docx|max:3072',
        ]);

        $cvPath = null;
        if ($request->hasFile('cv')) {
            $cvPath = $request->file('cv')->store('cvs', 'public');
        }

        Volunteer::create([
            'name' => $request->name,
            'email' => $request->email,
            'phone' => $request->phone,
            'address' => $request->address,
            'motivation' => $request->motivation,
            'cv_path' => $cvPath,
            'status' => 'pending',
        ]);

        return back()->with('success', 'Pendaftaran relawan berhasil dikirim! Tim kami akan meninjau lamaran Anda.');
    }

    public function contact()
    {
        $phone = Setting::get('phone');
        $email = Setting::get('email');
        $address = Setting::get('address');
        $map = Setting::get('google_maps_iframe');
        return view('public.contact', compact('phone', 'email', 'address', 'map'));
    }
}
