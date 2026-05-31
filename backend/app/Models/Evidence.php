<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Evidence extends Model
{
    use HasFactory;

    protected $fillable = [
        'case_id', 'title', 'description', 'file_path', 'type',
        'submitted_by', 'submission_date', 'admitted'
    ];

    protected $casts = [
        'submission_date' => 'date',
        'admitted' => 'boolean',
    ];

    public function case() {
        return $this->belongsTo(CaseModel::class);
    }

    public function submittedBy() {
        return $this->belongsTo(User::class, 'submitted_by');
    }
}
