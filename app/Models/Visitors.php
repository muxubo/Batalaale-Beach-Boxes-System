<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Boxes2;
use App\Models\City;
use App\Models\Country;

class Visitors extends Model
{
    protected $guarded = [];

    public function box(){

        return $this->belongsTo(Boxes2::class,'box_id','id');

    }
    public function city(){

        return $this->belongsTo(City::class,'city_id','id');

    }
    public function country(){

        return $this->belongsTo(Country::class,'country_id','id');

    }

}
