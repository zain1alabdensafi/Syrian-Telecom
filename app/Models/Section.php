<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Section extends Model
{
    public $table= 'sections';
    use HasFactory;

        protected $fillable = [
        'page_id',
        'section_title',
        'isParent'
    ];

    public function pages()
    {
        return $this->belongsTo(Page::class);
    }

    
    public function subsection()
    {
        return $this->hasMany(SubSection::class);
    }
    
    public function contents()
    {
    return $this->hasMany(Content::class,'section_id');
    }
}
//t5