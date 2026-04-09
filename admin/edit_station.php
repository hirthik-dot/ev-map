<?php
$page_title = 'Edit Station';
require_once __DIR__ . '/../config/database.php';

if (!isset($_SESSION['admin_id'])) {
    header('Location: login.php');
    exit;
}

$station_id = intval($_GET['id'] ?? 0);
if ($station_id <= 0) {
    header('Location: dashboard.php');
    exit;
}

// Get station
$stmt = $conn->prepare("SELECT * FROM stations WHERE id = ?");
$stmt->bind_param("i", $station_id);
$stmt->execute();
$station = $stmt->get_result()->fetch_assoc();
$stmt->close();

if (!$station) {
    header('Location: dashboard.php');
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
    $status = $_POST['status'] ?? 'active';

    if (empty($name) || empty($address) || $latitude == 0 || $longitude == 0 || empty($charger_type) || $price_per_hour <= 0) {
        $error = 'All fields are required.';
    } else {
        $stmt = $conn->prepare("UPDATE stations SET name=?, address=?, latitude=?, longitude=?, charger_type=?, price_per_hour=?, status=? WHERE id=?");
        $stmt->bind_param("ssddsdsi", $name, $address, $latitude, $longitude, $charger_type, $price_per_hour, $status, $station_id);
        
        if ($stmt->execute()) {
            $success = 'Station updated successfully!';
            // Refresh station data
            $stmt2 = $conn->prepare("SELECT * FROM stations WHERE id = ?");
            $stmt2->bind_param("i", $station_id);
            $stmt2->execute();
            $station = $stmt2->get_result()->fetch_assoc();
            $stmt2->close();
        } else {
            $error = 'Failed to update station.';
        }
        $stmt->close();
    }
}

require_once __DIR__ . '/../includes/admin_header.php';
?>

<div class="container-fluid py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h4><i class="bi bi-pencil"></i> Edit Station: <?php echo htmlspecialchars($station['name']); ?></h4>
        <a href="dashboard.php" class="btn btn-outline-light btn-sm">
            <i class="bi bi-arrow-left"></i> Back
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
                    <h5 class="mb-0"><i class="bi bi-map"></i> Drag Marker to Update Location</h5>
                </div>
                <div class="card-body p-0">
                    <div id="editMap" style="height: 500px;"></div>
                </div>
                <div class="card-footer text-muted small">
                    <i class="bi bi-info-circle"></i> Drag the marker to change station location, or click elsewhere to reposition.
                </div>
            </div>
        </div>

        <!-- Form -->
        <div class="col-lg-5">
            <div class="card shadow-sm">
                <div class="card-header">
                    <h5 class="mb-0"><i class="bi bi-pencil-square"></i> Update Details</h5>
                </div>
                <div class="card-body">
                    <form method="POST" action="" id="editForm">
                        <input type="hidden" name="latitude" id="latitude" value="<?php echo $station['latitude']; ?>">
                        <input type="hidden" name="longitude" id="longitude" value="<?php echo $station['longitude']; ?>">
                        
                        <div class="mb-3">
                            <label class="form-label text-light">Coordinates</label>
                            <input type="text" class="form-control bg-dark text-success border-secondary" id="coordsDisplay" readonly
                                   value="<?php echo $station['latitude']; ?>, <?php echo $station['longitude']; ?>">
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label text-light">Station Name *</label>
                            <input type="text" class="form-control bg-dark text-light border-secondary" name="name" required
                                   value="<?php echo htmlspecialchars($station['name']); ?>">
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label text-light">Address *</label>
                            <textarea class="form-control bg-dark text-light border-secondary" name="address" rows="2" required><?php echo htmlspecialchars($station['address']); ?></textarea>
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label text-light">Charger Type *</label>
                            <select class="form-select bg-dark text-light border-secondary" name="charger_type" required>
                                <option value="CCS2 Fast Charger" <?php if($station['charger_type']==='CCS2 Fast Charger') echo 'selected'; ?>>CCS2 Fast Charger</option>
                                <option value="CHAdeMO DC Fast" <?php if($station['charger_type']==='CHAdeMO DC Fast') echo 'selected'; ?>>CHAdeMO DC Fast</option>
                                <option value="Type 2 AC Charger" <?php if($station['charger_type']==='Type 2 AC Charger') echo 'selected'; ?>>Type 2 AC Charger</option>
                                <option value="CCS2 + Type 2 Combo" <?php if($station['charger_type']==='CCS2 + Type 2 Combo') echo 'selected'; ?>>CCS2 + Type 2 Combo</option>
                                <option value="Tesla Supercharger" <?php if($station['charger_type']==='Tesla Supercharger') echo 'selected'; ?>>Tesla Supercharger</option>
                            </select>
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label text-light">Price Per Hour (₹) *</label>
                            <div class="input-group">
                                <span class="input-group-text bg-dark text-light border-secondary">₹</span>
                                <input type="number" class="form-control bg-dark text-light border-secondary" name="price_per_hour" 
                                       step="0.01" min="1" required value="<?php echo $station['price_per_hour']; ?>">
                            </div>
                        </div>

                        <div class="mb-4">
                            <label class="form-label text-light">Status</label>
                            <select class="form-select bg-dark text-light border-secondary" name="status">
                                <option value="active" <?php if($station['status']==='active') echo 'selected'; ?>>Active</option>
                                <option value="inactive" <?php if($station['status']==='inactive') echo 'selected'; ?>>Inactive</option>
                            </select>
                        </div>
                        
                        <button type="submit" class="btn btn-warning w-100 py-2">
                            <i class="bi bi-check-circle"></i> Update Station
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    var lat = <?php echo $station['latitude']; ?>;
    var lng = <?php echo $station['longitude']; ?>;
    
    var map = L.map('editMap').setView([lat, lng], 15);
    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        attribution: '© OpenStreetMap contributors'
    }).addTo(map);

    var marker = L.marker([lat, lng], {draggable: true}).addTo(map);
    marker.bindPopup('<?php echo htmlspecialchars($station['name'], ENT_QUOTES); ?>').openPopup();

    function updateCoords(newLat, newLng) {
        document.getElementById('latitude').value = newLat.toFixed(8);
        document.getElementById('longitude').value = newLng.toFixed(8);
        document.getElementById('coordsDisplay').value = newLat.toFixed(6) + ', ' + newLng.toFixed(6);
    }

    marker.on('dragend', function(event) {
        var pos = event.target.getLatLng();
        updateCoords(pos.lat, pos.lng);
    });

    map.on('click', function(e) {
        marker.setLatLng(e.latlng);
        updateCoords(e.latlng.lat, e.latlng.lng);
    });
});
</script>

<?php require_once __DIR__ . '/../includes/admin_footer.php'; ?>
