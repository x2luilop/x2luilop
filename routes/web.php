<?php

use App\Http\Controllers\ResumeController;
use Illuminate\Support\Facades\Route;

Route::get('/', [ResumeController::class, 'index'])->name('resume.index');
Route::get('/resume.pdf', [ResumeController::class, 'pdf'])
    ->middleware('throttle:resume-pdf')
    ->name('resume.pdf');
