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

        // 🔥 FORCE GUJARAT SEARCH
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
