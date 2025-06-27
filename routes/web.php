<?php

use App\Models\Teacher;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CountryController;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\TeacherController;

Route::get('/', function () {
    return view('welcome');
});
Route::resource('country', CountryController::class);
Route::resource('students',StudentController::class);
Route::resource('teachers',TeacherController::class);



// require __DIR__.'/auth.php';
