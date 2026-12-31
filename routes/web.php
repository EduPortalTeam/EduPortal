<?php

use App\Http\Controllers\ContactEnquiryController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ChatbotController;
Route::get('/', function () {
    return view('home');
});

// Homepage contact form
Route::post('/contact', [ContactEnquiryController::class, 'store'])
    ->middleware('throttle:contact')
    ->name('contact.store');
// AI Chatbot
Route::post('/chatbot/message', [ChatbotController::class, 'send'])
    ->middleware('throttle:10,1')
    ->name('chatbot.message');