<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\SchoolController;

Route::get('/students', [SchoolController::class, 'students'])->name('students.index');

Route::get('/courses', [SchoolController::class, 'courses'])->name('courses.index');

Route::get('/students/{id}', [SchoolController::class, 'studentDetails'])->name('students.show');


Route::get('/', function () {
    return view('welcome');
});
