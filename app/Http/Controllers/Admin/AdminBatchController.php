<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Batch;
use App\Models\BatchSession;
use App\Models\BatchParticipant;
use App\Models\SessionScore;
use App\Models\BatchAssignment;
use App\Models\AssignmentSubmission;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;

class AdminBatchController extends Controller
{
    // ==================== BATCH CRUD ====================

    public function index()
    {
        $batches = Batch::withCount(['participants', 'sessions'])->orderBy('start_date', 'desc')->paginate(10);
        return view('admin.batches.index', compact('batches'));
    }

    public function create()
    {
        return view('admin.batches.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after_or_equal:start_date',
            'quota' => 'nullable|integer|min:1',
            'status' => 'required|in:upcoming,ongoing,completed',
            'whatsapp_group_link' => 'nullable|url|max:1000',
            'passing_grade' => 'required|numeric|min:0|max:1000',
        ]);

        $batch = Batch::create([
            'name' => $request->name,
            'slug' => Str::slug($request->name) . '-' . Str::random(5),
            'description' => $request->description,
            'start_date' => $request->start_date,
            'end_date' => $request->end_date,
            'quota' => $request->quota,
            'status' => $request->status,
            'whatsapp_group_link' => $request->whatsapp_group_link,
            'passing_grade' => $request->passing_grade,
        ]);

        return redirect()->route('admin.batches.index')->with('success', 'Batch baru berhasil dibuat.');
    }

    public function edit($id)
    {
        $batch = Batch::findOrFail($id);
        return view('admin.batches.edit', compact('batch'));
    }

    public function update(Request $request, $id)
    {
        $batch = Batch::findOrFail($id);

        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after_or_equal:start_date',
            'quota' => 'nullable|integer|min:1',
            'status' => 'required|in:upcoming,ongoing,completed',
            'whatsapp_group_link' => 'nullable|url|max:1000',
            'passing_grade' => 'required|numeric|min:0|max:1000',
        ]);

        $batch->update([
            'name' => $request->name,
            'slug' => Str::slug($request->name) . '-' . Str::random(5),
            'description' => $request->description,
            'start_date' => $request->start_date,
            'end_date' => $request->end_date,
            'quota' => $request->quota,
            'status' => $request->status,
            'whatsapp_group_link' => $request->whatsapp_group_link,
            'passing_grade' => $request->passing_grade,
        ]);

        // If batch status updates, trigger a recalculation on all participants to update graduation status
        foreach ($batch->participants as $part) {
            $part->recalculateScores();
        }

        return redirect()->route('admin.batches.index')->with('success', 'Batch berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $batch = Batch::findOrFail($id);
        $batch->delete();

        return redirect()->route('admin.batches.index')->with('success', 'Batch berhasil dihapus.');
    }

    // ==================== BATCH SESSIONS ====================

    public function sessions($batchId)
    {
        $batch = Batch::with('sessions')->findOrFail($batchId);
        return view('admin.batches.sessions', compact('batch'));
    }

    public function storeSession(Request $request, $batchId)
    {
        $batch = Batch::findOrFail($batchId);

        $request->validate([
            'name' => 'required|string|max:255',
            'session_date' => 'required|date_format:Y-m-d\TH:i',
            'description' => 'nullable|string',
            'max_score' => 'required|numeric|min:1',
        ]);

        BatchSession::create([
            'batch_id' => $batch->id,
            'name' => $request->name,
            'session_date' => $request->session_date,
            'description' => $request->description,
            'max_score' => $request->max_score,
        ]);

        return back()->with('success', 'Sesi belajar baru berhasil ditambahkan.');
    }

    public function updateSession(Request $request, $batchId, $sessionId)
    {
        $session = BatchSession::where('batch_id', $batchId)->findOrFail($sessionId);

        $request->validate([
            'name' => 'required|string|max:255',
            'session_date' => 'required|date_format:Y-m-d\TH:i',
            'description' => 'nullable|string',
            'max_score' => 'required|numeric|min:1',
        ]);

        $session->update([
            'name' => $request->name,
            'session_date' => $request->session_date,
            'description' => $request->description,
            'max_score' => $request->max_score,
        ]);

        // Trigger score update calculation on participants in case session max score changes
        $batch = Batch::findOrFail($batchId);
        foreach ($batch->participants as $part) {
            $part->recalculateScores();
        }

        return back()->with('success', 'Sesi belajar berhasil diperbarui.');
    }

    public function destroySession($batchId, $sessionId)
    {
        $session = BatchSession::where('batch_id', $batchId)->findOrFail($sessionId);
        $session->delete();

        // Trigger score update calculation on participants
        $batch = Batch::findOrFail($batchId);
        foreach ($batch->participants as $part) {
            $part->recalculateScores();
        }

        return back()->with('success', 'Sesi belajar berhasil dihapus.');
    }

    // ==================== BATCH PARTICIPANTS & GRADING ====================

    public function participants($batchId)
    {
        $batch = Batch::with(['sessions', 'participants.member.user', 'participants.scores'])->findOrFail($batchId);
        return view('admin.batches.participants', compact('batch'));
    }

    public function inputScore(Request $request, $batchId, $participantId)
    {
        $participant = BatchParticipant::where('batch_id', $batchId)->findOrFail($participantId);
        $batch = Batch::findOrFail($batchId);

        $request->validate([
            'scores' => 'required|array',
            'scores.*' => 'nullable|numeric|min:0',
        ]);

        foreach ($request->scores as $sessionId => $scoreVal) {
            $session = BatchSession::where('batch_id', $batchId)->findOrFail($sessionId);
            
            if ($scoreVal === null) {
                continue;
            }

            // Validate that input score does not exceed session max weight
            if ($scoreVal > $session->max_score) {
                return back()->withErrors(['scores.' . $sessionId => 'Nilai input (' . $scoreVal . ') melebihi bobot maksimal sesi (' . $session->max_score . ').'])->withInput();
            }

            SessionScore::updateOrCreate(
                [
                    'batch_participant_id' => $participant->id,
                    'batch_session_id' => $session->id,
                ],
                [
                    'score' => $scoreVal,
                ]
            );
        }

        // Recalculate participant's accumulative grades and check graduation status
        $participant->recalculateScores();

        return back()->with('success', 'Nilai peserta ' . $participant->member->full_name . ' berhasil diperbarui.');
    }

    public function uploadCertificate(Request $request, $batchId, $participantId)
    {
        $participant = BatchParticipant::where('batch_id', $batchId)->findOrFail($participantId);

        $request->validate([
            'certificate_file' => 'nullable|file|mimes:pdf,jpeg,png,jpg|max:5120',
            'certificate_link' => 'nullable|url|max:1000',
        ]);

        if (!$request->certificate_link && !$request->hasFile('certificate_file')) {
            return back()->with('error', 'Silakan pilih file atau masukkan link url sertifikat.');
        }

        $filePath = $participant->certificate_path;
        if ($request->hasFile('certificate_file')) {
            // Delete old file if present
            if ($participant->certificate_path) {
                Storage::disk('public')->delete($participant->certificate_path);
            }
            $filePath = $request->file('certificate_file')->store('certificates', 'public');
            $participant->certificate_link = null; // Clear URL since using uploaded file
        }

        $participant->update([
            'certificate_path' => $filePath,
            'certificate_link' => $request->certificate_link ?: $participant->certificate_link,
        ]);

        return back()->with('success', 'Berkas sertifikat kelulusan berhasil diperbarui.');
    }

    public function updateParticipantStatus(Request $request, $batchId, $participantId)
    {
        $participant = BatchParticipant::where('batch_id', $batchId)->findOrFail($participantId);
        
        $request->validate([
            'registration_status' => 'required|string|max:100',
        ]);

        $participant->update([
            'registration_status' => $request->registration_status,
        ]);

        return back()->with('success', 'Status pendaftaran peserta berhasil diperbarui.');
    }

    // ==================== BATCH ASSIGNMENTS & SUBMISSIONS ====================

    public function assignments($batchId)
    {
        $batch = Batch::with('assignments')->findOrFail($batchId);
        return view('admin.batches.assignments', compact('batch'));
    }

    public function storeAssignment(Request $request, $batchId)
    {
        $batch = Batch::findOrFail($batchId);

        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'due_date' => 'nullable|date_format:Y-m-d\TH:i',
        ]);

        BatchAssignment::create([
            'batch_id' => $batch->id,
            'title' => $request->title,
            'description' => $request->description,
            'due_date' => $request->due_date,
        ]);

        return back()->with('success', 'Tugas/soal baru berhasil ditambahkan.');
    }

    public function updateAssignment(Request $request, $batchId, $assignmentId)
    {
        $assignment = BatchAssignment::where('batch_id', $batchId)->findOrFail($assignmentId);

        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'due_date' => 'nullable|date_format:Y-m-d\TH:i',
        ]);

        $assignment->update([
            'title' => $request->title,
            'description' => $request->description,
            'due_date' => $request->due_date,
        ]);

        return back()->with('success', 'Tugas/soal berhasil diperbarui.');
    }

    public function destroyAssignment($batchId, $assignmentId)
    {
        $assignment = BatchAssignment::where('batch_id', $batchId)->findOrFail($assignmentId);
        $assignment->delete();

        return back()->with('success', 'Tugas/soal berhasil dihapus.');
    }

    public function submissions($batchId, $assignmentId)
    {
        $batch = Batch::findOrFail($batchId);
        $assignment = BatchAssignment::where('batch_id', $batchId)->findOrFail($assignmentId);

        // Fetch participants with their submissions for this assignment
        $participants = BatchParticipant::where('batch_id', $batchId)
            ->with(['member.user', 'submissions' => function ($q) use ($assignmentId) {
                $q->where('batch_assignment_id', $assignmentId);
            }])
            ->get();

        return view('admin.batches.submissions', compact('batch', 'assignment', 'participants'));
    }

    public function gradeSubmission(Request $request, $submissionId)
    {
        $submission = AssignmentSubmission::findOrFail($submissionId);

        $request->validate([
            'score' => 'required|numeric|min:0|max:1000',
            'feedback' => 'nullable|string',
        ]);

        $submission->update([
            'score' => $request->score,
            'feedback' => $request->feedback,
            'status' => 'graded',
        ]);

        return back()->with('success', 'Tugas peserta berhasil dinilai.');
    }
}
