/**
 * EV ChargeFind - Dashboard Map Module
 * Handles: Map init, station markers, user geolocation, routing
 */

document.addEventListener('DOMContentLoaded', function() {
    // =====================================================
    //  MAP INITIALIZATION
    // =====================================================
    var map = L.map('map').setView([20.5937, 78.9629], 5); // Default: center of India

    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> contributors',
        maxZoom: 19
    }).addTo(map);

    // Custom icons
    var greenIcon = L.icon({
        iconUrl: 'https://raw.githubusercontent.com/pointhi/leaflet-color-markers/master/img/marker-icon-2x-green.png',
        shadowUrl: 'https://cdnjs.cloudflare.com/ajax/libs/leaflet/1.9.4/images/marker-shadow.png',
        iconSize: [25, 41],
        iconAnchor: [12, 41],
        popupAnchor: [1, -34],
        shadowSize: [41, 41]
    });

    var blueIcon = L.icon({
        iconUrl: 'https://raw.githubusercontent.com/pointhi/leaflet-color-markers/master/img/marker-icon-2x-blue.png',
        shadowUrl: 'https://cdnjs.cloudflare.com/ajax/libs/leaflet/1.9.4/images/marker-shadow.png',
        iconSize: [25, 41],
        iconAnchor: [12, 41],
        popupAnchor: [1, -34],
        shadowSize: [41, 41]
    });

    var userMarker = null;
    var userLatLng = null;
    var routingControl = null;
    var stationMarkers = [];

    // =====================================================
    //  LOAD STATIONS VIA AJAX
    // =====================================================
    function loadStations() {
        var xhr = new XMLHttpRequest();
        xhr.open('GET', 'api/get_stations.php', true);
        xhr.onreadystatechange = function() {
            if (xhr.readyState === 4 && xhr.status === 200) {
                try {
                    var data = JSON.parse(xhr.responseText);
                    if (data.status === 'success' && data.stations.length > 0) {
                        var bounds = L.latLngBounds();

                        data.stations.forEach(function(station) {
                            var marker = L.marker([station.latitude, station.longitude], {icon: greenIcon}).addTo(map);
                            
                            var popupContent = '<div style="min-width: 200px;">' +
                                '<h6 style="color: #2e7d32; margin-bottom: 5px;"><strong>' + escapeHtml(station.name) + '</strong></h6>' +
                                '<p style="margin-bottom: 4px; font-size: 12px; color: #666;">' +
                                '<i class="bi bi-geo-alt"></i> ' + escapeHtml(station.address) + '</p>' +
                                '<p style="margin-bottom: 4px; font-size: 12px;">' +
                                '<span style="color: #0dcaf0;"><i class="bi bi-plug"></i> ' + escapeHtml(station.charger_type) + '</span></p>' +
                                '<p style="margin-bottom: 4px; font-size: 12px;">' +
                                '<strong>₹' + station.price_per_hour.toFixed(2) + '/hr</strong> &bull; ' +
                                '<span style="color: ' + (station.available_slots > 0 ? '#198754' : '#dc3545') + ';">' +
                                station.available_slots + ' slots available</span></p>' +
                                '<a href="station_details.php?id=' + station.id + '" ' +
                                'class="btn btn-success btn-sm w-100 mt-1" style="font-size: 12px;">' +
                                '<i class="bi bi-info-circle"></i> View Details & Book</a>' +
                                '</div>';

                            marker.bindPopup(popupContent);
                            stationMarkers.push(marker);
                            bounds.extend([station.latitude, station.longitude]);
                        });

                        // Auto-center map to fit all stations
                        if (userLatLng) {
                            bounds.extend(userLatLng);
                        }
                        map.fitBounds(bounds, { padding: [50, 50] });
                    }
                } catch (e) {
                    console.error('Error parsing stations data:', e);
                }
            }
        };
        xhr.send();
    }

    // =====================================================
    //  USER GEOLOCATION
    // =====================================================
    function locateUser() {
        if (navigator.geolocation) {
            navigator.geolocation.getCurrentPosition(
                function(position) {
                    userLatLng = L.latLng(position.coords.latitude, position.coords.longitude);
                    
                    if (userMarker) {
                        userMarker.setLatLng(userLatLng);
                    } else {
                        userMarker = L.marker(userLatLng, {icon: blueIcon}).addTo(map);
                        userMarker.bindPopup('<strong><i class="bi bi-person-fill"></i> Your Location</strong>').openPopup();
                    }
                    
                    map.setView(userLatLng, 12);
                },
                function(error) {
                    console.log('Geolocation error:', error.message);
                    // Still load stations even if geolocation fails
                },
                {
                    enableHighAccuracy: true,
                    timeout: 10000,
                    maximumAge: 300000
                }
            );
        }
    }

    // =====================================================
    //  ROUTING
    // =====================================================
    window.showRoute = function(stationLat, stationLng, stationName) {
        if (!userLatLng) {
            // Try to get location first
            if (navigator.geolocation) {
                navigator.geolocation.getCurrentPosition(
                    function(position) {
                        userLatLng = L.latLng(position.coords.latitude, position.coords.longitude);
                        if (!userMarker) {
                            userMarker = L.marker(userLatLng, {icon: blueIcon}).addTo(map);
                            userMarker.bindPopup('<strong><i class="bi bi-person-fill"></i> Your Location</strong>');
                        }
                        drawRoute(stationLat, stationLng, stationName);
                    },
                    function() {
                        alert('Please allow location access to see the route. You can click "My Location" button on the map.');
                    }
                );
            } else {
                alert('Geolocation is not supported by your browser.');
            }
            return;
        }
        drawRoute(stationLat, stationLng, stationName);
    };

    function drawRoute(stationLat, stationLng, stationName) {
        // Remove existing route
        if (routingControl) {
            map.removeControl(routingControl);
            routingControl = null;
        }

        var stationLatLng = L.latLng(stationLat, stationLng);

        routingControl = L.Routing.control({
            waypoints: [userLatLng, stationLatLng],
            routeWhileDragging: false,
            addWaypoints: false,
            draggableWaypoints: false,
            fitSelectedRoutes: true,
            showAlternatives: false,
            lineOptions: {
                styles: [
                    { color: '#2e7d32', opacity: 0.8, weight: 6 },
                    { color: '#4caf50', opacity: 0.5, weight: 2 }
                ]
            },
            createMarker: function() { return null; }, // Don't create extra markers
            router: L.Routing.osrmv1({
                serviceUrl: 'https://router.project-osrm.org/route/v1'
            })
        }).addTo(map);

        routingControl.on('routesfound', function(e) {
            var route = e.routes[0];
            var distance = route.summary.totalDistance;
            var time = route.summary.totalTime;

            // Format distance
            var distanceStr = distance >= 1000 
                ? (distance / 1000).toFixed(1) + ' km' 
                : Math.round(distance) + ' m';

            // Format time
            var hours = Math.floor(time / 3600);
            var minutes = Math.ceil((time % 3600) / 60);
            var timeStr = '';
            if (hours > 0) timeStr += hours + ' hr ';
            timeStr += minutes + ' min';

            // Show route info panel
            document.getElementById('routeInfoPanel').style.display = 'block';
            document.getElementById('routeStation').textContent = stationName;
            document.getElementById('routeDistance').textContent = distanceStr;
            document.getElementById('routeTime').textContent = timeStr;

            // Scroll to route info
            document.getElementById('routeInfoPanel').scrollIntoView({ behavior: 'smooth', block: 'nearest' });
        });

        routingControl.on('routingerror', function(e) {
            console.error('Routing error:', e);
            alert('Unable to calculate route. The routing service may be temporarily unavailable.');
        });
    }

    // =====================================================
    //  CLEAR ROUTE
    // =====================================================
    document.getElementById('clearRouteBtn').addEventListener('click', function() {
        if (routingControl) {
            map.removeControl(routingControl);
            routingControl = null;
        }
        document.getElementById('routeInfoPanel').style.display = 'none';
    });

    // =====================================================
    //  LOCATE BUTTON
    // =====================================================
    document.getElementById('locateBtn').addEventListener('click', function() {
        locateUser();
    });

    // =====================================================
    //  HELPER FUNCTIONS
    // =====================================================
    function escapeHtml(text) {
        var div = document.createElement('div');
        div.appendChild(document.createTextNode(text));
        return div.innerHTML;
    }

    // =====================================================
    //  INIT
    // =====================================================
    loadStations();
    locateUser();
});
