<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Batch;
use App\Models\BatchParticipant;
use App\Models\SessionScore;
use App\Models\BatchAssignment;
use App\Models\AssignmentSubmission;
use App\Models\Setting;
use Illuminate\Support\Facades\Storage;

class BatchController extends Controller
{
    private function getApprovedMember()
    {
        $user = auth()->user();
        $member = $user ? $user->member : null;
        if (!$member || $member->status !== 'approved') {
            return null;
        }
        return $member;
    }

    public function index()
    {
        $member = $this->getApprovedMember();
        if (!$member) {
            return redirect()->route('member.status');
        }

        $batches = Batch::withCount('participants')
            ->orderBy('start_date', 'desc')
            ->paginate(10);

        // Map which batches the member is already enrolled in
        $myEnrolledBatchIds = $member->participants()->pluck('batch_id')->toArray();

        return view('member.batches.index', compact('batches', 'myEnrolledBatchIds'));
    }

    public function show($slug)
    {
        $member = $this->getApprovedMember();
        if (!$member) {
            return redirect()->route('member.status');
        }

        $batch = Batch::where('slug', $slug)->with(['sessions', 'assignments.submissions' => function ($q) use ($member) {
            // Prefetch user submissions for assignments
            $q->whereHas('participant', function ($qp) use ($member) {
                $qp->where('member_id', $member->id);
            });
        }])->firstOrFail();
        
        $isEnrolled = BatchParticipant::where('batch_id', $batch->id)->where('member_id', $member->id)->first();
        
        // Calculate remaining quota
        $enrolledCount = $batch->participants()->count();
        $remainingQuota = $batch->quota ? ($batch->quota - $enrolledCount) : null;

        // Fetch scores for enrolled sessions
        $scores = [];
        if ($isEnrolled) {
            $scores = SessionScore::where('batch_participant_id', $isEnrolled->id)
                ->with('session')
                ->get()
                ->keyBy('batch_session_id');
        }

        return view('member.batches.show', compact('batch', 'isEnrolled', 'remainingQuota', 'scores', 'enrolledCount'));
    }

    public function register($slug)
    {
        $member = $this->getApprovedMember();
        if (!$member) {
            return redirect()->route('member.status');
        }

        $batch = Batch::where('slug', $slug)->firstOrFail();

        // 1. Check if already registered
        $alreadyEnrolled = BatchParticipant::where('batch_id', $batch->id)
            ->where('member_id', $member->id)
            ->exists();

        if ($alreadyEnrolled) {
            return back()->with('error', 'Anda sudah terdaftar di program kelas ini.');
        }

        // 2. Check quota limits if applicable
        if ($batch->quota) {
            $enrolledCount = $batch->participants()->count();
            if ($enrolledCount >= $batch->quota) {
                return back()->with('error', 'Maaf, pendaftaran ditutup karena kuota peserta sudah penuh.');
            }
        }

        // 3. Create participant entry
        BatchParticipant::create([
            'batch_id' => $batch->id,
            'member_id' => $member->id,
            'registration_status' => 'registered',
            'total_score' => 0.0,
            'is_passed' => false,
        ]);

        return redirect()->route('batches.thank_you', $batch->slug);
    }

    public function thankYou($slug)
    {
        $member = $this->getApprovedMember();
        if (!$member) {
            return redirect()->route('member.status');
        }

        $batch = Batch::where('slug', $slug)->firstOrFail();
        
        // Fetch WhatsApp link for this batch, fallback to global setting
        $whatsappGroupLink = $batch->whatsapp_group_link ?: Setting::get('whatsapp_group_link', '#');

        return view('member.batches.thank_you', compact('batch', 'whatsappGroupLink'));
    }

    public function submitAssignment(Request $request, $slug, $assignmentId)
    {
        $member = $this->getApprovedMember();
        if (!$member) {
            return redirect()->route('member.status');
        }

        $batch = Batch::where('slug', $slug)->firstOrFail();
        $participant = BatchParticipant::where('batch_id', $batch->id)->where('member_id', $member->id)->firstOrFail();
        $assignment = BatchAssignment::where('batch_id', $batch->id)->findOrFail($assignmentId);

        $request->validate([
            'submitted_text' => 'nullable|string',
            'submitted_link' => 'nullable|url|max:1000',
            'submitted_file' => 'nullable|file|mimes:pdf,zip,rar,doc,docx,xls,xlsx,ppt,pptx,jpg,jpeg,png|max:10240', // 10MB
        ]);

        if (!$request->submitted_text && !$request->submitted_link && !$request->hasFile('submitted_file')) {
            return back()->with('error', 'Silakan isi jawaban teks, sertakan tautan link, atau unggah file tugas Anda.');
        }

        $filePath = null;
        if ($request->hasFile('submitted_file')) {
            $filePath = $request->file('submitted_file')->store('submissions', 'public');
        }

        $submission = AssignmentSubmission::where('batch_assignment_id', $assignment->id)
            ->where('batch_participant_id', $participant->id)
            ->first();

        if ($submission) {
            // Update
            $updateData = [
                'submitted_text' => $request->submitted_text,
                'submitted_link' => $request->submitted_link,
                'status' => 'submitted', // Reset status back to submitted for grading
            ];
            if ($filePath) {
                // Delete old file
                if ($submission->submitted_file) {
                    Storage::disk('public')->delete($submission->submitted_file);
                }
                $updateData['submitted_file'] = $filePath;
            }
            $submission->update($updateData);
        } else {
            // Create
            AssignmentSubmission::create([
                'batch_assignment_id' => $assignment->id,
                'batch_participant_id' => $participant->id,
                'submitted_text' => $request->submitted_text,
                'submitted_link' => $request->submitted_link,
                'submitted_file' => $filePath,
                'status' => 'submitted',
            ]);
        }

        return back()->with('success', 'Tugas / jawaban Anda berhasil dikirim!');
    }

    public function myBatches()
    {
        $member = $this->getApprovedMember();
        if (!$member) {
            return redirect()->route('member.status');
        }

        $participants = BatchParticipant::where('member_id', $member->id)
            ->with(['batch.sessions', 'scores.session'])
            ->get();

        return view('member.batches.my_batches', compact('participants'));
    }
}
