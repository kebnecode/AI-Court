<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CaseModel extends Model
{
    use HasFactory;

    protected $table = 'cases';

    protected $fillable = [
        'case_number', 'title', 'description', 'court_id', 'assigned_judge_id',
        'filed_by', 'status', 'priority', 'filing_date', 'hearing_date', 'notes'
    ];

    protected $casts = [
        'filing_date' => 'date',
        'hearing_date' => 'date',
    ];

    public function court() {
        return $this->belongsTo(Court::class);
    }

    public function judge() {
        return $this->belongsTo(User::class, 'assigned_judge_id');
    }

    public function filedBy() {
        return $this->belongsTo(User::class, 'filed_by');
    }

    public function documents() {
        return $this->hasMany(Document::class);
    }

    public function hearings() {
        return $this->hasMany(Hearing::class);
    }

    public function parties() {
        return $this->hasMany(Party::class);
    }

    public function evidence() {
        return $this->hasMany(Evidence::class);
    }

    public function judgments() {
        return $this->hasMany(Judgment::class);
    }
}
