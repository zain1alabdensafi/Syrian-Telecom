<?php

namespace App\Models;

use App\Traits\HideNullAttributes;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Spatie\Translatable\HasTranslations;


class MediaContent extends Model
{
    use HasFactory, HasTranslations ;
    use HideNullAttributes;


    protected $table = 'media_contents';

     public $translatable = [
        'title',
    ];

    protected $fillable = [
    'content_id',
    'title',
    'files_for_hr',
    'type',
    'file'
    ];

    protected $casts = [
        'files_for_hr'=> 'string',
        'file' => 'string'
    ];

    // علاقة مع المحتوى
    public function content()
    {
        return $this->belongsTo(Content::class);
    }
}
//t5