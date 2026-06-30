<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BatchParticipant extends Model
{
    use HasFactory;

    protected $fillable = [
        'batch_id',
        'member_id',
        'registration_status',
        'total_score',
        'is_passed',
        'certificate_link',
        'certificate_path',
    ];

    protected $casts = [
        'total_score' => 'float',
        'is_passed' => 'boolean',
    ];

    public function batch()
    {
        return $this->belongsTo(Batch::class, 'batch_id');
    }

    public function member()
    {
        return $this->belongsTo(Member::class, 'member_id');
    }

    public function scores()
    {
        return $this->hasMany(SessionScore::class, 'batch_participant_id');
    }

    public function submissions()
    {
        return $this->hasMany(AssignmentSubmission::class, 'batch_participant_id');
    }

    public function recalculateScores()
    {
        $total = $this->scores()->sum('score');
        $this->total_score = $total;
        
        $passingGrade = $this->batch->passing_grade;
        $this->is_passed = ($total >= $passingGrade);
        
        $this->save();
    }
}
