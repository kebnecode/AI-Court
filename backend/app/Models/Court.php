<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Court extends Model
{
    use HasFactory;

    protected $fillable = [
        'name', 'jurisdiction', 'location', 'type', 'description',
        'phone', 'email', 'is_active'
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    public function users() {
        return $this->hasMany(User::class);
    }

    public function cases() {
        return $this->hasMany(CaseModel::class);
    }
}
