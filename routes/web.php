<?php

use App\Http\Controllers\DeveloperController;
use App\Http\Controllers\StudentController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('pages.index');
});

// Developers Route
Route::resource('devs', DeveloperController::class);

// Student Route
Route::resource('student', StudentController::class);