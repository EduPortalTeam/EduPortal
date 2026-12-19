<?php

use App\Http\Controllers\ContactEnquiryController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('home');
});

// Homepage contact form
Route::post('/contact', [ContactEnquiryController::class, 'store'])
    ->middleware('throttle:contact')
    ->name('contact.store');
