<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Spatie\Translatable\HasTranslations;

class MediaFile extends Model
{
    public $table= 'media_files';
    
    use HasFactory,HasTranslations;
    
    public $translatable = ['title_media'];

    protected $fillable = [
        'job_announcement_id', 'title_media','type', 'file'
    ];

     protected $casts = [
        'file' => 'string'
    ];

    public function jobAnnouncement()
    {
        return $this->belongsTo(JobAnnouncement::class);
    }
}
