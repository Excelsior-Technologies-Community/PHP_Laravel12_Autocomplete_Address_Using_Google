<?php

namespace App\Http\Controllers;

use App\Models\Address;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class AddressController extends Controller
{
    /**
     * Display the address autocomplete page
     * with all saved addresses.
     */
    public function index()
    {
        $addresses = Address::latest()->get();

        return view('addressAutocomplete', compact('addresses'));
    }

    /**
     * Search addresses using OpenStreetMap Nominatim.
     *
     * Searches specifically inside Gujarat, India.
     */
    public function search(Request $request)
    {
        $query = trim($request->q);

        if ($query === '') {
            return response()->json([]);
        }

        $searchText = $query . ', Gujarat, India';

        $response = Http::timeout(10)
            ->withHeaders([
                'User-Agent' => 'Laravel Gujarat Address App',
                'Accept-Language' => 'en',
            ])
            ->get('https://nominatim.openstreetmap.org/search', [
                'q' => $searchText,
                'format' => 'json',
                'addressdetails' => 1,
                'limit' => 10,
                'countrycodes' => 'in',
            ]);

        if (!$response->successful()) {
            return response()->json([
                'message' => 'Unable to search addresses right now.'
            ], 502);
        }

        return response()->json($response->json());
    }

    /**
     * Reverse geocode latitude and longitude.
     *
     * Used by the "Use My Current Location" feature.
     */
    public function reverseGeocode(Request $request)
    {
        $validated = $request->validate([
            'latitude' => 'required|numeric|between:-90,90',
            'longitude' => 'required|numeric|between:-180,180',
        ]);

        $response = Http::timeout(10)
            ->withHeaders([
                'User-Agent' => 'Laravel Gujarat Address App',
                'Accept-Language' => 'en',
            ])
            ->get('https://nominatim.openstreetmap.org/reverse', [
                'lat' => $validated['latitude'],
                'lon' => $validated['longitude'],
                'format' => 'json',
                'addressdetails' => 1,
                'zoom' => 18,
            ]);

        if (!$response->successful()) {
            return response()->json([
                'message' => 'Unable to find address for your current location.'
            ], 502);
        }

        $data = $response->json();

        if (empty($data) || empty($data['display_name'])) {
            return response()->json([
                'message' => 'No address could be found for your current location.'
            ], 404);
        }

        return response()->json([
            'success' => true,
            'data' => $data,
        ]);
    }

    /**
     * Store a selected address.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'full_address' => 'required|string|max:255',

            'house_number' => 'nullable|string|max:100',
            'road' => 'nullable|string|max:255',
            'locality' => 'nullable|string|max:255',
            'city' => 'nullable|string|max:255',
            'district' => 'nullable|string|max:255',
            'state' => 'nullable|string|max:255',
            'postal_code' => 'nullable|string|max:20',
            'country' => 'nullable|string|max:255',

            'latitude' => 'required|numeric|between:-90,90',
            'longitude' => 'required|numeric|between:-180,180',
        ]);

        $address = Address::create($validated);

        return response()->json([
            'success' => true,
            'message' => 'Address saved successfully.',
            'data' => $address,
        ]);
    }

    /**
     * Delete a saved address.
     */
    public function destroy(Address $address)
    {
        $address->delete();

        return response()->json([
            'success' => true,
            'message' => 'Address deleted successfully.',
        ]);
    }
}