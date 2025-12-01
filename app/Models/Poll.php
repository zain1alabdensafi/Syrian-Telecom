<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Spatie\Translatable\HasTranslations;

class Poll extends Model
{
    public $table='polls';
    use HasFactory, HasTranslations;

    public $translatable = [
        'question'];

    protected $fillable = [
        'question',
        'options',
        'active',
    ];

       protected $casts = [
        'question' => 'array',
        'options' => 'array',
        'active' => 'boolean',
    ];
    

     public function votes()
    {
        return $this->hasMany(Vote::class);
    }

}
