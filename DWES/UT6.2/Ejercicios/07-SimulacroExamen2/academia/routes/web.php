<?php

use App\Http\Controllers\CourseController;
use App\Http\Controllers\EnrollmentController;
use Illuminate\Support\Facades\Route;

Route::redirect('/','/courses');

Route::resource('courses',CourseController::class);

Route::post('/courses/{course}/enroll',[EnrollmentController::class,'store'])
    ->name('courses.enroll');

Route::get('enrollments',[EnrollmentController::class,'index'])
    ->name('enrollments.index');