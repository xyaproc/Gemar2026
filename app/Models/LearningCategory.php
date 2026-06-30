<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class LearningCategory extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'slug',
    ];

    public function contents()
    {
        return $this->hasMany(LearningContent::class, 'category_id')->orderBy('sort_order');
    }
}
