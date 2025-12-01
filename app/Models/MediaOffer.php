<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MediaOffer extends Model
{
    public $table = 'media_offers';
    
    use HasFactory;
    
    protected $fillable = [
        'offer_id',
        'type',
        'file'
    ];
    
     protected $casts = [
        'file' => 'string'
    ];

    public function offer()
    {
        return $this->belongsTo(Offer::class);
    }
}
