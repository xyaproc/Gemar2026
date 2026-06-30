<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DonationCampaign extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'slug',
        'description',
        'photo',
        'target_amount',
        'raised_amount',
        'status',
        'end_date',
    ];

    protected $casts = [
        'target_amount' => 'decimal:2',
        'raised_amount' => 'decimal:2',
        'end_date' => 'date',
    ];

    public function donations()
    {
        return $this->hasMany(Donation::class, 'campaign_id');
    }
}
