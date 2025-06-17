<?php

namespace App\Models;
use App\UuidGenerator;
use Illuminate\Support\Str;
use Illuminate\Database\Eloquent\Model;

class PrimeMinister extends Model
{
     use UuidGenerator;
    protected $fillable=['pname','age','country_id'];


   public function country()
{
    return $this->belongsTo(Country::class);
}

}

