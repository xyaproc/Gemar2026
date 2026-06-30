<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class WaGroupLinkLog extends Model
{
    use HasFactory;

    protected $table = 'wa_group_links';

    protected $fillable = [
        'old_link',
        'new_link',
        'changed_by',
    ];

    public function changer()
    {
        return $this->belongsTo(User::class, 'changed_by');
    }
}
