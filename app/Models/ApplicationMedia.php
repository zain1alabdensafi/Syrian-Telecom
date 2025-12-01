<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ApplicationMedia extends Model
{
    public $table='application_media';
    use HasFactory;

    protected $fillable = [
        'job_application_id',
        'file_type',
        'file'
    ];

     protected $casts = [
        'file' => 'string',
    ];


    public function application()
    {
        return $this->belongsTo(JobApplication::class,'job_application_id');
    }
}

