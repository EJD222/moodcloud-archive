<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\SentimentController;
use App\Livewire\About;
use App\Livewire\ContactUs;
use App\Livewire\SentimentAnalysis;
use App\Livewire\SentimentHistoryList;

<<<<<<< HEAD
Route::view('/', view: 'welcome')
    ->name('welcome');

Route::view('dashboard', 'dashboard')
=======
Route::view('/', 'welcome');

Route::view('dashboard', 'dashboard')
    ->middleware(['auth', 'verified'])
>>>>>>> 3ef48af861dba66df1e809b0131f2268db28d981
    ->name('dashboard');

Route::view('profile', 'profile')
    ->middleware(['auth'])
    ->name('profile');

<<<<<<< HEAD

Route::get('about', About::class)->name('about');
Route::get('contact-us', ContactUs::class)->name('contact-us');

// Add routes for Livewire components with the updated namespace
Route::middleware(['auth'])->group(function () {
=======
// Add routes for Livewire components with the updated namespace
Route::middleware(['auth'])->group(function () {
    Route::get('about', About::class)->name('about');
    Route::get('contact-us', ContactUs::class)->name('contact-us');
>>>>>>> 3ef48af861dba66df1e809b0131f2268db28d981
    Route::get('sentiment-analysis', SentimentAnalysis::class)->name('sentiment-analysis');
    Route::get('history', SentimentHistoryList::class)->name('history-index');
});

Route::post('/sentiment-analysis/analyze', [SentimentController::class, 'analyze'])->name('sentiment.analyze');
Route::post('/sentiment-analysis/audio-upload', [SentimentController::class, 'uploadAudio'])->name('sentiment.audio.upload');
<<<<<<< HEAD
Route::post('/sentiment/file-upload', [SentimentController::class, 'uploadDocument'])->name('sentiment.file.upload');
=======
>>>>>>> 3ef48af861dba66df1e809b0131f2268db28d981

require __DIR__.'/auth.php';