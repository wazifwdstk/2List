<?php

use App\Http\Controllers\CategoryController;
use App\Http\Controllers\NoteController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', fn () => redirect()->route('notes.index'));

Route::middleware('auth')->group(function () {
    // Breeze redirects here after login
    Route::get('/dashboard', fn () => redirect()->route('notes.index'))->name('dashboard');

    // Module 1: Notes
    Route::patch('notes/{note}/pin', [NoteController::class, 'togglePin'])->name('notes.pin');
    Route::resource('notes', NoteController::class);

    // Module 2: Categories
    Route::resource('categories', CategoryController::class)->except(['show']);

    // Module 3: Profile (from Breeze)
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__ . '/auth.php';
