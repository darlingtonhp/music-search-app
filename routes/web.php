<?php

use App\Http\Controllers\AlbumController;
use App\Http\Controllers\ArtistController;
use App\Http\Controllers\AskController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DiscoveryController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\SavedArtistController;
use App\Http\Controllers\TrackController;
use Illuminate\Support\Facades\Route;


Route::redirect('/', '/dashboard');

Route::middleware(["auth", "verified"])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/track', [TrackController::class, 'index'])->name('track.index');
    Route::get('/album', [AlbumController::class, 'index'])->name('album.index');
    Route::get('/artist', [ArtistController::class, 'index'])->name('artist.index');

    Route::get('/ask', [AskController::class, 'index'])->name('ask');
    Route::post('/ask', [AskController::class, 'store'])->name('ask.store');
    Route::post('/ask/profile', [AskController::class, 'profile'])->name('ask.profile');
    Route::get('/discover', [DiscoveryController::class, 'discover'])->name('discover');
    Route::get('/insights', [DiscoveryController::class, 'insights'])->name('insights');
    Route::resource('listen-list', SavedArtistController::class)
        ->only(['index', 'store', 'update', 'destroy'])
        ->parameters(['listen-list' => 'savedArtist']);
});

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__ . '/auth.php';
