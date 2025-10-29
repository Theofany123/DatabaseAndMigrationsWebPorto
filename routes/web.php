<?php

use Illuminate\Support\Facades\Route;
use App\Models\Hobby;
use App\Http\Controllers\ProjectController;
use App\Http\Controllers\ExperienceController;


Route::get('/', function () {
    return view('home');
})->name('home');

Route::get('/about', [ExperienceController::class, 'index'])->name('about');

Route::get('/project', [ProjectController::class, 'index'])->name('projects.index');

Route::get('/contact', function () {
    return view('contact');
})->name('contact');
