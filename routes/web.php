<?php


use App\Http\Controllers\ClassroomController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CountryController;
use App\Http\Controllers\MteacherController;
use App\Http\Controllers\StudentController;

use App\Http\Controllers\TeacherController;

Route::get('/', function () {
    return view('welcome');
});
// one to one route 
Route::resource('country', CountryController::class);

// one to many route
Route::resource('students',StudentController::class);
Route::resource('teachers',TeacherController::class);

// many to many 
Route::resource('mteacher',MteacherController::class);
Route::resource('classroom',ClassroomController::class);


// require __DIR__.'/auth.php';
