<?php

use App\Http\Controllers\RegistrationController;
use Illuminate\Support\Facades\Route;

Route::view('/', 'landing')->name('home');

Route::post('/registrations', RegistrationController::class)
    ->middleware('throttle:10,1')
    ->name('registrations.store');
