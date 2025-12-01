<?php

namespace App\Models;

use App\Models\JobApplication;
use App\Models\MediaFile;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Spatie\Translatable\HasTranslations;

class JobAnnouncement extends Model
{
    public $table='job_announcements';
    use HasFactory,HasTranslations;

    public $translatable = ['title', 'description'];
    
    protected $fillable = [
        'title', 'description', 'governorate', 'start_date', 'end_date','status'
    ];

    public function applications()
{
    return $this->hasMany(JobApplication::class);
}


    public function mediaFiles()
    {
        return $this->hasMany(MediaFile::class);
    }
}
