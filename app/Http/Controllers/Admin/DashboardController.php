<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Program;
use App\Models\Event;
use App\Models\News;
use App\Models\Product;
use App\Models\Volunteer;
use App\Models\Donation;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $totalPrograms = Program::count();
        $totalEvents = Event::count();
        $totalNews = News::count();
        $totalProducts = Product::count();
        $totalVolunteers = Volunteer::count();
        
        // Sum verified donations only
        $totalDonations = Donation::where('status', 'verified')->sum('amount');

        // Recent Donations & Volunteers
        $recentDonations = Donation::orderBy('created_at', 'desc')->take(5)->get();
        $recentVolunteers = Volunteer::orderBy('created_at', 'desc')->take(5)->get();

        // Donation trends (Monthly for Chart.js)
        // Since SQLite handles dates differently, we will fetch donations from the current year and group by month in PHP for maximum portability.
        $donationsThisYear = Donation::where('status', 'verified')
            ->whereYear('created_at', date('Y'))
            ->get();
        
        $monthlyDonations = array_fill(1, 12, 0);
        foreach ($donationsThisYear as $donation) {
            $month = (int)$donation->created_at->format('m');
            $monthlyDonations[$month] += (float)$donation->amount;
        }

        $chartData = array_values($monthlyDonations);

        return view('admin.dashboard', compact(
            'totalPrograms', 
            'totalEvents', 
            'totalNews', 
            'totalProducts', 
            'totalVolunteers', 
            'totalDonations',
            'recentDonations',
            'recentVolunteers',
            'chartData'
        ));
    }
}
