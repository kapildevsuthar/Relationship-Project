<?php
namespace App\Models;
use App\UuidGenerator;
use App\Models\primeminister;
use Illuminate\Support\Str;
use Illuminate\Database\Eloquent\Model;

class Country extends Model
{
     use UuidGenerator;
    protected $fillable=['cname','capital','population'];

public function primeMinister()
   {
    return $this->hasOne(primeminister::class);
}

}