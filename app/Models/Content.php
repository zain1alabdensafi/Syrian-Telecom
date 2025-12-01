<?php

namespace App\Models;

use App\Traits\HideNullAttributes;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Spatie\Translatable\HasTranslations;
class Content extends Model
{
    use HasFactory, HasTranslations;
    use HideNullAttributes;

    protected $table = 'contents';

    
     public $translatable = [
        'paragraph_title',
        'description',
        'location',
        'country',
        'capital'
    ];

    protected $fillable = [
        'section_id',
        'subsection_id',
        'paragraph_title',
        'description',
        'location',
        'special',
        'date',
        'phone_number',
        'email',
        'work_time',
        'branch',
        'country',
        'capital',
        'type_number',
        'callingCodes'
    ];

    // علاقة مع الوسائط الخاصة بالمحتوى
    public function mediaContents()
    {
        return $this->hasMany(MediaContent::class, 'content_id');
    }

    // علاقة مع القسم
    public function section()
    {
    return $this->belongsTo(Section::class,'section_id');
    }
    
    public function subsection()
    {
        return $this->belongsTo(SubSection::class,'subsection_id');
    }
    
}
//t5