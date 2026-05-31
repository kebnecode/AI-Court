<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Hearing extends Model
{
    use HasFactory;

    protected $fillable = [
        'case_id', 'date', 'time', 'location', 'notes', 'status'
    ];

    protected $casts = [
        'date' => 'date',
    ];

    public function case() {
        return $this->belongsTo(CaseModel::class);
    }
}
