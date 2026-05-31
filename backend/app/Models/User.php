<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        'subscription_tier',
        'court_id',
        'phone',
        'address',
        'bar_number',
        'is_active',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
        'password' => 'hashed',
        'is_active' => 'boolean',
    ];

    public function court() {
        return $this->belongsTo(Court::class);
    }

    public function cases() {
        return $this->hasMany(CaseModel::class, 'filed_by');
    }

    public function assignedCases() {
        return $this->hasMany(CaseModel::class, 'assigned_judge_id');
    }

    public function documents() {
        return $this->hasMany(Document::class, 'uploaded_by');
    }

    public function subscriptions() {
        return $this->hasMany(Subscription::class);
    }

    public function payments() {
        return $this->hasMany(Payment::class);
    }

    public function activities() {
        return $this->hasMany(Activity::class);
    }

    public function notifications() {
        return $this->hasMany(Notification::class);
    }

    public function isAdmin() {
        return $this->role === 'admin';
    }

    public function isJudge() {
        return $this->role === 'judge';
    }

    public function isLawyer() {
        return $this->role === 'lawyer';
    }
}
