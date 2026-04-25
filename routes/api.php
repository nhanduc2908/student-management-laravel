<?php

use App\Http\Controllers\Api\StudentApiController;
use Illuminate\Support\Facades\Route;

Route::middleware('auth:sanctum')->group(function () {
    // Student routes
    Route::get('/student/profile', [StudentApiController::class, 'profile']);
    Route::get('/student/courses', [StudentApiController::class, 'courses']);
    Route::post('/student/register', [StudentApiController::class, 'registerCourse']);
    Route::get('/student/grades', [StudentApiController::class, 'grades']);
    Route::get('/student/assignments', [StudentApiController::class, 'assignments']);
});