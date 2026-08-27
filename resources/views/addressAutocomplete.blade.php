<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1">

    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>Address Autocomplete & Location Finder</title>

    <!-- Bootstrap -->
    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css"
        rel="stylesheet">

    <!-- Leaflet -->
    <link
        rel="stylesheet"
        href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css">

    <!-- jQuery -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

    <style>
        body {
            background: #f5f7fb;
        }

        .main-container {
            max-width: 1000px;
            margin: 40px auto;
        }

        .card {
            border: none;
            border-radius: 14px;
            box-shadow: 0 4px 18px rgba(0, 0, 0, 0.08);
        }

        .suggestion-box {
            border: 1px solid #ccc;
            max-height: 250px;
            overflow-y: auto;
            background: #fff;
            position: absolute;
            width: 100%;
            z-index: 9999;
            border-radius: 0 0 8px 8px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.08);
        }

        .suggestion-item {
            padding: 12px 14px;
            cursor: pointer;
            border-bottom: 1px solid #eee;
            font-size: 14px;
        }

        .suggestion-item:hover {
            background: #f0f4ff;
        }

        .suggestion-item:last-child {
            border-bottom: none;
        }

        #map {
            height: 350px;
            width: 100%;
            border-radius: 10px;
            border: 1px solid #ddd;
        }

        .saved-address-item {
            padding: 15px;
            border-bottom: 1px solid #eee;
        }

        .saved-address-item:last-child {
            border-bottom: none;
        }

        .saved-address-item:hover {
            background: #f9fafc;
        }

        .location-btn,
        .direction-btn {
            min-width: 220px;
        }

        .status-message {
            display: none;
            margin-top: 10px;
        }

        .address-details-card {
            background: #f8f9fa;
            border-radius: 10px;
            padding: 18px;
            margin-top: 15px;
        }

        .detail-value {
            font-weight: 500;
            color: #333;
        }

        .detail-label {
            color: #6c757d;
            font-size: 13px;
            margin-bottom: 2px;
        }

        .empty-details {
            color: #888;
            font-style: italic;
        }

        .action-buttons {
            display: flex;
            gap: 10px;
            flex-wrap: wrap;
        }

        .favorite-btn {
            font-size: 22px;
            border: none;
            background: transparent;
            cursor: pointer;
            padding: 3px 8px;
        }

        .favorite-btn:hover {
            transform: scale(1.15);
        }

        .favorite-btn:disabled {
            opacity: 0.5;
            cursor: not-allowed;
        }

        /*
        |--------------------------------------------------------------------------
        | Success Message
        |--------------------------------------------------------------------------
        */

        #successMessage {
            display: none;
            position: fixed;
            top: 20px;
            right: 20px;
            z-index: 99999;
            min-width: 320px;
            max-width: 450px;
            box-shadow: 0 5px 20px rgba(0, 0, 0, 0.15);
        }

        /*
        |--------------------------------------------------------------------------
        | Error Message
        |--------------------------------------------------------------------------
        */

        #errorMessage {
            display: none;
            position: fixed;
            top: 20px;
            right: 20px;
            z-index: 99999;
            min-width: 320px;
            max-width: 450px;
            box-shadow: 0 5px 20px rgba(0, 0, 0, 0.15);
        }

        @media (max-width: 576px) {

            .main-container {
                margin: 20px auto;
            }

            .action-buttons button {
                width: 100%;
            }

            #successMessage,
            #errorMessage {
                left: 15px;
                right: 15px;
                min-width: auto;
            }
        }
    </style>

</head>

<body>

    <!-- ========================================================= -->
    <!-- SUCCESS MESSAGE -->
    <!-- ========================================================= -->

    <div
        id="successMessage"
        class="alert alert-success alert-dismissible fade show"
        role="alert">

        <strong>Success!</strong>

        <span id="successMessageText"></span>

        <button
            type="button"
            class="btn-close"
            onclick="hideSuccessMessage()">
        </button>

    </div>


    <!-- ========================================================= -->
    <!-- ERROR MESSAGE -->
    <!-- ========================================================= -->

    <div
        id="errorMessage"
        class="alert alert-danger alert-dismissible fade show"
        role="alert">

        <strong>Error!</strong>

        <span id="errorMessageText"></span>

        <button
            type="button"
            class="btn-close"
            onclick="hideErrorMessage()">
        </button>

    </div>


    <div class="container main-container">

        <!-- ========================================================= -->
        <!-- MAIN CARD -->
        <!-- ========================================================= -->

        <div class="card p-4">

            <div class="mb-4">

                <h3 class="mb-1">
                    📍 Address Autocomplete
                </h3>

                <p class="text-muted mb-0">
                    Search a Gujarat address or use your current location.
                </p>

            </div>


            <!-- ========================================================= -->
            <!-- SEARCH ADDRESS -->
            <!-- ========================================================= -->

            <div class="mb-3 position-relative">

                <label class="form-label fw-bold">
                    Search Address
                </label>

                <input
                    type="text"
                    id="address"
                    class="form-control form-control-lg"
                    placeholder="Start typing address..."
                    autocomplete="off">

                <div
                    id="suggestions"
                    class="suggestion-box d-none">
                </div>

            </div>


            <!-- ========================================================= -->
            <!-- CURRENT LOCATION -->
            <!-- ========================================================= -->

            <div class="mb-4">

                <button
                    type="button"
                    id="currentLocationBtn"
                    class="btn btn-primary location-btn">

                    📍 Use My Current Location

                </button>

                <div
                    id="locationStatus"
                    class="alert status-message">
                </div>

            </div>


            <!-- ========================================================= -->
            <!-- LATITUDE / LONGITUDE -->
            <!-- ========================================================= -->

            <div class="row">

                <div class="col-md-6 mb-3">

                    <label class="form-label fw-bold">
                        Latitude
                    </label>

                    <div class="input-group">

                        <input
                            type="text"
                            id="lat"
                            class="form-control"
                            readonly>

                        <button
                            class="btn btn-outline-secondary"
                            type="button"
                            onclick="copyToClipboard('lat')">

                            Copy

                        </button>

                    </div>

                </div>


                <div class="col-md-6 mb-3">

                    <label class="form-label fw-bold">
                        Longitude
                    </label>

                    <div class="input-group">

                        <input
                            type="text"
                            id="lon"
                            class="form-control"
                            readonly>

                        <button
                            class="btn btn-outline-secondary"
                            type="button"
                            onclick="copyToClipboard('lon')">

                            Copy

                        </button>

                    </div>

                </div>

            </div>


            <!-- ========================================================= -->
            <!-- ADDRESS DETAILS -->
            <!-- ========================================================= -->

            <div class="address-details-card">

                <h5 class="mb-3">
                    🏠 Address Details
                </h5>

                <div
                    id="addressDetails"
                    class="row">

                    <div class="col-12">

                        <span class="empty-details">
                            Select an address to view detailed address information.
                        </span>

                    </div>

                </div>

            </div>


            <!-- ========================================================= -->
            <!-- ACTION BUTTONS -->
            <!-- ========================================================= -->

            <div class="mt-4 mb-4 action-buttons">

                <button
                    id="saveAddressBtn"
                    class="btn btn-success"
                    disabled>

                    💾 Save Address

                </button>

                <button
                    id="getDirectionsBtn"
                    class="btn btn-warning direction-btn"
                    disabled>

                    🧭 Get Directions

                </button>

            </div>


            <!-- ========================================================= -->
            <!-- MAP -->
            <!-- ========================================================= -->

            <div class="mb-4">

                <label class="form-label fw-bold">
                    Selected Location
                </label>

                <div id="map"></div>

            </div>

        </div>


        <!-- ========================================================= -->
        <!-- SAVED ADDRESSES -->
        <!-- ========================================================= -->

        <div class="card p-4 mt-4">

            <div
                class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">

                <h4 class="mb-0">
                    📌 Saved Addresses
                </h4>

                @if($addresses->count() > 0)

                <button
                    type="button"
                    id="clearAllBtn"
                    class="btn btn-danger btn-sm">

                    🗑️ Clear All

                </button>

                @endif

            </div>


            <!-- ========================================================= -->
            <!-- SEARCH SAVED ADDRESSES -->
            <!-- ========================================================= -->

            @if($addresses->count() > 0)

            <div class="mb-3">

                <input
                    type="text"
                    id="savedAddressSearch"
                    class="form-control"
                    placeholder="🔍 Search saved addresses...">

            </div>

            @endif


            <!-- ========================================================= -->
            <!-- SAVED ADDRESS LIST -->
            <!-- ========================================================= -->

            <div
                class="list-group"
                id="savedAddressesList">

                @forelse($addresses as $addr)

                <div
                    class="list-group-item saved-address-item"
                    data-id="{{ $addr->id }}"
                    data-search="{{ strtolower($addr->full_address . ' ' . ($addr->city ?? '') . ' ' . ($addr->state ?? '') . ' ' . ($addr->postal_code ?? '')) }}">

                    <div
                        class="d-flex justify-content-between align-items-start gap-3">

                        <!-- ADDRESS INFORMATION -->

                        <div class="flex-grow-1">

                            <strong>
                                {{ $addr->full_address }}
                            </strong>

                            <br>

                            <small class="text-muted">

                                {{ $addr->latitude }},
                                {{ $addr->longitude }}

                            </small>


                            @if(
                            $addr->city ||
                            $addr->state ||
                            $addr->postal_code
                            )

                            <div class="mt-2">

                                @if($addr->city)

                                <span class="badge bg-light text-dark">
                                    {{ $addr->city }}
                                </span>

                                @endif

                                @if($addr->state)

                                <span class="badge bg-light text-dark">
                                    {{ $addr->state }}
                                </span>

                                @endif

                                @if($addr->postal_code)

                                <span class="badge bg-light text-dark">
                                    {{ $addr->postal_code }}
                                </span>

                                @endif

                            </div>

                            @endif

                        </div>


                        <!-- ================================================= -->
                        <!-- ACTION BUTTONS -->
                        <!-- ================================================= -->

                        <div class="d-flex gap-1 flex-wrap">

                            <!-- FAVORITE -->

                            <button
                                type="button"
                                class="favorite-btn toggle-favorite"
                                data-id="{{ $addr->id }}"
                                title="{{ $addr->is_favorite ? 'Remove from favorites' : 'Add to favorites' }}">

                                {{ $addr->is_favorite ? '⭐' : '☆' }}

                            </button>


                            <!-- SHARE -->

                            <button
                                type="button"
                                class="btn btn-sm btn-info share-address"
                                data-id="{{ $addr->id }}"
                                data-address="{{ $addr->full_address }}"
                                data-lat="{{ $addr->latitude }}"
                                data-lon="{{ $addr->longitude }}"
                                title="Share">

                                📤

                            </button>


                            <!-- EDIT -->

                            <button
                                type="button"
                                class="btn btn-sm btn-primary edit-address"

                                data-id="{{ $addr->id }}"

                                data-full-address="{{ $addr->full_address }}"

                                data-house-number="{{ $addr->house_number }}"

                                data-road="{{ $addr->road }}"

                                data-locality="{{ $addr->locality }}"

                                data-city="{{ $addr->city }}"

                                data-district="{{ $addr->district }}"

                                data-state="{{ $addr->state }}"

                                data-postal-code="{{ $addr->postal_code }}"

                                data-country="{{ $addr->country }}"

                                title="Edit">

                                ✏️

                            </button>


                            <!-- DELETE -->

                            <button
                                type="button"
                                class="btn btn-sm btn-danger delete-address"
                                data-id="{{ $addr->id }}"
                                title="Delete">

                                🗑️

                            </button>

                        </div>

                    </div>

                </div>

                @empty

                <div
                    class="list-group-item text-muted"
                    id="noSavedAddresses">

                    No saved addresses yet.

                </div>

                @endforelse

            </div>

        </div>

    </div>


    <!-- ========================================================= -->
    <!-- EDIT MODAL -->
    <!-- ========================================================= -->

    <div
        class="modal fade"
        id="editAddressModal"
        tabindex="-1"
        aria-hidden="true">

        <div class="modal-dialog modal-lg">

            <div class="modal-content">

                <div class="modal-header">

                    <h5 class="modal-title">
                        ✏️ Edit Address
                    </h5>

                    <button
                        type="button"
                        class="btn-close"
                        data-bs-dismiss="modal">
                    </button>

                </div>


                <div class="modal-body">

                    <input
                        type="hidden"
                        id="editAddressId">


                    <div class="mb-3">

                        <label class="form-label">
                            Full Address
                        </label>

                        <textarea
                            id="editFullAddress"
                            class="form-control"
                            rows="2"></textarea>

                    </div>


                    <div class="row">

                        <div class="col-md-6 mb-3">

                            <label class="form-label">
                                House / Building
                            </label>

                            <input
                                type="text"
                                id="editHouseNumber"
                                class="form-control">

                        </div>


                        <div class="col-md-6 mb-3">

                            <label class="form-label">
                                Road / Street
                            </label>

                            <input
                                type="text"
                                id="editRoad"
                                class="form-control">

                        </div>


                        <div class="col-md-6 mb-3">

                            <label class="form-label">
                                Locality
                            </label>

                            <input
                                type="text"
                                id="editLocality"
                                class="form-control">

                        </div>


                        <div class="col-md-6 mb-3">

                            <label class="form-label">
                                City
                            </label>

                            <input
                                type="text"
                                id="editCity"
                                class="form-control">

                        </div>


                        <div class="col-md-6 mb-3">

                            <label class="form-label">
                                District
                            </label>

                            <input
                                type="text"
                                id="editDistrict"
                                class="form-control">

                        </div>


                        <div class="col-md-6 mb-3">

                            <label class="form-label">
                                State
                            </label>

                            <input
                                type="text"
                                id="editState"
                                class="form-control">

                        </div>


                        <div class="col-md-6 mb-3">

                            <label class="form-label">
                                Postal Code
                            </label>

                            <input
                                type="text"
                                id="editPostalCode"
                                class="form-control">

                        </div>


                        <div class="col-md-6 mb-3">

                            <label class="form-label">
                                Country
                            </label>

                            <input
                                type="text"
                                id="editCountry"
                                class="form-control">

                        </div>

                    </div>

                </div>


                <div class="modal-footer">

                    <button
                        type="button"
                        class="btn btn-secondary"
                        data-bs-dismiss="modal">

                        Cancel

                    </button>

                    <button
                        type="button"
                        id="updateAddressBtn"
                        class="btn btn-success">

                        💾 Update Address

                    </button>

                </div>

            </div>

        </div>

    </div>


    <!-- ========================================================= -->
    <!-- LEAFLET JS -->
    <!-- ========================================================= -->

    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>


    <!-- ========================================================= -->
    <!-- BOOTSTRAP JS -->
    <!-- ========================================================= -->

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js"></script>


    <script>
        /*
        |--------------------------------------------------------------------------
        | CSRF
        |--------------------------------------------------------------------------
        */

        $.ajaxSetup({

            headers: {

                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')

            }

        });


        $(document).ready(function() {

            let xhr = null;

            let map = null;

            let marker = null;

            let selectedAddressDetails = {};

            let selectedLatitude = null;

            let selectedLongitude = null;


            /*
            |--------------------------------------------------------------------------
            | SUCCESS MESSAGE
            |--------------------------------------------------------------------------
            */

            window.showSuccessMessage = function(message) {

                $('#successMessageText').text(message);

                $('#errorMessage').hide();

                $('#successMessage')
                    .stop(true, true)
                    .fadeIn(200);

                setTimeout(function() {

                    hideSuccessMessage();

                }, 3000);

            };


            window.hideSuccessMessage = function() {

                $('#successMessage')
                    .stop(true, true)
                    .fadeOut(300);

            };


            /*
            |--------------------------------------------------------------------------
            | ERROR MESSAGE
            |--------------------------------------------------------------------------
            */

            window.showErrorMessage = function(message) {

                $('#errorMessageText').text(message);

                $('#successMessage').hide();

                $('#errorMessage')
                    .stop(true, true)
                    .fadeIn(200);

                setTimeout(function() {

                    hideErrorMessage();

                }, 4000);

            };


            window.hideErrorMessage = function() {

                $('#errorMessage')
                    .stop(true, true)
                    .fadeOut(300);

            };


            /*
            |--------------------------------------------------------------------------
            | GET ERROR MESSAGE
            |--------------------------------------------------------------------------
            */

            function getErrorMessage(request, defaultMessage) {

                if (
                    request.responseJSON &&
                    request.responseJSON.message
                ) {

                    return request.responseJSON.message;

                }

                if (
                    request.responseJSON &&
                    request.responseJSON.errors
                ) {

                    const errors =
                        request.responseJSON.errors;

                    const firstKey =
                        Object.keys(errors)[0];

                    if (
                        firstKey &&
                        errors[firstKey] &&
                        errors[firstKey][0]
                    ) {

                        return errors[firstKey][0];

                    }

                }

                return defaultMessage;

            }


            /*
            |--------------------------------------------------------------------------
            | INITIALIZE MAP
            |--------------------------------------------------------------------------
            */

            function initMap() {

                if (map) {

                    return;

                }

                map = L.map('map').setView(
                    [20.5937, 78.9629],
                    6
                );

                L.tileLayer(
                    'https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                        attribution: '&copy; OpenStreetMap contributors'
                    }
                ).addTo(map);

            }


            /*
            |--------------------------------------------------------------------------
            | UPDATE MAP MARKER
            |--------------------------------------------------------------------------
            */

            function updateMapMarker(lat, lon) {

                initMap();

                const latNum =
                    parseFloat(lat);

                const lonNum =
                    parseFloat(lon);

                if (
                    Number.isNaN(latNum) ||
                    Number.isNaN(lonNum)
                ) {

                    return;

                }

                selectedLatitude =
                    latNum;

                selectedLongitude =
                    lonNum;


                if (marker) {

                    marker.setLatLng([
                        latNum,
                        lonNum
                    ]);

                } else {

                    marker =
                        L.marker([
                            latNum,
                            lonNum
                        ]).addTo(map);

                }


                map.setView(
                    [
                        latNum,
                        lonNum
                    ],
                    16
                );


                $('#saveAddressBtn')
                    .prop('disabled', false);

                $('#getDirectionsBtn')
                    .prop('disabled', false);

            }


            /*
            |--------------------------------------------------------------------------
            | DISPLAY ADDRESS DETAILS
            |--------------------------------------------------------------------------
            */

            function displayAddressDetails(address) {

                address = address || {};

                selectedAddressDetails =
                    address;


                const details = {

                    'House / Building': address.house_number ||
                        'Not available',

                    'Road / Street': address.road ||
                        'Not available',

                    'Locality / Area': address.suburb ||
                        address.neighbourhood ||
                        address.locality ||
                        'Not available',

                    'City': address.city ||
                        address.town ||
                        address.village ||
                        'Not available',

                    'District': address.county ||
                        'Not available',

                    'State': address.state ||
                        'Not available',

                    'Postal Code': address.postcode ||
                        'Not available',

                    'Country': address.country ||
                        'Not available'

                };


                let html = '';


                Object.keys(details).forEach(function(label) {

                    html += `

                        <div class="col-md-6 mb-3">

                            <div class="detail-label">
                                ${escapeHtml(details[label] ? label : '')}
                            </div>

                            <div class="detail-value">
                                ${escapeHtml(details[label])}
                            </div>

                        </div>

                    `;

                });


                $('#addressDetails').html(html);

            }


            /*
            |--------------------------------------------------------------------------
            | ESCAPE HTML
            |--------------------------------------------------------------------------
            */

            function escapeHtml(value) {

                return $('<div>')
                    .text(value ?? '')
                    .html();

            }


            /*
            |--------------------------------------------------------------------------
            | SET SELECTED ADDRESS
            |--------------------------------------------------------------------------
            */

            function setSelectedAddress(data) {

                if (!data) {

                    return;

                }


                $('#address')
                    .val(data.display_name || '');


                $('#lat')
                    .val(data.lat || '');


                $('#lon')
                    .val(data.lon || '');


                displayAddressDetails(
                    data.address || {}
                );


                updateMapMarker(
                    data.lat,
                    data.lon
                );


                $('#suggestions')
                    .addClass('d-none')
                    .html('');

            }


            /*
            |--------------------------------------------------------------------------
            | ADDRESS AUTOCOMPLETE
            |--------------------------------------------------------------------------
            */

            $('#address').on(
                'input',
                function() {

                    const query =
                        $(this)
                        .val()
                        .trim();


                    $('#lat').val('');

                    $('#lon').val('');

                    selectedLatitude = null;

                    selectedLongitude = null;


                    $('#saveAddressBtn')
                        .prop('disabled', true);

                    $('#getDirectionsBtn')
                        .prop('disabled', true);


                    if (query.length < 1) {

                        $('#suggestions')
                            .addClass('d-none')
                            .html('');

                        return;

                    }


                    if (xhr !== null) {

                        xhr.abort();

                    }


                    $('#suggestions')
                        .removeClass('d-none')
                        .html(
                            '<div class="suggestion-item">Searching...</div>'
                        );


                    xhr = $.ajax({

                        url: '{{ route("address.search") }}',

                        method: 'GET',

                        data: {
                            q: query
                        },


                        success: function(data) {

                            if (
                                !Array.isArray(data) ||
                                data.length === 0
                            ) {

                                $('#suggestions')
                                    .html(
                                        '<div class="suggestion-item">No result found</div>'
                                    );

                                return;

                            }


                            let html = '';


                            data.forEach(function(item, index) {

                                html += `

                                    <div
                                        class="suggestion-item"
                                        data-index="${index}">

                                        ${escapeHtml(
                                            item.display_name
                                        )}

                                    </div>

                                `;

                            });


                            $('#suggestions')
                                .html(html)
                                .data('results', data);

                        },


                        error: function(request) {

                            if (
                                request.statusText === 'abort'
                            ) {

                                return;

                            }


                            showErrorMessage(
                                getErrorMessage(
                                    request,
                                    'Address search failed. Please try again.'
                                )
                            );

                        }

                    });

                }
            );


            /*
            |--------------------------------------------------------------------------
            | SUGGESTION CLICK
            |--------------------------------------------------------------------------
            */

            $(document).on(
                'click',
                '.suggestion-item',
                function() {

                    const index =
                        $(this).data('index');


                    if (
                        typeof index === 'undefined'
                    ) {

                        return;

                    }


                    const results =
                        $('#suggestions')
                        .data('results');


                    if (
                        !results ||
                        !results[index]
                    ) {

                        return;

                    }


                    setSelectedAddress(
                        results[index]
                    );

                }
            );


            /*
            |--------------------------------------------------------------------------
            | CURRENT LOCATION
            |--------------------------------------------------------------------------
            */

            $('#currentLocationBtn').on(
                'click',
                function() {

                    if (!navigator.geolocation) {

                        showErrorMessage(
                            'Geolocation is not supported by your browser.'
                        );

                        return;

                    }


                    const button =
                        $(this);


                    button
                        .prop('disabled', true)
                        .html(
                            '⏳ Detecting Location...'
                        );


                    showLocationStatus(
                        'Requesting your current location...',
                        'info'
                    );


                    navigator.geolocation.getCurrentPosition(

                        function(position) {

                            const latitude =
                                position.coords.latitude;

                            const longitude =
                                position.coords.longitude;


                            $('#lat')
                                .val(latitude);

                            $('#lon')
                                .val(longitude);


                            updateMapMarker(
                                latitude,
                                longitude
                            );


                            showLocationStatus(
                                'Location detected. Finding your address...',
                                'info'
                            );


                            $.ajax({

                                url: '{{ route("address.reverse") }}',

                                method: 'GET',

                                data: {

                                    latitude: latitude,

                                    longitude: longitude

                                },


                                success: function(response) {

                                    if (
                                        !response.success ||
                                        !response.data
                                    ) {

                                        showLocationStatus(
                                            'Location detected, but address details could not be found.',
                                            'warning'
                                        );

                                        return;

                                    }


                                    setSelectedAddress(
                                        response.data
                                    );


                                    showLocationStatus(
                                        'Current location address detected successfully.',
                                        'success'
                                    );


                                    showSuccessMessage(
                                        'Current location detected successfully.'
                                    );

                                },


                                error: function(request) {

                                    showLocationStatus(
                                        getErrorMessage(
                                            request,
                                            'Unable to find the address for your location.'
                                        ),
                                        'danger'
                                    );

                                    showErrorMessage(
                                        getErrorMessage(
                                            request,
                                            'Unable to find the address for your location.'
                                        )
                                    );

                                },


                                complete: function() {

                                    button
                                        .prop(
                                            'disabled',
                                            false
                                        )
                                        .html(
                                            '📍 Use My Current Location'
                                        );

                                }

                            });

                        },


                        function(error) {

                            let message =
                                'Unable to access your location.';


                            switch (error.code) {

                                case error.PERMISSION_DENIED:

                                    message =
                                        'Location permission was denied.';

                                    break;

                                case error.POSITION_UNAVAILABLE:

                                    message =
                                        'Your current location is unavailable.';

                                    break;

                                case error.TIMEOUT:

                                    message =
                                        'Location request timed out.';

                                    break;

                            }


                            showLocationStatus(
                                message,
                                'danger'
                            );


                            showErrorMessage(
                                message
                            );


                            button
                                .prop(
                                    'disabled',
                                    false
                                )
                                .html(
                                    '📍 Use My Current Location'
                                );

                        },


                        {

                            enableHighAccuracy: true,

                            timeout: 15000,

                            maximumAge: 0

                        }

                    );

                }
            );


            /*
            |--------------------------------------------------------------------------
            | LOCATION STATUS
            |--------------------------------------------------------------------------
            */

            function showLocationStatus(
                message,
                type
            ) {

                $('#locationStatus')
                    .removeClass(
                        'alert-info alert-success alert-danger alert-warning'
                    )
                    .addClass(
                        'alert-' + type
                    )
                    .text(message)
                    .stop(true, true)
                    .fadeIn();

            }


            /*
            |--------------------------------------------------------------------------
            | GET DIRECTIONS
            |--------------------------------------------------------------------------
            */

            $('#getDirectionsBtn').on(
                'click',
                function() {

                    if (
                        selectedLatitude === null ||
                        selectedLongitude === null
                    ) {

                        showErrorMessage(
                            'Please select an address first.'
                        );

                        return;

                    }


                    if (!navigator.geolocation) {

                        showErrorMessage(
                            'Geolocation is not supported by your browser.'
                        );

                        return;

                    }


                    const button =
                        $(this);


                    button
                        .prop('disabled', true)
                        .html(
                            '⏳ Finding your location...'
                        );


                    navigator.geolocation.getCurrentPosition(

                        function(position) {

                            const currentLatitude =
                                position.coords.latitude;

                            const currentLongitude =
                                position.coords.longitude;


                            const directionsUrl =
                                'https://www.openstreetmap.org/directions' +
                                '?engine=fossgis_osrm_car' +
                                '&route=' +
                                encodeURIComponent(
                                    currentLatitude +
                                    ',' +
                                    currentLongitude
                                ) +
                                ';' +
                                encodeURIComponent(
                                    selectedLatitude +
                                    ',' +
                                    selectedLongitude
                                );


                            window.open(
                                directionsUrl,
                                '_blank'
                            );


                            showSuccessMessage(
                                'Directions opened successfully.'
                            );


                            button
                                .prop(
                                    'disabled',
                                    false
                                )
                                .html(
                                    '🧭 Get Directions'
                                );

                        },


                        function() {

                            showErrorMessage(
                                'Unable to get your current location.'
                            );


                            button
                                .prop(
                                    'disabled',
                                    false
                                )
                                .html(
                                    '🧭 Get Directions'
                                );

                        },


                        {

                            enableHighAccuracy: true,

                            timeout: 15000,

                            maximumAge: 0

                        }

                    );

                }
            );


            /*
            |--------------------------------------------------------------------------
            | SAVE ADDRESS
            |--------------------------------------------------------------------------
            */

            $('#saveAddressBtn').on(
                'click',
                function() {

                    const button =
                        $(this);


                    const fullAddress =
                        $('#address')
                        .val()
                        .trim();


                    const lat =
                        $('#lat')
                        .val()
                        .trim();


                    const lon =
                        $('#lon')
                        .val()
                        .trim();


                    if (
                        !fullAddress ||
                        !lat ||
                        !lon
                    ) {

                        showErrorMessage(
                            'Please select an address first.'
                        );

                        return;

                    }


                    button
                        .prop(
                            'disabled',
                            true
                        )
                        .text(
                            'Saving...'
                        );


                    $.ajax({

                        url: '{{ route("addresses.store") }}',

                        method: 'POST',

                        data: {

                            full_address: fullAddress,

                            house_number: selectedAddressDetails.house_number || '',

                            road: selectedAddressDetails.road || '',

                            locality: selectedAddressDetails.suburb ||
                                selectedAddressDetails.neighbourhood ||
                                selectedAddressDetails.locality ||
                                '',

                            city: selectedAddressDetails.city ||
                                selectedAddressDetails.town ||
                                selectedAddressDetails.village ||
                                '',

                            district: selectedAddressDetails.county || '',

                            state: selectedAddressDetails.state || '',

                            postal_code: selectedAddressDetails.postcode || '',

                            country: selectedAddressDetails.country || '',

                            latitude: lat,

                            longitude: lon

                        },


                        success: function(response) {

                            if (response.success) {

                                showSuccessMessage(
                                    response.message ||
                                    'Address saved successfully.'
                                );


                                setTimeout(function() {

                                    location.reload();

                                }, 1000);

                            }

                        },


                        error: function(request) {

                            showErrorMessage(
                                getErrorMessage(
                                    request,
                                    'Failed to save address.'
                                )
                            );


                            button
                                .prop(
                                    'disabled',
                                    false
                                )
                                .text(
                                    '💾 Save Address'
                                );

                        }

                    });

                }
            );


            /*
            |--------------------------------------------------------------------------
            | DELETE ADDRESS
            |--------------------------------------------------------------------------
            */

            $(document).on(
                'click',
                '.delete-address',
                function() {

                    const button =
                        $(this);

                    const id =
                        button.data('id');


                    if (
                        !confirm(
                            'Are you sure you want to delete this address?'
                        )
                    ) {

                        return;

                    }


                    const item =
                        $(
                            '.saved-address-item[data-id="' +
                            id +
                            '"]'
                        );


                    button
                        .prop(
                            'disabled',
                            true
                        )
                        .text(
                            '...'
                        );


                    $.ajax({

                        url: '{{ url("/addresses") }}/' +
                            id,

                        method: 'DELETE',


                        success: function(response) {

                            if (response.success) {

                                item.fadeOut(
                                    300,
                                    function() {

                                        $(this).remove();


                                        showSuccessMessage(
                                            response.message ||
                                            'Address deleted successfully.'
                                        );


                                        if (
                                            $('.saved-address-item').length === 0
                                        ) {

                                            $('#savedAddressesList')
                                                .html(
                                                    '<div class="list-group-item text-muted">No saved addresses yet.</div>'
                                                );

                                            $('#clearAllBtn')
                                                .remove();

                                            $('#savedAddressSearch')
                                                .remove();

                                        }

                                    }
                                );

                            }

                        },


                        error: function(request) {

                            showErrorMessage(
                                getErrorMessage(
                                    request,
                                    'Failed to delete address.'
                                )
                            );


                            button
                                .prop(
                                    'disabled',
                                    false
                                )
                                .text(
                                    '🗑️'
                                );

                        }

                    });

                }
            );


            /*
            |--------------------------------------------------------------------------
            | FAVORITE / UNFAVORITE
            |--------------------------------------------------------------------------
            */

            $(document).on(
                'click',
                '.toggle-favorite',
                function() {

                    const button =
                        $(this);

                    const id =
                        button.data('id');


                    button
                        .prop(
                            'disabled',
                            true
                        );


                    $.ajax({

                        url: '{{ url("/addresses") }}/' +
                            id +
                            '/favorite',

                        method: 'PATCH',


                        success: function(response) {

                            if (response.success) {

                                button.text(
                                    response.is_favorite ?
                                    '⭐' :
                                    '☆'
                                );


                                button.attr(
                                    'title',
                                    response.is_favorite ?
                                    'Remove from favorites' :
                                    'Add to favorites'
                                );


                                showSuccessMessage(
                                    response.message ||
                                    'Favorite updated successfully.'
                                );

                            } else {

                                showErrorMessage(
                                    response.message ||
                                    'Failed to update favorite.'
                                );

                            }

                        },


                        error: function(request) {

                            console.error(
                                'Favorite Error:',
                                request.responseText
                            );


                            showErrorMessage(
                                getErrorMessage(
                                    request,
                                    'Failed to update favorite.'
                                )
                            );

                        },


                        complete: function() {

                            button
                                .prop(
                                    'disabled',
                                    false
                                );

                        }

                    });

                }
            );


            /*
            |--------------------------------------------------------------------------
            | EDIT ADDRESS
            |--------------------------------------------------------------------------
            */

            $(document).on(
                'click',
                '.edit-address',
                function() {

                    const button =
                        $(this);


                    $('#editAddressId')
                        .val(
                            button.data('id')
                        );


                    $('#editFullAddress')
                        .val(
                            button.data('full-address')
                        );


                    $('#editHouseNumber')
                        .val(
                            button.data('house-number')
                        );


                    $('#editRoad')
                        .val(
                            button.data('road')
                        );


                    $('#editLocality')
                        .val(
                            button.data('locality')
                        );


                    $('#editCity')
                        .val(
                            button.data('city')
                        );


                    $('#editDistrict')
                        .val(
                            button.data('district')
                        );


                    $('#editState')
                        .val(
                            button.data('state')
                        );


                    $('#editPostalCode')
                        .val(
                            button.data('postal-code')
                        );


                    $('#editCountry')
                        .val(
                            button.data('country')
                        );


                    const modal =
                        new bootstrap.Modal(
                            document.getElementById(
                                'editAddressModal'
                            )
                        );


                    modal.show();

                }
            );


            /*
            |--------------------------------------------------------------------------
            | UPDATE ADDRESS
            |--------------------------------------------------------------------------
            */

            $('#updateAddressBtn').on(
                'click',
                function() {

                    const button =
                        $(this);


                    const id =
                        $('#editAddressId')
                        .val();


                    const fullAddress =
                        $('#editFullAddress')
                        .val()
                        .trim();


                    if (!fullAddress) {

                        showErrorMessage(
                            'Full address is required.'
                        );

                        return;

                    }


                    button
                        .prop(
                            'disabled',
                            true
                        )
                        .text(
                            'Updating...'
                        );


                    $.ajax({

                        url: '{{ url("/addresses") }}/' +
                            id,

                        method: 'PUT',

                        data: {

                            full_address: fullAddress,

                            house_number: $('#editHouseNumber').val(),

                            road: $('#editRoad').val(),

                            locality: $('#editLocality').val(),

                            city: $('#editCity').val(),

                            district: $('#editDistrict').val(),

                            state: $('#editState').val(),

                            postal_code: $('#editPostalCode').val(),

                            country: $('#editCountry').val()

                        },


                        success: function(response) {

                            if (response.success) {

                                showSuccessMessage(
                                    response.message ||
                                    'Address updated successfully.'
                                );


                                setTimeout(function() {

                                    location.reload();

                                }, 1000);

                            }

                        },


                        error: function(request) {

                            showErrorMessage(
                                getErrorMessage(
                                    request,
                                    'Failed to update address.'
                                )
                            );


                            button
                                .prop(
                                    'disabled',
                                    false
                                )
                                .text(
                                    '💾 Update Address'
                                );

                        }

                    });

                }
            );


            /*
            |--------------------------------------------------------------------------
            | SEARCH SAVED ADDRESSES
            |--------------------------------------------------------------------------
            */

            $('#savedAddressSearch').on(
                'input',
                function() {

                    const search =
                        $(this)
                        .val()
                        .toLowerCase()
                        .trim();


                    let visibleCount = 0;


                    $('.saved-address-item').each(
                        function() {

                            const item =
                                $(this);


                            const text =
                                String(
                                    item.data('search') || ''
                                )
                                .toLowerCase();


                            if (
                                text.includes(search)
                            ) {

                                item.show();

                                visibleCount++;

                            } else {

                                item.hide();

                            }

                        }
                    );


                    if (
                        visibleCount === 0 &&
                        search !== ''
                    ) {

                        if (
                            $('#noSearchResult').length === 0
                        ) {

                            $('#savedAddressesList')
                                .append(`

                                    <div
                                        id="noSearchResult"
                                        class="list-group-item text-muted">

                                        No matching saved address found.

                                    </div>

                                `);

                        }

                    } else {

                        $('#noSearchResult')
                            .remove();

                    }

                }
            );


            /*
            |--------------------------------------------------------------------------
            | CLEAR ALL
            |--------------------------------------------------------------------------
            */

            $(document).on(
                'click',
                '#clearAllBtn',
                function() {

                    if (
                        !confirm(
                            'Are you sure you want to delete ALL saved addresses?'
                        )
                    ) {

                        return;

                    }


                    const button =
                        $(this);


                    button
                        .prop(
                            'disabled',
                            true
                        )
                        .text(
                            'Deleting...'
                        );


                    $.ajax({

                        url: '{{ route("addresses.destroyAll") }}',

                        method: 'DELETE',


                        success: function(response) {

                            if (response.success) {

                                showSuccessMessage(
                                    response.message ||
                                    'All saved addresses deleted successfully.'
                                );


                                setTimeout(function() {

                                    location.reload();

                                }, 1000);

                            } else {

                                showErrorMessage(
                                    response.message ||
                                    'Failed to clear addresses.'
                                );

                                button
                                    .prop(
                                        'disabled',
                                        false
                                    )
                                    .text(
                                        '🗑️ Clear All'
                                    );

                            }

                        },


                        error: function(request) {

                            showErrorMessage(
                                getErrorMessage(
                                    request,
                                    'Failed to clear addresses.'
                                )
                            );


                            button
                                .prop(
                                    'disabled',
                                    false
                                )
                                .text(
                                    '🗑️ Clear All'
                                );

                        }

                    });

                }
            );


            /*
            |--------------------------------------------------------------------------
            | SHARE ADDRESS
            |--------------------------------------------------------------------------
            */

            $(document).on(
                'click',
                '.share-address',
                function() {

                    const button =
                        $(this);


                    const address =
                        button.data('address');


                    const lat =
                        button.data('lat');


                    const lon =
                        button.data('lon');


                    const shareText =
                        address +
                        '\n\nLatitude: ' +
                        lat +
                        '\nLongitude: ' +
                        lon;


                    /*
                    |--------------------------------------------------------------------------
                    | Native Share
                    |--------------------------------------------------------------------------
                    */

                    if (
                        navigator.share
                    ) {

                        navigator.share({

                                title: 'Saved Address',

                                text: shareText

                            })

                            .then(function() {

                                showSuccessMessage(
                                    'Address shared successfully.'
                                );

                            })

                            .catch(function(error) {

                                if (
                                    error.name !==
                                    'AbortError'
                                ) {

                                    showErrorMessage(
                                        'Unable to share address.'
                                    );

                                }

                            });


                    } else {

                        /*
                        |--------------------------------------------------------------------------
                        | Clipboard fallback
                        |--------------------------------------------------------------------------
                        */

                        navigator.clipboard
                            .writeText(
                                shareText
                            )

                            .then(function() {

                                showSuccessMessage(
                                    'Address details copied successfully.'
                                );

                            })

                            .catch(function() {

                                showErrorMessage(
                                    'Unable to copy address details.'
                                );

                            });

                    }

                }
            );

        });


        /*
        |--------------------------------------------------------------------------
        | COPY TO CLIPBOARD
        |--------------------------------------------------------------------------
        */

        function copyToClipboard(fieldId) {

            const value =
                $('#' + fieldId)
                .val();


            if (!value) {

                showErrorMessage(
                    'Nothing to copy.'
                );

                return;

            }


            navigator.clipboard
                .writeText(value)

                .then(function() {

                    showSuccessMessage(
                        'Copied successfully.'
                    );

                })

                .catch(function() {

                    showErrorMessage(
                        'Failed to copy.'
                    );

                });

        }
    </script>

</body>

</html>