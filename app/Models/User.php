<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;
use Spatie\Permission\Traits\HasRoles;

class User extends Authenticatable
{
     use HasApiTokens, HasFactory, Notifiable, HasRoles;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'job_id',
        'user_name',
        'external_customer_id',
        'password',
    ];

    public function job_offer() 
    {
        return $this->belongsTo(Job_Offer::class,'job_id');
    }

    public function notification()
    {
        return $this->hasMany(Notification::class,'user_id');
    }
    public function complaint()
    {
        return $this->hasMany(Complaint::class,'user_id');
    }
    public function log()
    {
        return $this->hasMany(Log::class,'user_id');
    }
    public function subscription()
    {
        return $this->hasMany(Subscription::class,'user_id');
    }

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
    ];
}
