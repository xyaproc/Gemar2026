<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BatchSession extends Model
{
    use HasFactory;

    protected $fillable = [
        'batch_id',
        'name',
        'session_date',
        'description',
        'max_score',
    ];

    protected $casts = [
        'session_date' => 'datetime',
        'max_score' => 'float',
    ];

    public function batch()
    {
        return $this->belongsTo(Batch::class, 'batch_id');
    }

    public function scores()
    {
        return $this->hasMany(SessionScore::class, 'batch_session_id');
    }
}
