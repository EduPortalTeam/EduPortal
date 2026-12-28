<?php

use App\Http\Controllers\ContactEnquiryController;
use Illuminate\Support\Facades\Route;

// Homepage
Route::get('/', function () {
    return view('home');
});

// Authentication pages
Route::middleware('guest')->group(function () {
    Route::view('/login', 'auth.login')->name('login');
});

// Homepage contact form
Route::post('/contact', [ContactEnquiryController::class, 'store'])
    ->middleware('throttle:contact')
    ->name('contact.store');