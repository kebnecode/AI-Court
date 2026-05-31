<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Document extends Model
{
    use HasFactory;

    protected $fillable = [
        'case_id', 'title', 'file_path', 'document_type', 'summary', 'uploaded_by'
    ];

    public function case() {
        return $this->belongsTo(CaseModel::class);
    }

    public function uploadedBy() {
        return $this->belongsTo(User::class, 'uploaded_by');
    }

    public function aiAnalyses() {
        return $this->hasMany(AiAnalysis::class);
    }
}
