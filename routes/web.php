<?php

use App\Http\Controllers\PublicController;
use Illuminate\Support\Facades\Route;

// Public Website Routes
Route::get('/', [PublicController::class, 'home'])->name('home');
Route::get('/about', [PublicController::class, 'about'])->name('about');
Route::get('/academics', [PublicController::class, 'academics'])->name('academics');
Route::get('/wall-of-fame', [PublicController::class, 'wallOfFame'])->name('wall-of-fame');
Route::get('/facilities', [PublicController::class, 'facilities'])->name('facilities');
Route::get('/notices', [PublicController::class, 'notices'])->name('notices');
Route::get('/notices/{notice}/download', [PublicController::class, 'downloadNotice'])->name('notices.download');
Route::get('/calendar', [PublicController::class, 'calendar'])->name('calendar');
Route::get('/contact', [PublicController::class, 'contact'])->name('contact');
Route::post('/contact', [PublicController::class, 'submitContact'])->name('contact.submit');
Route::get('/apply', [PublicController::class, 'apply'])->name('apply');
Route::post('/apply', [PublicController::class, 'submitApplication'])->name('apply.submit');
Route::get('/apply/confirmation/{referenceId}', [PublicController::class, 'applicationConfirmation'])->name('apply.confirmation');
