<script>
    "use strict";
    function initMap() {
        var current_address = $('#location').val();

        if (current_address != '') {
            var geocoder = new google.maps.Geocoder();

            geocoder.geocode({
                'address': current_address
            }, function(results, status) {
                if (status == google.maps.GeocoderStatus.OK) {
                    var myOptions = {
                        zoom: 12,
                        center: results[0].geometry.location,
                        mapTypeId: google.maps.MapTypeId.ROADMAP
                    }
                    map = new google.maps.Map(document.getElementById('map'), myOptions);

                    new google.maps.Marker({
                        map: map,
                        position: results[0].geometry.location
                    });
                }
            });
        }

        var map = new google.maps.Map(document.getElementById('map'), {
            center: {lat: 10.762622, lng: 106.660172},
            zoom: 8,
            mapTypeId: 'roadmap'
        });

        // Create the search box and link it to the UI element.
        var input = document.getElementById('location');
        var searchBox = new google.maps.places.SearchBox(input);

        // Bias the SearchBox results towards current map's viewport.
        map.addListener('bounds_changed', function() {
            searchBox.setBounds(map.getBounds());
        });

        var markers = [];
        // Listen for the event fired when the user selects a prediction and retrieve
        // more details for that place.
        searchBox.addListener('places_changed', function() {
            var places = searchBox.getPlaces();

            if (places.length == 0) {
                return;
            }

            // Clear out the old markers.
            markers.forEach(function(marker) {
                marker.setMap(null);
            });
            markers = [];

            // For each place, get the icon, name and location.
            var bounds = new google.maps.LatLngBounds();
            places.forEach(function(place) {
                if (!place.geometry) {
                    console.log('Returned place contains no geometry');
                    return;
                }
                var icon = {
                    url: place.icon,
                    size: new google.maps.Size(71, 71),
                    origin: new google.maps.Point(0, 0),
                    anchor: new google.maps.Point(17, 34),
                    scaledSize: new google.maps.Size(25, 25)
                };

                // Create a marker for each place.
                markers.push(new google.maps.Marker({
                    map: map,
                    icon: icon,
                    title: place.name,
                    position: place.geometry.location
                }));

                if (place.geometry.viewport) {
                    // Only geocodes have viewport.
                    bounds.union(place.geometry.viewport);
                } else {
                    bounds.extend(place.geometry.location);
                }
                // 👉 Update hidden lat/long inputs
                document.getElementById('project-lat').value = place.geometry.location.lat();
                document.getElementById('project-long').value = place.geometry.location.lng();

                // Optional: log for debugging
                console.log("Location updated:", {
                    lat: place.geometry.location.lat(),
                    lng: place.geometry.location.lng(),
                    address: place.formatted_address
                });

            });
            map.fitBounds(bounds);
        });

         // Optional: Pre-fill map if location already exists
        // var currentAddress = document.getElementById('location').value;
        // if (currentAddress && (document.getElementById('project-lat').value || document.getElementById('project-long').value)) {
        //     var lat = parseFloat(document.getElementById('project-lat').value);
        //     var lng = parseFloat(document.getElementById('project-long').value);

        //     if (!isNaN(lat) && !isNaN(lng)) {
        //         var position = new google.maps.LatLng(lat, lng);
        //         map.setCenter(position);
        //         map.setZoom(15);

        //         new google.maps.Marker({
        //             map: map,
        //             position: position
        //         });
        //     }
        // }
    }
</script>
<script src="https://maps.googleapis.com/maps/api/js?key={{ setting('google_map_api_key') }}&libraries=places&callback=initMap"
        async defer></script>
