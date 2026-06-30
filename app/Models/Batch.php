<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Batch extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'slug',
        'description',
        'start_date',
        'end_date',
        'quota',
        'status',
        'whatsapp_group_link',
        'passing_grade',
    ];

    protected $casts = [
        'start_date' => 'date',
        'end_date' => 'date',
        'quota' => 'integer',
        'passing_grade' => 'float',
    ];

    public function sessions()
    {
        return $this->hasMany(BatchSession::class, 'batch_id')->orderBy('session_date');
    }

    public function participants()
    {
        return $this->hasMany(BatchParticipant::class, 'batch_id');
    }

    public function members()
    {
        return $this->belongsToMany(Member::class, 'batch_participants', 'batch_id', 'member_id')
                    ->withPivot('registration_status', 'total_score', 'is_passed', 'certificate_link', 'certificate_path')
                    ->withTimestamps();
    }

    public function assignments()
    {
        return $this->hasMany(BatchAssignment::class, 'batch_id')->orderBy('created_at', 'desc');
    }
}
