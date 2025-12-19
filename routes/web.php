<?php

use App\Http\Controllers\LocationController;
use App\Http\Controllers\SubscriptionController;
use Illuminate\Support\Facades\Route;

Route::get('/location', function () {
    return view('location');
});

Route::get('/', function () {
    return view('form');
});

Route::view('/form', 'form')->name('form');

Route::view('/subscribes', 'subscribes')->name('subscribes');

Route::get('/provinces', [LocationController::class, 'provinces']);
Route::get('/cities/{province}', [LocationController::class, 'cities']);
Route::get('/districts/{city}', [LocationController::class, 'districts']);
Route::get('/subdistricts/{district}', [
    LocationController::class,
    'subdistricts',
]);

Route::get('/subscribe', [SubscriptionController::class, 'create']);
Route::post('/subscribe', [SubscriptionController::class, 'store']);
