# PHP_Laravel12_Autocomplete_Address_Using_Googl

# Step 1: Install Laravel 12 and Create PHP_Laravel12_Autocomplete_Address_Using_Google Project
# STEP 2: Composer command (IMPORTANT)
```php
composer create-project laravel/laravel PHP_Laravel12_Autocomplete_Address_Using_Google
```

# Step 3 : Create controller command
```php
php artisan make:controller AddressController
``` 
```php
<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

/**
 * Controller for handling address autocomplete functionality
 * Uses OpenStreetMap's Nominatim API to search addresses specifically in Gujarat, India
 */
class AddressController extends Controller
{
    /**
     * Display the address autocomplete view
     * 
     * This method simply returns the Blade view that contains
     * the frontend autocomplete interface (input field + JavaScript)
     * 
     * @return \Illuminate\View\View
     */
    public function index()
    {
        return view('addressAutocomplete');
    }

    /**
     * Search for addresses via AJAX request
     * 
     * Handles autocomplete search requests from frontend.
     * Forces all searches to be limited to Gujarat, India for location accuracy.
     * 
     * @param Request $request - Contains 'q' parameter with search query
     * @return \Illuminate\Http\JsonResponse - JSON array of address results
     */
    public function search(Request $request)
    {
        // Get search query from request and remove extra whitespace
        $query = trim($request->q);

        // If query is empty, return empty JSON array to clear suggestions
        if ($query === '') {
            return response()->json([]);
        }

        //  FORCE GUJARAT SEARCH
        // Append 'Gujarat, India' to every search to restrict results
        // This ensures all autocomplete results are from Gujarat only
        $searchText = $query . ', Gujarat, India';

        // Make HTTP GET request to OpenStreetMap Nominatim API
        $response = Http::withHeaders([
            // Custom User-Agent header (required by Nominatim policy)
            'User-Agent' => 'Laravel Gujarat Address App'
        ])->get('https://nominatim.openstreetmap.org/search', [
            // Search query with Gujarat restriction
            'q' => $searchText,
            // Return response as JSON format
            'format' => 'json',
            // Include detailed address components (street, city, state, etc.)
            'addressdetails' => 1,
            // Limit results to maximum 10 suggestions
            'limit' => 10
        ]);

        // Return API response directly as JSON
        // Contains array of objects with place_id, display_name, lat, lon, etc.
        return response()->json($response->json());
    }
}
``` 
# Step 4 : Create Web.php route
```php
use App\Http\Controllers\AddressController;

Route::get('/address-autocomplete', [AddressController::class, 'index']);
Route::get('/address-search', [AddressController::class, 'search']);
``` 
# Step 5 : Create Blade file into resource/view folder

# Resource/view/ addressAutocomplete.blade.php
```php
<!DOCTYPE html>
<html lang="en">
<head>
    <title>FREE Address Autocomplete</title>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- Bootstrap CSS for responsive styling and form components -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- jQuery for DOM manipulation and AJAX requests -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

    <style>
        /* Custom CSS for suggestion dropdown */
        .suggestion-box {
            border: 1px solid #ccc;
            max-height: 220px;
            overflow-y: auto;
            background: #fff;
            position: absolute;
            width: 100%;
            z-index: 999; /* Ensures dropdown appears above other elements */
        }
        
        .suggestion-item {
            padding: 10px;
            cursor: pointer;
            border-bottom: 1px solid #eee;
        }
        
        .suggestion-item:hover {
            background-color: #f0f0f0; /* Hover effect for better UX */
        }
    </style>
</head>

<body>
    <div class="container mt-5">
        <!-- Page title -->
        <h3 class="mb-3">FREE Address Autocomplete</h3>

        <!--  MAIN SEARCH INPUT WITH DROPDOWN -->
        <div class="mb-3 position-relative">
            <!-- Address input field - triggers autocomplete on typing -->
            <input type="text"
                   id="address"
                   class="form-control"
                   placeholder="Start typing address...">

            <!-- Suggestions dropdown (hidden by default) -->
            <div id="suggestions" class="suggestion-box d-none"></div>
        </div>

        <!-- Coordinates display (read-only) -->
        <div class="mb-3">
            <label class="form-label">Latitude</label>
            <input type="text" id="lat" class="form-control" readonly>
        </div>

        <div class="mb-3">
            <label class="form-label">Longitude</label>
            <input type="text" id="lon" class="form-control" readonly>
        </div>
    </div>

    <script>
    $(document).ready(function () {
        //  TRACK PREVIOUS AJAX REQUEST (prevents race conditions)
        let xhr = null;

        //  REAL-TIME AUTOCOMPLETE ON INPUT
        $('#address').on('input', function () {
            let query = $(this).val().trim();

            // Clear suggestions if query is empty
            if (query.length < 1) {
                $('#suggestions').addClass('d-none').html('');
                return;
            }

            //  CANCEL PREVIOUS REQUEST (debouncing technique)
            // Prevents multiple overlapping requests when user types fast
            if (xhr !== null) {
                xhr.abort();
            }

            //  INSTANT UI FEEDBACK - Show loading state immediately
            $('#suggestions')
                .removeClass('d-none')
                .html('<div class="suggestion-item">Searching...</div>');

            //  NEW AJAX REQUEST TO LARAVEL CONTROLLER
            xhr = $.ajax({
                url: '/address-search', // Matches Laravel route
                method: 'GET',
                data: { q: query },     // Search query parameter
                success: function (data) {
                    // No results found
                    if (!data.length) {
                        $('#suggestions').html(
                            '<div class="suggestion-item">No result</div>'
                        );
                        return;
                    }

                    //  BUILD SUGGESTIONS HTML
                    let html = '';
                    data.forEach(function (item) {
                        html += `
                            <div class="suggestion-item"
                                 data-name="${item.display_name}"
                                 data-lat="${item.lat}"
                                 data-lon="${item.lon}">
                                ${item.display_name}
                            </div>
                        `;
                    });

                    $('#suggestions').html(html);
                },
                error: function () {
                    // Hide suggestions on error
                    $('#suggestions').html('').addClass('d-none');
                }
            });
        });

        //  SUGGESTION CLICK HANDLER (dynamic events)
        $(document).on('click', '.suggestion-item', function () {
            // Safety check
            if (!$(this).data('name')) return;

            //  FILL FORM WITH SELECTED ADDRESS
            $('#address').val($(this).data('name'));
            $('#lat').val($(this).data('lat'));
            $('#lon').val($(this).data('lon'));

            // Hide dropdown
            $('#suggestions').addClass('d-none').html('');
        });
    });
    </script>
</body>
</html>
``` 
# Step 6 : Now run server in terminal 
```php
php artisan serve 
```  
# And Now Paste this Url in Browser http://127.0.0.1:8000/address-autocomplete

<img width="1603" height="590" alt="image" src="https://github.com/user-attachments/assets/ae69945c-4296-4cf1-b0f2-0807bad72c0b" />
<img width="1599" height="587" alt="image" src="https://github.com/user-attachments/assets/d443b590-d82c-4ad7-979e-388997a1d716" />
