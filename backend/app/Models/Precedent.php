<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Precedent extends Model
{
    use HasFactory;

    protected $fillable = [
        'title', 'description', 'case_reference', 'jurisdiction',
        'relevance_score', 'citation', 'key_principles', 'year_decided', 'is_active'
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];
}
