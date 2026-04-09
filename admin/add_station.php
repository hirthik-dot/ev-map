<?php
$page_title = 'Add Station';
require_once __DIR__ . '/../config/database.php';

if (!isset($_SESSION['admin_id'])) {
    header('Location: login.php');
    exit;
}

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $address = trim($_POST['address'] ?? '');
    $latitude = floatval($_POST['latitude'] ?? 0);
    $longitude = floatval($_POST['longitude'] ?? 0);
    $charger_type = trim($_POST['charger_type'] ?? '');
    $price_per_hour = floatval($_POST['price_per_hour'] ?? 0);

    if (empty($name) || empty($address) || $latitude == 0 || $longitude == 0 || empty($charger_type) || $price_per_hour <= 0) {
        $error = 'All fields are required. Please click on the map to set location.';
    } else {
        $stmt = $conn->prepare("INSERT INTO stations (name, address, latitude, longitude, charger_type, price_per_hour) VALUES (?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("ssddsd", $name, $address, $latitude, $longitude, $charger_type, $price_per_hour);
        
        if ($stmt->execute()) {
            $success = 'Station added successfully! Station ID: ' . $stmt->insert_id;
        } else {
            $error = 'Failed to add station. Please try again.';
        }
        $stmt->close();
    }
}

require_once __DIR__ . '/../includes/admin_header.php';
?>

<div class="container-fluid py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h4><i class="bi bi-plus-circle"></i> Add New Charging Station</h4>
        <a href="dashboard.php" class="btn btn-outline-light btn-sm">
            <i class="bi bi-arrow-left"></i> Back to Dashboard
        </a>
    </div>

    <?php if ($error): ?>
        <div class="alert alert-danger"><i class="bi bi-exclamation-circle"></i> <?php echo $error; ?></div>
    <?php endif; ?>
    <?php if ($success): ?>
        <div class="alert alert-success"><i class="bi bi-check-circle"></i> <?php echo $success; ?></div>
    <?php endif; ?>

    <div class="row">
        <!-- Map -->
        <div class="col-lg-7 mb-4">
            <div class="card shadow-sm">
                <div class="card-header">
                    <h5 class="mb-0"><i class="bi bi-map"></i> Click on Map to Set Station Location</h5>
                </div>
                <div class="card-body p-0">
                    <div id="adminMap" style="height: 500px;"></div>
                </div>
                <div class="card-footer text-muted small">
                    <i class="bi bi-info-circle"></i> Click anywhere on the map to place the station marker. You can click again to change the location.
                </div>
            </div>
        </div>

        <!-- Form -->
        <div class="col-lg-5">
            <div class="card shadow-sm">
                <div class="card-header">
                    <h5 class="mb-0"><i class="bi bi-pencil-square"></i> Station Details</h5>
                </div>
                <div class="card-body">
                    <form method="POST" action="" id="stationForm">
                        <input type="hidden" name="latitude" id="latitude" value="">
                        <input type="hidden" name="longitude" id="longitude" value="">
                        
                        <div class="mb-3">
                            <label class="form-label text-light">Coordinates (auto-filled)</label>
                            <div class="input-group">
                                <input type="text" class="form-control bg-dark text-success border-secondary" id="coordsDisplay" readonly 
                                       placeholder="Click on the map to set location">
                            </div>
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label text-light">Station Name *</label>
                            <input type="text" class="form-control bg-dark text-light border-secondary" name="name" required
                                   placeholder="e.g. GreenCharge Hub - MG Road">
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label text-light">Address *</label>
                            <textarea class="form-control bg-dark text-light border-secondary" name="address" rows="2" required
                                      placeholder="Full address of the station"></textarea>
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label text-light">Charger Type *</label>
                            <select class="form-select bg-dark text-light border-secondary" name="charger_type" required>
                                <option value="">Select charger type</option>
                                <option value="CCS2 Fast Charger">CCS2 Fast Charger</option>
                                <option value="CHAdeMO DC Fast">CHAdeMO DC Fast</option>
                                <option value="Type 2 AC Charger">Type 2 AC Charger</option>
                                <option value="CCS2 + Type 2 Combo">CCS2 + Type 2 Combo</option>
                                <option value="Tesla Supercharger">Tesla Supercharger</option>
                            </select>
                        </div>
                        
                        <div class="mb-4">
                            <label class="form-label text-light">Price Per Hour (₹) *</label>
                            <div class="input-group">
                                <span class="input-group-text bg-dark text-light border-secondary">₹</span>
                                <input type="number" class="form-control bg-dark text-light border-secondary" name="price_per_hour" 
                                       step="0.01" min="1" required placeholder="e.g. 150.00">
                            </div>
                        </div>
                        
                        <button type="submit" class="btn btn-warning w-100 py-2" id="submitBtn">
                            <i class="bi bi-plus-circle"></i> Add Station
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Initialize map centered on India
    var map = L.map('adminMap').setView([20.5937, 78.9629], 5);
    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        attribution: '© OpenStreetMap contributors'
    }).addTo(map);

    var marker = null;

    // Click on map to place marker
    map.on('click', function(e) {
        var lat = e.latlng.lat.toFixed(8);
        var lng = e.latlng.lng.toFixed(8);

        if (marker) {
            marker.setLatLng(e.latlng);
        } else {
            marker = L.marker(e.latlng, {draggable: true}).addTo(map);
            
            // Handle marker drag
            marker.on('dragend', function(event) {
                var pos = event.target.getLatLng();
                document.getElementById('latitude').value = pos.lat.toFixed(8);
                document.getElementById('longitude').value = pos.lng.toFixed(8);
                document.getElementById('coordsDisplay').value = pos.lat.toFixed(6) + ', ' + pos.lng.toFixed(6);
            });
        }

        document.getElementById('latitude').value = lat;
        document.getElementById('longitude').value = lng;
        document.getElementById('coordsDisplay').value = parseFloat(lat).toFixed(6) + ', ' + parseFloat(lng).toFixed(6);
    });

    // Form validation
    document.getElementById('stationForm').addEventListener('submit', function(e) {
        if (!document.getElementById('latitude').value || !document.getElementById('longitude').value) {
            e.preventDefault();
            alert('Please click on the map to set the station location.');
        }
    });
});
</script>

<?php require_once __DIR__ . '/../includes/admin_footer.php'; ?>
