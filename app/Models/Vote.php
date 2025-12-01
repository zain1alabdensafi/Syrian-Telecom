<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Vote extends Model
{
    public $table='votes';
    use HasFactory;

    protected $fillable = [
        'poll_id',
        'selected_option',
        'device_id',
        'voted_at',
    ];

    protected $dates = ['voted_at'];

    public function poll()
    {
        return $this->belongsTo(Poll::class);
    }
}
