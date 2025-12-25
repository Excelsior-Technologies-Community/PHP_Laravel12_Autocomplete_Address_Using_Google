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

        <!-- 🔥 MAIN SEARCH INPUT WITH DROPDOWN -->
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
        // 🔥 TRACK PREVIOUS AJAX REQUEST (prevents race conditions)
        let xhr = null;

        // ✅ REAL-TIME AUTOCOMPLETE ON INPUT
        $('#address').on('input', function () {
            let query = $(this).val().trim();

            // Clear suggestions if query is empty
            if (query.length < 1) {
                $('#suggestions').addClass('d-none').html('');
                return;
            }

            // ❌ CANCEL PREVIOUS REQUEST (debouncing technique)
            // Prevents multiple overlapping requests when user types fast
            if (xhr !== null) {
                xhr.abort();
            }

            // ⚡ INSTANT UI FEEDBACK - Show loading state immediately
            $('#suggestions')
                .removeClass('d-none')
                .html('<div class="suggestion-item">Searching...</div>');

            // ✅ NEW AJAX REQUEST TO LARAVEL CONTROLLER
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

                    // ✅ BUILD SUGGESTIONS HTML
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

        // ✅ SUGGESTION CLICK HANDLER (dynamic events)
        $(document).on('click', '.suggestion-item', function () {
            // Safety check
            if (!$(this).data('name')) return;

            // ✅ FILL FORM WITH SELECTED ADDRESS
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
