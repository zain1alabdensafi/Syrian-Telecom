<?php

namespace App\Models;

use App\Traits\HideNullAttributes;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SubSection extends Model
{
    use HasFactory, HideNullAttributes;
    
    protected $table = 'subsections';
    protected $fillable = [
        'section_id',
        'subsection_title'];

    public function sections()
    {
        return $this->belongsTo(Section::class);
    }
    
    // علاقة مع المحتويات
    public function contents()
    {
        return $this->hasMany(Content::class, 'subsection_id');
    }

   
}
//t5