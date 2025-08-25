<?php

use App\Http\Controllers\EventController;
use App\Http\Controllers\WelcomeController;
use App\Http\Controllers\GaleriController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\MerchandiseController;

Route::resource('home', WelcomeController::class);
Route::resource('events', EventController::class);
Route::resource('galeri', GaleriController::class);
Route::resource('merchandise', MerchandiseController::class);

Route::get('/events/{id}/edit-image', [EventController::class, 'editImage'])->name('events.editImage');
Route::put('/events/{id}/update-image', [EventController::class, 'updateImage'])->name('events.updateImage');


