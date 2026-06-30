<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AssignmentSubmission extends Model
{
    use HasFactory;

    protected $fillable = [
        'batch_assignment_id',
        'batch_participant_id',
        'submitted_text',
        'submitted_link',
        'submitted_file',
        'score',
        'feedback',
        'status',
    ];

    protected $casts = [
        'score' => 'float',
    ];

    public function assignment()
    {
        return $this->belongsTo(BatchAssignment::class, 'batch_assignment_id');
    }

    public function participant()
    {
        return $this->belongsTo(BatchParticipant::class, 'batch_participant_id');
    }
}
