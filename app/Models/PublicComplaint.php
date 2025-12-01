<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PublicComplaint extends Model
{
    public $table='public_complaints';
    use HasFactory;
    
    protected $fillable = [
        'type',
        'full_name',
        'email',
        'email_confirmation',
        'branch', 
        'center', 
        'phone', 
        'last_complaint_date', 
        'complaint_for',
        'description',
        'status'
    ];
}
