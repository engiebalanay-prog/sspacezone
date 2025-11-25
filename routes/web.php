<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\TweetController;
use Illuminate\Support\Facades\Route;

// Public Route (Welcome Page)
Route::get('/', function () {
    return view('welcome');
});

// Protected Routes (Requires Login)

Route::middleware('auth')->group(function () {
    // Main Feed (Redirect dashboard to tweets)
    Route::get('/dashboard', function () {
        return redirect()->route('tweets.index');
    })->name('dashboard');

    // Tweet Management Routes
    Route::resource('tweets', TweetController::class)->except(['create', 'show']);

    // Like Tweet Route
    Route::post('/tweets/{tweet}/like', [\App\Http\Controllers\TweetController::class, 'like'])->name('tweets.like');

    // User Profile Route (for users.show)
    Route::get('/users/{user}', [\App\Http\Controllers\UserProfileController::class, 'show'])->name('users.show');

    // Profile Routes (Default Breeze)
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';