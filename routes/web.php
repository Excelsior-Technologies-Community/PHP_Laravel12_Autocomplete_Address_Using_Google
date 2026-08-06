<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AddressController;
use App\Models\Address;

Route::get('/address-autocomplete', [AddressController::class, 'index']);
Route::get('/address-search', [AddressController::class, 'search']);
Route::post('/addresses', [AddressController::class, 'store']);
Route::delete('/addresses/{address}', [AddressController::class, 'destroy']);

Route::get('/', function () {
    return view('welcome');
});
