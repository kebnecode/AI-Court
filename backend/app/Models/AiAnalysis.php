<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AiAnalysis extends Model
{
    use HasFactory;

    protected $table = 'ai_analyses';

    protected $fillable = [
        'document_id', 'analysis_type', 'result', 'confidence_score', 'tokens_used'
    ];

    protected $casts = [
        'result' => 'array',
    ];

    public function document() {
        return $this->belongsTo(Document::class);
    }
}
