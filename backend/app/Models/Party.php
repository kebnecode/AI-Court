<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Party extends Model
{
    use HasFactory;

    protected $fillable = [
        'case_id', 'name', 'role', 'contact_info', 'email', 'phone', 'address', 'user_id'
    ];

    public function case() {
        return $this->belongsTo(CaseModel::class);
    }

    public function user() {
        return $this->belongsTo(User::class);
    }
}
