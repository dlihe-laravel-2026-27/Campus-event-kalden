<?php

use App\Http\Controllers\ClubController;
use App\Http\Controllers\EventController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\RegistrationController;
use Illuminate\Support\Facades\Route;

// Route::get('/', function () {
//     return view('welcome');
// });

Route::get('/', [PageController::class, 'home'])->name('home');
Route::get('/about', [PageController::class, 'about'])->name('about');
Route::get('/contact', [PageController::class, 'contact'])->name('contact');
// '/' => http:://127.0.0.1:8002

Route::resource('events', EventController::class);
Route::resource('clubs', ClubController::class);

// Same address, two verbs: POST registers, DELETE cancels.
Route::post('/events/{event}/registration', [RegistrationController::class, 'store'])->name('registrations.store');
Route::delete('/events/{event}/registration', [RegistrationController::class, 'destroy'])->name('registrations.destroy');
Route::get('/my-events', [RegistrationController::class, 'index'])->name('registrations.index');

