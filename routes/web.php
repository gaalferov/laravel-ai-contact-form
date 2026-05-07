<?php

use App\Http\Controllers\ContactFormController;
use Illuminate\Support\Facades\Route;

Route::get('/contact', [ContactFormController::class, 'show'])->name('contact.show');
Route::post('/contact', [ContactFormController::class, 'submit'])->name('contact.submit')->middleware('throttle:5,1');

// Redirect root to contact form
Route::get('/', fn () => redirect()->route('contact.show'));
