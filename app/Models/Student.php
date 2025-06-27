<?php

namespace App\Models;
use App\UuidGenerator;
use Illuminate\Database\Eloquent\Model;

class Student extends Model
{
    use UuidGenerator;
    protected $fillable=['name','dob','email','teacher_id'];

    public function teacher() {
    return $this->belongsTo(Teacher::class);
}
}
