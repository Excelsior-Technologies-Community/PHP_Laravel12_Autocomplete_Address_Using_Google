<?php

namespace App\Http\Controllers;

use App\Models\Address;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

/**
 * Controller for handling address autocomplete functionality
 * Uses OpenStreetMap's Nominatim API to search addresses specifically in Gujarat, India
 */
class AddressController extends Controller
{
    /**
     * Display the address autocomplete view with saved addresses
     *
     * @return \Illuminate\View\View
     */
    public function index()
    {
        $addresses = Address::latest()->get();

        return view('addressAutocomplete', compact('addresses'));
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
        $query = trim($request->q);

        if ($query === '') {
            return response()->json([]);
        }

        $searchText = $query . ', Gujarat, India';

        $response = Http::withHeaders([
            'User-Agent' => 'Laravel Gujarat Address App'
        ])->get('https://nominatim.openstreetmap.org/search', [
            'q' => $searchText,
            'format' => 'json',
            'addressdetails' => 1,
            'limit' => 10
        ]);

        return response()->json($response->json());
    }

    /**
     * Store a selected address
     *
     * @param Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'full_address' => 'required|string|max:255',
            'latitude' => 'required|numeric|between:-90,90',
            'longitude' => 'required|numeric|between:-180,180',
        ]);

        $address = Address::create($validated);

        return response()->json([
            'success' => true,
            'message' => 'Address saved successfully',
            'data' => $address,
        ]);
    }

    /**
     * Delete a saved address
     *
     * @param Address $address
     * @return \Illuminate\Http\JsonResponse
     */
    public function destroy(Address $address)
    {
        $address->delete();

        return response()->json([
            'success' => true,
            'message' => 'Address deleted successfully',
        ]);
    }
}
