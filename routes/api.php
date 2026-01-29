<?php

use App\Http\Controllers\Api\ResumeController;
use Illuminate\Support\Facades\Route;

Route::get('/users/{user}/resumes', [ResumeController::class, 'index']);
Route::get('/resumes/{resume}', [ResumeController::class, 'show']);
