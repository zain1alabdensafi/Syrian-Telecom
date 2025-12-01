<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CustomerReview extends Model
{
    public $table='customer_reviews';
    use HasFactory;
    protected $fillable=[
        'type',
        'opinion'
    ];

    
}
