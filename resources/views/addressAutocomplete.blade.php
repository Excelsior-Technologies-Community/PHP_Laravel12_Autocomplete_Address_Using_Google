<!DOCTYPE html>
<html lang="en">
<head>
    <title>FREE Address Autocomplete</title>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- Bootstrap CSS for responsive styling and form components -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Leaflet CSS for map -->
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />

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
            z-index: 999;
        }

        .suggestion-item {
            padding: 10px;
            cursor: pointer;
            border-bottom: 1px solid #eee;
        }

        .suggestion-item:hover {
            background-color: #f0f0f0;
        }

        #map {
            height: 300px;
            width: 100%;
            border-radius: 8px;
            border: 1px solid #ccc;
            margin-top: 10px;
        }

        .saved-address-item {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 10px;
            border-bottom: 1px solid #eee;
        }

        .saved-address-item:hover {
            background-color: #f9f9f9;
        }

        .copy-btn {
            cursor: pointer;
            background: none;
            border: none;
            color: #0d6efd;
            font-size: 0.9rem;
        }

        .copy-btn:hover {
            text-decoration: underline;
        }
    </style>
</head>

<body>
    <div class="container mt-5">
        <!-- Page title -->
        <h3 class="mb-3">FREE Address Autocomplete</h3>

        <!-- MAIN SEARCH INPUT WITH DROPDOWN -->
        <div class="mb-3 position-relative">
            <input type="text"
                   id="address"
                   class="form-control"
                   placeholder="Start typing address...">

            <div id="suggestions" class="suggestion-box d-none"></div>
        </div>

        <!-- Coordinates display -->
        <div class="mb-3">
            <label class="form-label">Latitude</label>
            <div class="input-group">
                <input type="text" id="lat" class="form-control" readonly>
                <button class="btn btn-outline-secondary copy-btn" type="button" onclick="copyToClipboard('lat')">Copy</button>
            </div>
        </div>

        <div class="mb-3">
            <label class="form-label">Longitude</label>
            <div class="input-group">
                <input type="text" id="lon" class="form-control" readonly>
                <button class="btn btn-outline-secondary copy-btn" type="button" onclick="copyToClipboard('lon')">Copy</button>
            </div>
        </div>

        <!-- Save Address Button -->
        <div class="mb-3">
            <button id="saveAddressBtn" class="btn btn-success" disabled>Save Address</button>
        </div>

        <!-- Map View -->
        <div class="mb-3">
            <label class="form-label">Selected Location</label>
            <div id="map"></div>
        </div>

        <!-- Saved Addresses List -->
        <div class="mb-3">
            <label class="form-label">Saved Addresses</label>
            <div class="list-group" id="savedAddressesList">
                @forelse($addresses as $addr)
                    <div class="list-group-item saved-address-item" data-id="{{ $addr->id }}">
                        <div>
                            <strong>{{ $addr->full_address }}</strong><br>
                            <small>{{ $addr->latitude }}, {{ $addr->longitude }}</small>
                        </div>
                        <button class="btn btn-sm btn-danger delete-address" data-id="{{ $addr->id }}">Delete</button>
                    </div>
                @empty
                    <div class="list-group-item">No saved addresses yet.</div>
                @endforelse
            </div>
        </div>
    </div>

    <!-- Leaflet JS -->
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>

    <script>
    $(document).ready(function () {
        let xhr = null;
        let map = null;
        let marker = null;

        // Initialize Leaflet map
        function initMap() {
            if (map) return;

            map = L.map('map').setView([20.5937, 78.9629], 6);

            L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> contributors'
            }).addTo(map);
        }

        // Update map marker
        function updateMapMarker(lat, lon) {
            initMap();

            const latNum = parseFloat(lat);
            const lonNum = parseFloat(lon);

            if (marker) {
                marker.setLatLng([latNum, lonNum]);
            } else {
                marker = L.marker([latNum, lonNum]).addTo(map);
            }

            map.setView([latNum, lonNum], 15);

            $('#saveAddressBtn').prop('disabled', false);
        }

        // Autocomplete search
        $('#address').on('input', function () {
            let query = $(this).val().trim();

            if (query.length < 1) {
                $('#suggestions').addClass('d-none').html('');
                return;
            }

            if (xhr !== null) {
                xhr.abort();
            }

            $('#suggestions')
                .removeClass('d-none')
                .html('<div class="suggestion-item">Searching...</div>');

            xhr = $.ajax({
                url: '/address-search',
                method: 'GET',
                data: { q: query },
                success: function (data) {
                    if (!data.length) {
                        $('#suggestions').html('<div class="suggestion-item">No result</div>');
                        return;
                    }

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
                    $('#suggestions').html('').addClass('d-none');
                }
            });
        });

        // Suggestion click
        $(document).on('click', '.suggestion-item', function () {
            if (!$(this).data('name')) return;

            $('#address').val($(this).data('name'));
            $('#lat').val($(this).data('lat'));
            $('#lon').val($(this).data('lon'));

            updateMapMarker($(this).data('lat'), $(this).data('lon'));

            $('#suggestions').addClass('d-none').html('');
        });

        // Save address
        $('#saveAddressBtn').on('click', function () {
            const fullAddress = $('#address').val().trim();
            const lat = $('#lat').val().trim();
            const lon = $('#lon').val().trim();

            if (!fullAddress || !lat || !lon) {
                alert('Please select an address first.');
                return;
            }

            $.ajax({
                url: '/addresses',
                method: 'POST',
                data: {
                    full_address: fullAddress,
                    latitude: lat,
                    longitude: lon,
                    _token: '{{ csrf_token() }}'
                },
                success: function (response) {
                    if (response.success) {
                        alert(response.message);
                        location.reload();
                    }
                },
                error: function (xhr) {
                    alert('Failed to save address: ' + (xhr.responseJSON?.message || 'Unknown error'));
                }
            });
        });

        // Delete saved address
        $(document).on('click', '.delete-address', function () {
            const id = $(this).data('id');

            if (!confirm('Are you sure you want to delete this address?')) {
                return;
            }

            $.ajax({
                url: '/addresses/' + id,
                method: 'DELETE',
                data: {
                    _token: '{{ csrf_token() }}'
                },
                success: function (response) {
                    if (response.success) {
                        $(`.saved-address-item[data-id="${id}"]`).remove();
                    }
                },
                error: function () {
                    alert('Failed to delete address.');
                }
            });
        });
    });

    // Copy to clipboard
    function copyToClipboard(fieldId) {
        const value = $('#' + fieldId).val();
        if (!value) {
            alert('Nothing to copy.');
            return;
        }

        navigator.clipboard.writeText(value).then(function () {
            alert('Copied: ' + value);
        }).catch(function () {
            alert('Failed to copy.');
        });
    }
    </script>
</body>
</html>
