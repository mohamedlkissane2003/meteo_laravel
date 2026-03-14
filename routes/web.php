<?php

use App\Http\Controllers\FavoriteCityController;
use App\Http\Controllers\WeatherController;
use Illuminate\Support\Facades\Route;

// Weather routes
Route::get('/', [WeatherController::class, 'index'])->name('weather.index');
Route::get('/weather/search', [WeatherController::class, 'search'])->name('weather.search');
Route::get('/weather/data', [WeatherController::class, 'getWeather'])->name('weather.data');

// Favorites routes (global favorites)
Route::get('/favorites', [FavoriteCityController::class, 'index'])->name('favorites.index');
Route::post('/favorites', [FavoriteCityController::class, 'store'])->name('favorites.store');
Route::delete('/favorites/{id}', [FavoriteCityController::class, 'destroy'])->name('favorites.destroy');
Route::get('/favorites/check', [FavoriteCityController::class, 'check'])->name('favorites.check');

