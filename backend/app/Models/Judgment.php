<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Judgment extends Model
{
    use HasFactory;

    protected $fillable = [
        'case_id', 'content', 'judge_id', 'date', 'verdict', 'reasoning', 'case_law_reference'
    ];

    protected $casts = [
        'date' => 'date',
    ];

    public function case() {
        return $this->belongsTo(CaseModel::class);
    }

    public function judge() {
        return $this->belongsTo(User::class, 'judge_id');
    }
}
