<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\AddressController;

Route::get('/address-autocomplete', [AddressController::class, 'index']);
Route::get('/address-search', [AddressController::class, 'search']);


Route::get('/', function () {
    return view('welcome');
});
