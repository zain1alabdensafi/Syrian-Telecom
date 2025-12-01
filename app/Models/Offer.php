<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Spatie\Translatable\HasTranslations;

class Offer extends Model
{
    public $table='offers';
    use HasFactory, HasTranslations;

      public $translatable = [
        'name_offer',
        'description',
    ];

    protected $fillable=[
        'service_id',
        'name_offer',
        'description',
        'valid_until',
        'type_offer',
        'price'
    ];
    
    public function service()
    {
        return $this->belongsTo(Service::class,'service_id');
    }

    public function mediaoffers()
    {
        return $this->hasMany(MediaOffer::class,'offer_id');
    }
}
