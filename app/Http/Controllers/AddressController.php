<?php

namespace App\Http\Controllers;

use App\Models\Address;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class AddressController extends Controller
{
    /**
     * Display address autocomplete page.
     */
    public function index()
    {
        $addresses = Address::latest()->get();

        return view('addressAutocomplete', compact('addresses'));
    }

    /**
     * Search addresses using OpenStreetMap Nominatim.
     */
    public function search(Request $request)
    {
        $query = trim($request->q);

        if ($query === '') {
            return response()->json([]);
        }

        $searchText = $query . ', Gujarat, India';

        try {
            $response = Http::timeout(10)
                ->withHeaders([
                    'User-Agent' => 'Laravel Gujarat Address App',
                    'Accept-Language' => 'en',
                ])
                ->get(
                    'https://nominatim.openstreetmap.org/search',
                    [
                        'q' => $searchText,
                        'format' => 'json',
                        'addressdetails' => 1,
                        'limit' => 10,
                        'countrycodes' => 'in',
                    ]
                );

            if (!$response->successful()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Unable to search addresses right now.',
                ], 502);
            }

            return response()->json($response->json());
        } catch (\Throwable $e) {
            return response()->json([
                'success' => false,
                'message' => 'Address search failed. Please try again.',
            ], 500);
        }
    }

    /**
     * Reverse geocode current location.
     */
    public function reverseGeocode(Request $request)
    {
        $validated = $request->validate([
            'latitude' => 'required|numeric|between:-90,90',
            'longitude' => 'required|numeric|between:-180,180',
        ]);

        try {
            $response = Http::timeout(10)
                ->withHeaders([
                    'User-Agent' => 'Laravel Gujarat Address App',
                    'Accept-Language' => 'en',
                ])
                ->get(
                    'https://nominatim.openstreetmap.org/reverse',
                    [
                        'lat' => $validated['latitude'],
                        'lon' => $validated['longitude'],
                        'format' => 'json',
                        'addressdetails' => 1,
                        'zoom' => 18,
                    ]
                );

            if (!$response->successful()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Unable to find address for your current location.',
                ], 502);
            }

            $data = $response->json();

            if (
                empty($data) ||
                empty($data['display_name'])
            ) {
                return response()->json([
                    'success' => false,
                    'message' => 'No address could be found for your current location.',
                ], 404);
            }

            return response()->json([
                'success' => true,
                'message' => 'Current location address detected successfully.',
                'data' => $data,
            ]);
        } catch (\Throwable $e) {
            return response()->json([
                'success' => false,
                'message' => 'Unable to find your current location address.',
            ], 500);
        }
    }

    /**
     * Store selected address.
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

        $validated['is_favorite'] = false;

        $address = Address::create($validated);

        return response()->json([
            'success' => true,
            'message' => 'Address saved successfully.',
            'data' => $address,
        ]);
    }

    /**
     * Update address.
     */
    public function update(Request $request, Address $address)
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
        ]);

        $address->update($validated);

        return response()->json([
            'success' => true,
            'message' => 'Address updated successfully.',
            'data' => $address->fresh(),
        ]);
    }

    /**
     * Toggle favorite status.
     */
    public function toggleFavorite(Address $address)
    {
        $address->is_favorite = !$address->is_favorite;
        $address->save();

        return response()->json([
            'success' => true,
            'message' => $address->is_favorite
                ? 'Address added to favorites.'
                : 'Address removed from favorites.',
            'is_favorite' => (bool) $address->is_favorite,
        ]);
    }

    /**
     * Delete one address.
     */
    public function destroy(Address $address)
    {
        $address->delete();

        return response()->json([
            'success' => true,
            'message' => 'Address deleted successfully.',
        ]);
    }

    /**
     * Delete all saved addresses.
     */
    public function destroyAll()
    {
        $count = Address::count();

        Address::query()->delete();

        return response()->json([
            'success' => true,
            'message' => $count > 0
                ? 'All saved addresses deleted successfully.'
                : 'No saved addresses to delete.',
        ]);
    }
}
