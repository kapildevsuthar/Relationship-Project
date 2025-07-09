<?php

namespace App\Models;
use App\UuidGenerator;
use Illuminate\Database\Eloquent\Model;

class Classroom extends Model
{
    use UuidGenerator;
    protected $fillable=['class','roomnumber','section'];

    public function mteachers(){
        return $this->belongsToMany(mteacher::class,'mteacher_classrooms');
    }
}
