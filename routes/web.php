<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AddressController;

Route::get('/', function () {
    return view('welcome');
});

/*
|--------------------------------------------------------------------------
| Address Autocomplete
|--------------------------------------------------------------------------
*/

Route::get('/address-autocomplete', [AddressController::class, 'index'])
    ->name('address.autocomplete');


/*
|--------------------------------------------------------------------------
| Address Search
|--------------------------------------------------------------------------
*/

Route::get('/address-search', [AddressController::class, 'search'])
    ->name('address.search');


/*
|--------------------------------------------------------------------------
| Reverse Geocode
|--------------------------------------------------------------------------
*/

Route::get('/address-reverse-geocode', [AddressController::class, 'reverseGeocode'])
    ->name('address.reverse');


/*
|--------------------------------------------------------------------------
| Save Address
|--------------------------------------------------------------------------
*/

Route::post('/addresses', [AddressController::class, 'store'])
    ->name('addresses.store');


/*
|--------------------------------------------------------------------------
| Update Address
|--------------------------------------------------------------------------
*/

Route::put('/addresses/{address}', [AddressController::class, 'update'])
    ->name('addresses.update');


/*
|--------------------------------------------------------------------------
| Delete Address
|--------------------------------------------------------------------------
*/

Route::delete('/addresses/{address}', [AddressController::class, 'destroy'])
    ->name('addresses.destroy');


/*
|--------------------------------------------------------------------------
| Favorite / Unfavorite Address
|--------------------------------------------------------------------------
*/

Route::patch('/addresses/{address}/favorite', [AddressController::class, 'toggleFavorite'])
    ->name('addresses.favorite');


/*
|--------------------------------------------------------------------------
| Delete All Addresses
|--------------------------------------------------------------------------
*/

Route::delete('/addresses-delete-all', [AddressController::class, 'destroyAll'])
    ->name('addresses.destroyAll');
