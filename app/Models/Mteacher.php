<?php

namespace App\Models;
use App\UuidGenerator;

use Illuminate\Database\Eloquent\Model;

class Mteacher extends Model
{
    use UuidGenerator;
    protected $fillable=['name','subject','experience','availability','classroom'];
    
    public function classes(){
       return $this->belongsToMany(classroom::class,'mteacher_classrooms');
    }

}
