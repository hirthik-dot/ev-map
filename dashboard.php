<?php
$page_title = 'Dashboard';
require_once 'config/database.php';

// Check login
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

// Get all active stations with available slot counts
$stations_query = "SELECT s.*, 
    (SELECT COUNT(*) FROM slots sl WHERE sl.station_id = s.id AND sl.status = 'available' AND sl.slot_date >= CURDATE()) as available_slots
    FROM stations s WHERE s.status = 'active' ORDER BY s.name";
$stations_result = $conn->query($stations_query);
$stations = [];
while ($row = $stations_result->fetch_assoc()) {
    $stations[] = $row;
}

require_once 'includes/header.php';
?>

<!-- Dashboard Content -->
<div class="container-fluid py-4">
    <div class="row">
        <div class="col-12">
            <h4 class="mb-3"><i class="bi bi-speedometer2"></i> Dashboard</h4>
        </div>
    </div>

    <!-- Map Section -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="card shadow-sm">
                <div class="card-header bg-success text-white d-flex justify-content-between align-items-center">
                    <h5 class="mb-0"><i class="bi bi-map"></i> Charging Stations Map</h5>
                    <button class="btn btn-sm btn-light" id="locateBtn">
                        <i class="bi bi-crosshair"></i> My Location
                    </button>
                </div>
                <div class="card-body p-0">
                    <div id="map" style="height: 500px; width: 100%;"></div>
                </div>
            </div>
        </div>
    </div>

    <!-- Route Info Panel (hidden by default) -->
    <div class="row mb-4" id="routeInfoPanel" style="display:none;">
        <div class="col-12">
            <div class="card shadow-sm border-success">
                <div class="card-body">
                    <div class="row text-center">
                        <div class="col-md-4">
                            <h6 class="text-muted">Destination</h6>
                            <h5 id="routeStation" class="text-success">-</h5>
                        </div>
                        <div class="col-md-4">
                            <h6 class="text-muted">Distance</h6>
                            <h5 id="routeDistance" class="text-primary">-</h5>
                        </div>
                        <div class="col-md-4">
                            <h6 class="text-muted">Estimated Travel Time</h6>
                            <h5 id="routeTime" class="text-warning">-</h5>
                        </div>
                    </div>
                    <div class="text-center mt-2">
                        <button class="btn btn-sm btn-outline-danger" id="clearRouteBtn">
                            <i class="bi bi-x-circle"></i> Clear Route
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Station Cards -->
    <div class="row">
        <div class="col-12">
            <h4 class="mb-3"><i class="bi bi-ev-station"></i> Available Charging Stations</h4>
        </div>
        <?php if (empty($stations)): ?>
            <div class="col-12">
                <div class="alert alert-info">No charging stations available at this time.</div>
            </div>
        <?php else: ?>
            <?php foreach ($stations as $station): ?>
            <div class="col-lg-4 col-md-6 mb-4">
                <div class="card station-card h-100 shadow-sm">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-start mb-2">
                            <h5 class="card-title text-success mb-0">
                                <i class="bi bi-ev-station"></i> <?php echo htmlspecialchars($station['name']); ?>
                            </h5>
                            <span class="badge bg-<?php echo $station['available_slots'] > 0 ? 'success' : 'danger'; ?>">
                                <?php echo $station['available_slots']; ?> slots
                            </span>
                        </div>
                        <p class="card-text text-muted small mb-2">
                            <i class="bi bi-geo-alt"></i> <?php echo htmlspecialchars($station['address']); ?>
                        </p>
                        <div class="mb-3">
                            <span class="badge bg-info me-1">
                                <i class="bi bi-plug"></i> <?php echo htmlspecialchars($station['charger_type']); ?>
                            </span>
                            <span class="badge bg-warning text-dark">
                                <i class="bi bi-currency-rupee"></i> ₹<?php echo number_format($station['price_per_hour'], 2); ?>/hr
                            </span>
                        </div>
                        <div class="d-flex gap-2">
                            <a href="station_details.php?id=<?php echo $station['id']; ?>" 
                               class="btn btn-success btn-sm flex-fill">
                                <i class="bi bi-info-circle"></i> View Details
                            </a>
                            <button class="btn btn-outline-primary btn-sm" 
                                    onclick="showRoute(<?php echo $station['latitude']; ?>, <?php echo $station['longitude']; ?>, '<?php echo htmlspecialchars($station['name'], ENT_QUOTES); ?>')">
                                <i class="bi bi-signpost-2"></i> Route
                            </button>
                        </div>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>
</div>

<!-- Map JavaScript -->
<script src="assets/js/map.js"></script>

<?php require_once 'includes/footer.php'; ?>
