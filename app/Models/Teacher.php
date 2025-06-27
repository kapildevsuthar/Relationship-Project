<?php

namespace App\Models;
use App\UuidGenerator;
use Illuminate\Database\Eloquent\Model;

class Teacher extends Model
{
    use UuidGenerator;
    
    protected $fillable=['name','mobile','email','subject'];

  public function students() {
    return $this->hasMany(Student::class);
}
}
