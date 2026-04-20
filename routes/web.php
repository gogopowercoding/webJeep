<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\JeepController;
use App\Http\Controllers\VillaController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\TripController;

Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/beranda', [HomeController::class, 'index'])->name('beranda');
Route::get('/jeep-dieng', [JeepController::class, 'index'])->name('jeep');
Route::get('/full-trip', [TripController::class, 'index'])->name('trip');
Route::get('/full-trip/{slug}', [TripController::class, 'show'])->name('trip.show');
Route::get('/kontak', [ContactController::class, 'index'])->name('kontak');
Route::post('/kontak', [ContactController::class, 'send'])->name('kontak.send');
Route::get('/jeep/{slug}', [JeepController::class, 'show'])->name('jeep.show');
