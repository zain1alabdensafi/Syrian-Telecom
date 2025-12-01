<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Procurement extends Model
{
    public $table= 'procurements';
    use HasFactory;

     protected $fillable = [
        'name',
        'description',
        'type',
        'submission_date',
        'completion_date',
        'ordering_organization',
        'publication_date',
    ];
}
