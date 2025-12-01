<?php

namespace App\Models;


use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;


class JobApplication extends Model
{
    public $table= 'job_applications';
    use HasFactory;

    
    protected $fillable = [
        'job_announcement_id',
        'full_name',
        'national_id',
        'email',
        'phone',
        'address',
        'nationality',
        'fixed_line',
        'family_status',
        'place_of_birth',
        'date_of_birth',
        'academic_qualification',
        'skills',
        'work_experience',
        'trainings',
        'articles', 
        'activities'
    ];

    protected $casts = [
    'academic_qualification' => 'array',
    'skills' => 'array',
    'work_experience' => 'array',
    'trainings' => 'array',
        ];



    public function jobAnnouncement()
    {
        return $this->belongsTo(JobAnnouncement::class);
    }

    

    public function media()
    {
        return $this->hasMany(ApplicationMedia::class,'job_application_id');
    }
}

