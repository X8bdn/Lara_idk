<?php

use App\Http\Controllers\Auth\RegisteredUserController;
use App\Http\Controllers\Auth\SessionsController;
use App\Http\Controllers\NoteController;
use App\Http\Controllers\NotificationController;
use App\Models\Note;
use Illuminate\Support\Facades\Route;

// Lecture 1 + 6: simple public pages (the home page also makes the default test pass)
Route::get('/', fn () => view('welcome'))->name('home');
Route::view('/about', 'about')->name('about');

// Lecture 4: registration / login are for guests only
Route::get('/register', [RegisteredUserController::class, 'create'])->middleware('guest');
Route::post('/register', [RegisteredUserController::class, 'store'])->middleware('guest');

Route::get('/login', [SessionsController::class, 'create'])->name('login')->middleware('guest');
Route::post('/login', [SessionsController::class, 'store'])->middleware('guest');

// Lectures 2, 4, 5: every note route needs a logged-in user AND a policy check.
// NB: /notes/create must be declared before /notes/{note}.
Route::middleware('auth')->group(function () {
    Route::delete('/logout', [SessionsController::class, 'destroy']);

    Route::get('/notes', [NoteController::class, 'index'])->name('notes.index')->can('viewAny', Note::class);
    Route::get('/notes/create', [NoteController::class, 'create'])->name('notes.create')->can('create', Note::class);
    Route::post('/notes', [NoteController::class, 'store'])->name('notes.store')->can('create', Note::class);
    Route::get('/notes/{note}', [NoteController::class, 'show'])->name('notes.show')->can('view', 'note');
    Route::get('/notes/{note}/edit', [NoteController::class, 'edit'])->name('notes.edit')->can('update', 'note');
    Route::patch('/notes/{note}', [NoteController::class, 'update'])->name('notes.update')->can('update', 'note');
    Route::delete('/notes/{note}', [NoteController::class, 'destroy'])->name('notes.destroy')->can('delete', 'note');

    // Lecture 6: in-app notifications (database channel)
    Route::get('/notifications', [NotificationController::class, 'index'])->name('notifications.index');

    // Lecture 5, exercise 1: a gate-protected page (non-admins get a 404)
    Route::view('/admin', 'admin')->name('admin')->can('view-admin');
});
