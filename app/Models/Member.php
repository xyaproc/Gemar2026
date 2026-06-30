<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Member extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'full_name',
        'phone',
        'birth_date',
        'age',
        'gender',
        'institution',
        'province',
        'city_domicile',
        'proof_link',
        'proof_image',
        'is_instagram_followed',
        'status',
        'admin_notes',
    ];

    protected $casts = [
        'birth_date' => 'date',
        'is_instagram_followed' => 'boolean',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function participants()
    {
        return $this->hasMany(BatchParticipant::class);
    }

    public function batches()
    {
        return $this->belongsToMany(Batch::class, 'batch_participants', 'member_id', 'batch_id')
                    ->withPivot('registration_status', 'total_score', 'is_passed', 'certificate_link', 'certificate_path')
                    ->withTimestamps();
    }
}
