<?php

use App\Http\Controllers\ClubController;
use App\Http\Controllers\EventController;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\RegisterController;
use App\Http\Controllers\RegistrationController;
use Illuminate\Support\Facades\Route;

Route::middleware('guest')->group(function() {
  Route::get('/register', [RegisterController::class, 'create'])->name('register');
  Route::post('/register', [RegisterController::class, 'store']);
  Route::get('/login', [LoginController::class, 'create'])->name('login');
  Route::post('/login', [LoginController::class, 'store']);
});

Route::middleware('auth')->group(function() {
  Route::post('/logout', [LoginController::class, 'destroy'])->name('logout');
  Route::get('/my-events', [RegistrationController::class, 'index'])->name('registrations.index');
  Route::resource('clubs', ClubController::class);
  Route::post('/events/{event}/registration', [RegistrationController::class, 'store'])->name('registrations.store');
  Route::delete('/events/{event}/registration', [RegistrationController::class, 'destroy'])->name('registrations.destroy');
  Route::resource('events', EventController::class)->except(['index','show']);
});

Route::get('/', [PageController::class, 'home'])->name('home');
Route::get('/about', [PageController::class, 'about'])->name('about');
Route::get('/contact', [PageController::class, 'contact'])->name('contact');

Route::resource('events', EventController::class)->only(['index', 'show']);






