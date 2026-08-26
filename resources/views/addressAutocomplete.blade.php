<!DOCTYPE html>
<html lang="en">
<head>

    <title>Address Autocomplete & Location Finder</title>

    <meta charset="UTF-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1"
    >

    <!-- Bootstrap -->
    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css"
        rel="stylesheet"
    >

    <!-- Leaflet -->
    <link
        rel="stylesheet"
        href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css"
    >

    <!-- jQuery -->
    <script
        src="https://code.jquery.com/jquery-3.6.0.min.js">
    </script>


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
            background-color: #f0f4ff;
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
            background-color: #f9fafc;
        }


        .copy-btn {
            cursor: pointer;
        }


        .location-btn {
            min-width: 220px;
        }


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


        @media (max-width: 576px) {

            .main-container {
                margin: 20px auto;
            }

            .action-buttons button {
                width: 100%;
            }

        }

    </style>

</head>


<body>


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
        <!-- ADDRESS SEARCH -->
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
                autocomplete="off"
            >


            <div
                id="suggestions"
                class="suggestion-box d-none"
            ></div>

        </div>


        <!-- ========================================================= -->
        <!-- CURRENT LOCATION -->
        <!-- ========================================================= -->

        <div class="mb-4">

            <button
                type="button"
                id="currentLocationBtn"
                class="btn btn-primary location-btn"
            >
                📍 Use My Current Location
            </button>


            <div
                id="locationStatus"
                class="alert status-message"
            ></div>

        </div>


        <!-- ========================================================= -->
        <!-- COORDINATES -->
        <!-- ========================================================= -->

        <div class="row">


            <!-- Latitude -->

            <div class="col-md-6 mb-3">

                <label class="form-label fw-bold">
                    Latitude
                </label>


                <div class="input-group">

                    <input
                        type="text"
                        id="lat"
                        class="form-control"
                        readonly
                    >


                    <button
                        class="btn btn-outline-secondary copy-btn"
                        type="button"
                        onclick="copyToClipboard('lat')"
                    >
                        Copy
                    </button>

                </div>

            </div>


            <!-- Longitude -->

            <div class="col-md-6 mb-3">

                <label class="form-label fw-bold">
                    Longitude
                </label>


                <div class="input-group">

                    <input
                        type="text"
                        id="lon"
                        class="form-control"
                        readonly
                    >


                    <button
                        class="btn btn-outline-secondary copy-btn"
                        type="button"
                        onclick="copyToClipboard('lon')"
                    >
                        Copy
                    </button>

                </div>

            </div>

        </div>


        <!-- ========================================================= -->
        <!-- STRUCTURED ADDRESS DETAILS -->
        <!-- ========================================================= -->

        <div class="address-details-card">


            <h5 class="mb-3">
                🏠 Address Details
            </h5>


            <div
                id="addressDetails"
                class="row"
            >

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


            <!-- Save -->

            <button
                id="saveAddressBtn"
                class="btn btn-success"
                disabled
            >
                💾 Save Address
            </button>


            <!-- NEW: GET DIRECTIONS -->

            <button
                id="getDirectionsBtn"
                class="btn btn-warning direction-btn"
                disabled
            >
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


        <h4 class="mb-3">
            📌 Saved Addresses
        </h4>


        <div
            class="list-group"
            id="savedAddressesList"
        >


            @forelse($addresses as $addr)


                <div
                    class="list-group-item saved-address-item"
                    data-id="{{ $addr->id }}"
                >


                    <div
                        class="d-flex justify-content-between align-items-start gap-3"
                    >


                        <div>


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


                        <button
                            class="btn btn-sm btn-danger delete-address"
                            data-id="{{ $addr->id }}"
                        >
                            Delete
                        </button>


                    </div>


                </div>


            @empty


                <div
                    class="list-group-item text-muted"
                    id="noSavedAddresses"
                >
                    No saved addresses yet.
                </div>


            @endforelse


        </div>


    </div>


</div>


<!-- ========================================================= -->
<!-- LEAFLET -->
<!-- ========================================================= -->

<script
    src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js">
</script>


<script>


$(document).ready(function () {


    /*
    |--------------------------------------------------------------------------
    | VARIABLES
    |--------------------------------------------------------------------------
    */

    let xhr = null;

    let map = null;

    let marker = null;

    let selectedAddressDetails = {};

    let selectedLatitude = null;

    let selectedLongitude = null;


    /*
    |--------------------------------------------------------------------------
    | INITIALIZE MAP
    |--------------------------------------------------------------------------
    */

    function initMap()
    {

        if (map) {
            return;
        }


        map = L.map('map')
            .setView(
                [20.5937, 78.9629],
                6
            );


        L.tileLayer(
            'https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png',
            {

                attribution:
                    '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> contributors'

            }
        ).addTo(map);

    }


    /*
    |--------------------------------------------------------------------------
    | UPDATE MAP MARKER
    |--------------------------------------------------------------------------
    */

    function updateMapMarker(lat, lon)
    {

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


        selectedLatitude = latNum;

        selectedLongitude = lonNum;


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

    function displayAddressDetails(address)
    {

        selectedAddressDetails =
            address || {};


        const details = {

            'House / Building':
                address.house_number ||
                'Not available',

            'Road / Street':
                address.road ||
                'Not available',

            'Locality / Area':
                address.suburb ||
                address.neighbourhood ||
                address.locality ||
                'Not available',

            'City':
                address.city ||
                address.town ||
                address.village ||
                'Not available',

            'District':
                address.county ||
                'Not available',

            'State':
                address.state ||
                'Not available',

            'Postal Code':
                address.postcode ||
                'Not available',

            'Country':
                address.country ||
                'Not available'

        };


        let html = '';


        Object.keys(details)
            .forEach(function (label) {


                html += `

                    <div class="col-md-6 mb-3">

                        <div class="detail-label">
                            ${label}
                        </div>

                        <div class="detail-value">
                            ${escapeHtml(details[label])}
                        </div>

                    </div>

                `;

            });


        $('#addressDetails')
            .html(html);

    }


    /*
    |--------------------------------------------------------------------------
    | HTML ESCAPE
    |--------------------------------------------------------------------------
    */

    function escapeHtml(value)
    {

        return $('<div>')
            .text(value ?? '')
            .html();

    }


    /*
    |--------------------------------------------------------------------------
    | SET SELECTED ADDRESS
    |--------------------------------------------------------------------------
    */

    function setSelectedAddress(data)
    {

        if (!data) {
            return;
        }


        $('#address')
            .val(
                data.display_name || ''
            );


        $('#lat')
            .val(
                data.lat || ''
            );


        $('#lon')
            .val(
                data.lon || ''
            );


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
    | AUTOCOMPLETE SEARCH
    |--------------------------------------------------------------------------
    */

    $('#address').on(
        'input',
        function ()
        {

            let query =
                $(this)
                    .val()
                    .trim();


            /*
            | When user starts typing again,
            | old coordinates are no longer considered selected.
            */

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


            /*
            | Cancel previous AJAX request
            */

            if (xhr !== null) {

                xhr.abort();

            }


            $('#suggestions')
                .removeClass('d-none')
                .html(
                    '<div class="suggestion-item">Searching...</div>'
                );


            xhr = $.ajax({

                url:
                    '{{ route("address.search") }}',

                method:
                    'GET',

                data: {
                    q: query
                },


                success:
                    function (data)
                    {


                        if (!data.length) {


                            $('#suggestions')
                                .html(
                                    '<div class="suggestion-item">No result found</div>'
                                );


                            return;

                        }


                        let html = '';


                        data.forEach(
                            function (item, index)
                            {


                                html += `

                                    <div
                                        class="suggestion-item"
                                        data-index="${index}"
                                    >

                                        ${escapeHtml(
                                            item.display_name
                                        )}

                                    </div>

                                `;

                            }
                        );


                        $('#suggestions')
                            .html(html);


                        /*
                        | Store results safely
                        */

                        $('#suggestions')
                            .data(
                                'results',
                                data
                            );

                    },


                error:
                    function (xhr)
                    {


                        if (
                            xhr.statusText ===
                            'abort'
                        ) {

                            return;

                        }


                        $('#suggestions')
                            .html(
                                '<div class="suggestion-item text-danger">Search failed. Please try again.</div>'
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
        function ()
        {


            const index =
                $(this).data('index');


            /*
            | Ignore "Searching..." / "No result"
            */

            if (
                typeof index ===
                'undefined'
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
    | USE CURRENT LOCATION
    |--------------------------------------------------------------------------
    */

    $('#currentLocationBtn')
        .on(
            'click',
            function ()
            {


                if (!navigator.geolocation) {


                    showLocationStatus(
                        'Geolocation is not supported by your browser.',
                        'danger'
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


                navigator.geolocation
                    .getCurrentPosition(


                        function (position)
                        {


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


                            /*
                            | Reverse geocoding
                            */

                            $.ajax({

                                url:
                                    '{{ route("address.reverse") }}',

                                method:
                                    'GET',

                                data: {

                                    latitude:
                                        latitude,

                                    longitude:
                                        longitude

                                },


                                success:
                                    function (response)
                                    {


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


                                        const data =
                                            response.data;


                                        setSelectedAddress(
                                            data
                                        );


                                        showLocationStatus(
                                            'Current location address detected successfully.',
                                            'success'
                                        );

                                    },


                                error:
                                    function (xhr)
                                    {


                                        let message =
                                            'Unable to find the address for your location.';


                                        if (
                                            xhr.responseJSON &&
                                            xhr.responseJSON.message
                                        ) {

                                            message =
                                                xhr.responseJSON.message;

                                        }


                                        showLocationStatus(
                                            message,
                                            'danger'
                                        );

                                    },


                                complete:
                                    function ()
                                    {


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


                        function (error)
                        {


                            let message =
                                'Unable to access your location.';


                            switch (error.code) {


                                case error.PERMISSION_DENIED:

                                    message =
                                        'Location permission was denied. Please allow location access in your browser.';

                                    break;


                                case error.POSITION_UNAVAILABLE:

                                    message =
                                        'Your current location is unavailable.';

                                    break;


                                case error.TIMEOUT:

                                    message =
                                        'Location request timed out. Please try again.';

                                    break;

                            }


                            showLocationStatus(
                                message,
                                'danger'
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
    )
    {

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
    | NEW FEATURE:
    | GET DIRECTIONS
    |--------------------------------------------------------------------------
    */

    $('#getDirectionsBtn')
        .on(
            'click',
            function ()
            {


                /*
                | Make sure destination exists
                */

                if (
                    selectedLatitude === null ||
                    selectedLongitude === null
                ) {


                    alert(
                        'Please select an address first.'
                    );


                    return;

                }


                if (!navigator.geolocation) {


                    alert(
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


                /*
                | Get user's current position
                */

                navigator.geolocation
                    .getCurrentPosition(


                        function (position)
                        {


                            const currentLatitude =
                                position.coords.latitude;


                            const currentLongitude =
                                position.coords.longitude;


                            /*
                            | Destination
                            */

                            const destinationLatitude =
                                selectedLatitude;


                            const destinationLongitude =
                                selectedLongitude;


                            /*
                            | OpenStreetMap directions URL
                            |
                            | Format:
                            | /directions?engine=fossgis_osrm_car
                            | &route=FROM;TO
                            */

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
                                    destinationLatitude +
                                    ',' +
                                    destinationLongitude
                                );


                            /*
                            | Open directions in new tab
                            */

                            window.open(
                                directionsUrl,
                                '_blank',
                                'noopener,noreferrer'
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


                        function (error)
                        {


                            let message =
                                'Unable to get your current location.';


                            switch (error.code) {


                                case error.PERMISSION_DENIED:

                                    message =
                                        'Location permission was denied. Please allow location access to get directions.';

                                    break;


                                case error.POSITION_UNAVAILABLE:

                                    message =
                                        'Your current location is unavailable.';

                                    break;


                                case error.TIMEOUT:

                                    message =
                                        'Location request timed out. Please try again.';

                                    break;

                            }


                            alert(message);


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

    $('#saveAddressBtn')
        .on(
            'click',
            function ()
            {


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


                    alert(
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

                    url:
                        '{{ route("addresses.store") }}',

                    method:
                        'POST',

                    data: {

                        full_address:
                            fullAddress,

                        house_number:
                            selectedAddressDetails.house_number ||
                            '',

                        road:
                            selectedAddressDetails.road ||
                            '',

                        locality:
                            selectedAddressDetails.suburb ||
                            selectedAddressDetails.neighbourhood ||
                            selectedAddressDetails.locality ||
                            '',

                        city:
                            selectedAddressDetails.city ||
                            selectedAddressDetails.town ||
                            selectedAddressDetails.village ||
                            '',

                        district:
                            selectedAddressDetails.county ||
                            '',

                        state:
                            selectedAddressDetails.state ||
                            '',

                        postal_code:
                            selectedAddressDetails.postcode ||
                            '',

                        country:
                            selectedAddressDetails.country ||
                            '',

                        latitude:
                            lat,

                        longitude:
                            lon,

                        _token:
                            '{{ csrf_token() }}'

                    },


                    success:
                        function (response)
                        {


                            if (
                                response.success
                            ) {


                                alert(
                                    response.message
                                );


                                location.reload();

                            }

                        },


                    error:
                        function (xhr)
                        {


                            let message =
                                'Unknown error';


                            if (
                                xhr.responseJSON &&
                                xhr.responseJSON.message
                            ) {


                                message =
                                    xhr.responseJSON.message;

                            }


                            alert(
                                'Failed to save address: ' +
                                message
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
    | DELETE SAVED ADDRESS
    |--------------------------------------------------------------------------
    */

    $(document).on(
        'click',
        '.delete-address',
        function ()
        {


            const id =
                $(this).data('id');


            if (
                !confirm(
                    'Are you sure you want to delete this address?'
                )
            ) {

                return;

            }


            const item =
                $(
                    `.saved-address-item[data-id="${id}"]`
                );


            $.ajax({

                url:
                    '{{ url("/addresses") }}/' +
                    id,

                method:
                    'DELETE',

                data: {

                    _token:
                        '{{ csrf_token() }}'

                },


                success:
                    function (response)
                    {


                        if (
                            response.success
                        ) {


                            item.fadeOut(
                                300,
                                function ()
                                {

                                    $(this)
                                        .remove();

                                }
                            );

                        }

                    },


                error:
                    function ()
                    {


                        alert(
                            'Failed to delete address.'
                        );

                    }

            });

        }
    );

});


/*
|--------------------------------------------------------------------------
| COPY TO CLIPBOARD
|--------------------------------------------------------------------------
*/

function copyToClipboard(fieldId)
{

    const value =
        $('#' + fieldId)
            .val();


    if (!value) {


        alert(
            'Nothing to copy.'
        );


        return;

    }


    navigator.clipboard
        .writeText(value)

        .then(
            function ()
            {

                alert(
                    'Copied: ' + value
                );

            }
        )

        .catch(
            function ()
            {

                alert(
                    'Failed to copy.'
                );

            }
        );

}

</script>


</body>
</html>