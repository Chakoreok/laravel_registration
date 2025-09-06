<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\RegistrationController;

// Homepage route (named 'home')
Route::get('/', function () {
    return view('home');
})->name('home');

// Registration form routes
Route::get('/register', [RegistrationController::class, 'showForm'])->name('register.form');
Route::post('/register', [RegistrationController::class, 'submitForm'])->name('register.submit');
