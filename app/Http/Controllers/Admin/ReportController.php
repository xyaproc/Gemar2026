<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Member;
use App\Models\LearningContent;
use App\Models\LearningCategory;
use App\Models\Batch;
use App\Models\BatchParticipant;
use Illuminate\Support\Facades\DB;

class ReportController extends Controller
{
    public function index(Request $request)
    {
        // 1. Members stats
        $totalMembers = Member::count();
        $membersPending = Member::where('status', 'pending')->count();
        $membersApproved = Member::where('status', 'approved')->count();
        $membersRejected = Member::where('status', 'rejected')->count();

        // Province spread
        $provinceSpread = Member::select('province', DB::raw('count(*) as count'))
            ->groupBy('province')
            ->orderBy('count', 'desc')
            ->get();

        // 2. Ruang Belajar stats
        $totalContents = LearningContent::count();
        $categorySpread = LearningCategory::withCount(['contents' => function($q) {
            $q->where('status', 'published');
        }])->get();

        // 3. Batch Learning stats
        $batches = Batch::withCount(['participants' => function($q) {
            $q->where('registration_status', 'registered');
        }])->get()->map(function($batch) {
            $participants = BatchParticipant::where('batch_id', $batch->id)
                ->where('registration_status', 'registered')
                ->get();

            $totalParticipants = $participants->count();
            $passed = $participants->where('is_passed', true)->count();
            $failed = $participants->where('is_passed', false)->count();
            $averageScore = $participants->avg('total_score') ?: 0.0;

            $batch->passed_count = $passed;
            $batch->failed_count = $failed;
            $batch->average_score = $averageScore;

            return $batch;
        });

        // 4. Certificates stats
        $totalCertificates = BatchParticipant::where('is_passed', true)
            ->where(function($q) {
                $q->whereNotNull('certificate_link')
                  ->orWhereNotNull('certificate_path');
            })->count();

        // 5. Member signup timeline (Monthly for Chart)
        $signupsThisYear = Member::whereYear('created_at', date('Y'))->get();
        $monthlySignups = array_fill(1, 12, 0);
        foreach ($signupsThisYear as $m) {
            $month = (int)$m->created_at->format('m');
            $monthlySignups[$month]++;
        }
        $chartSignups = array_values($monthlySignups);

        // Provincial chart data (Top 5 + Others)
        $topProvinces = $provinceSpread->take(5);
        $otherProvincesCount = $provinceSpread->slice(5)->sum('count');
        
        $chartProvLabels = [];
        $chartProvData = [];
        foreach ($topProvinces as $p) {
            $chartProvLabels[] = $p->province;
            $chartProvData[] = $p->count;
        }
        if ($otherProvincesCount > 0) {
            $chartProvLabels[] = 'Lainnya';
            $chartProvData[] = $otherProvincesCount;
        }

        return view('admin.reports.index', compact(
            'totalMembers', 'membersPending', 'membersApproved', 'membersRejected',
            'provinceSpread', 'totalContents', 'categorySpread', 'batches',
            'totalCertificates', 'chartSignups', 'chartProvLabels', 'chartProvData'
        ));
    }

    public function exportMembers()
    {
        $headers = [
            "Content-type"        => "text/csv; charset=UTF-8",
            "Content-Disposition" => "attachment; filename=Laporan_Member_Gemar_" . date('Y-m-d') . ".csv",
            "Pragma"              => "no-cache",
            "Cache-Control"       => "must-revalidate, post-check=0, pre-check=0",
            "Expires"             => "0"
        ];

        $callback = function() {
            $file = fopen('php://output', 'w');
            // Write UTF-8 BOM for proper Excel rendering of characters
            fprintf($file, chr(0xEF).chr(0xBB).chr(0xBF));
            fputcsv($file, ['Nama Lengkap', 'Email', 'Tanggal Lahir', 'Jenis Kelamin', 'Instansi/Sekolah', 'Provinsi', 'Domisili', 'Status', 'Tanggal Daftar']);
            
            $members = Member::with('user')->get();
            foreach ($members as $m) {
                fputcsv($file, [
                    $m->full_name,
                    $m->user->email ?? '',
                    $m->birth_date ? $m->birth_date->format('Y-m-d') : '',
                    $m->gender,
                    $m->institution,
                    $m->province,
                    $m->city_domicile,
                    $m->status,
                    $m->created_at->format('Y-m-d H:i')
                ]);
            }
            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }

    public function exportBatches()
    {
        $headers = [
            "Content-type"        => "text/csv; charset=UTF-8",
            "Content-Disposition" => "attachment; filename=Laporan_Batch_Learning_Gemar_" . date('Y-m-d') . ".csv",
            "Pragma"              => "no-cache",
            "Cache-Control"       => "must-revalidate, post-check=0, pre-check=0",
            "Expires"             => "0"
        ];

        $callback = function() {
            $file = fopen('php://output', 'w');
            fprintf($file, chr(0xEF).chr(0xBB).chr(0xBF));
            fputcsv($file, ['Nama Batch', 'Periode Mulai', 'Periode Selesai', 'KKM Kelulusan', 'Total Peserta', 'Peserta Lulus', 'Peserta Tidak Lulus', 'Rata-rata Nilai']);
            
            $batches = Batch::all();
            foreach ($batches as $batch) {
                $participants = BatchParticipant::where('batch_id', $batch->id)
                    ->where('registration_status', 'registered')
                    ->get();

                $totalParticipants = $participants->count();
                $passed = $participants->where('is_passed', true)->count();
                $failed = $participants->where('is_passed', false)->count();
                $averageScore = $participants->avg('total_score') ?: 0.0;

                fputcsv($file, [
                    $batch->name,
                    $batch->start_date->format('Y-m-d'),
                    $batch->end_date->format('Y-m-d'),
                    $batch->passing_grade,
                    $totalParticipants,
                    $passed,
                    $failed,
                    number_format($averageScore, 2)
                ]);
            }
            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }
}
