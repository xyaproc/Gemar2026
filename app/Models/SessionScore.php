<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SessionScore extends Model
{
    use HasFactory;

    protected $fillable = [
        'batch_participant_id',
        'batch_session_id',
        'score',
    ];

    protected $casts = [
        'score' => 'float',
    ];

    public function participant()
    {
        return $this->belongsTo(BatchParticipant::class, 'batch_participant_id');
    }

    public function session()
    {
        return $this->belongsTo(BatchSession::class, 'batch_session_id');
    }
}
