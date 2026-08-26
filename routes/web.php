<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AddressController;

Route::get('/address-autocomplete', [AddressController::class, 'index'])
    ->name('address.autocomplete');

Route::get('/address-search', [AddressController::class, 'search'])
    ->name('address.search');

Route::get('/address-reverse-geocode', [AddressController::class, 'reverseGeocode'])
    ->name('address.reverse');

Route::post('/addresses', [AddressController::class, 'store'])
    ->name('addresses.store');

Route::delete('/addresses/{address}', [AddressController::class, 'destroy'])
    ->name('addresses.destroy');

Route::get('/', function () {
    return view('welcome');
});