<?php
$page_title = 'Station Details';
require_once 'config/database.php';

if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

$station_id = intval($_GET['id'] ?? 0);
if ($station_id <= 0) {
    header('Location: dashboard.php');
    exit;
}

// Get station details
$stmt = $conn->prepare("SELECT * FROM stations WHERE id = ? AND status = 'active'");
$stmt->bind_param("i", $station_id);
$stmt->execute();
$station = $stmt->get_result()->fetch_assoc();
$stmt->close();

if (!$station) {
    header('Location: dashboard.php');
    exit;
}

// Get selected date (default today)
$selected_date = $_GET['date'] ?? date('Y-m-d');
if ($selected_date < date('Y-m-d')) {
    $selected_date = date('Y-m-d');
}

// Get slots for this station on selected date
$stmt = $conn->prepare("SELECT s.*, 
    CASE WHEN b.id IS NOT NULL THEN 'booked' ELSE s.status END as real_status,
    b.user_id as booked_by
    FROM slots s 
    LEFT JOIN bookings b ON b.slot_id = s.id AND b.status = 'confirmed'
    WHERE s.station_id = ? AND s.slot_date = ? 
    ORDER BY s.start_time");
$stmt->bind_param("is", $station_id, $selected_date);
$stmt->execute();
$slots_result = $stmt->get_result();
$slots = [];
while ($row = $slots_result->fetch_assoc()) {
    $slots[] = $row;
}
$stmt->close();

// Handle booking messages
$success = $_GET['booked'] ?? '';
$error = $_GET['error'] ?? '';

require_once 'includes/header.php';
?>

<div class="container py-4">
    <!-- Back Button -->
    <a href="dashboard.php" class="btn btn-outline-secondary mb-3">
        <i class="bi bi-arrow-left"></i> Back to Dashboard
    </a>

    <!-- Station Info Card -->
    <div class="card shadow-sm mb-4">
        <div class="card-header bg-success text-white">
            <h4 class="mb-0"><i class="bi bi-ev-station"></i> <?php echo htmlspecialchars($station['name']); ?></h4>
        </div>
        <div class="card-body">
            <div class="row">
                <div class="col-md-6">
                    <div id="stationMap" style="height: 300px; border-radius: 10px;"></div>
                </div>
                <div class="col-md-6">
                    <table class="table table-borderless">
                        <tr>
                            <th width="40%"><i class="bi bi-geo-alt text-success"></i> Address</th>
                            <td><?php echo htmlspecialchars($station['address']); ?></td>
                        </tr>
                        <tr>
                            <th><i class="bi bi-plug text-success"></i> Charger Type</th>
                            <td><span class="badge bg-info"><?php echo htmlspecialchars($station['charger_type']); ?></span></td>
                        </tr>
                        <tr>
                            <th><i class="bi bi-currency-rupee text-success"></i> Price</th>
                            <td><strong class="text-success fs-5">₹<?php echo number_format($station['price_per_hour'], 2); ?></strong> / hour</td>
                        </tr>
                        <tr>
                            <th><i class="bi bi-pin-map text-success"></i> Coordinates</th>
                            <td class="small text-muted"><?php echo $station['latitude']; ?>, <?php echo $station['longitude']; ?></td>
                        </tr>
                        <tr>
                            <th><i class="bi bi-check-circle text-success"></i> Status</th>
                            <td><span class="badge bg-success">Active</span></td>
                        </tr>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- Alert Messages -->
    <?php if ($success === '1'): ?>
        <div class="alert alert-success alert-dismissible fade show">
            <i class="bi bi-check-circle-fill"></i> <strong>Booking Confirmed!</strong> Your charging slot has been booked successfully.
            <a href="my_bookings.php" class="alert-link">View My Bookings</a>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <?php if ($error): ?>
        <div class="alert alert-danger alert-dismissible fade show">
            <i class="bi bi-exclamation-circle"></i> 
            <?php 
            switch($error) {
                case 'already_booked': echo 'This slot is already booked.'; break;
                case 'past_time': echo 'Cannot book a past time slot.'; break;
                case 'failed': echo 'Booking failed. Please try again.'; break;
                default: echo 'An error occurred.';
            }
            ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <!-- Date Selector & Slots -->
    <div class="card shadow-sm">
        <div class="card-header bg-white">
            <div class="row align-items-center">
                <div class="col-md-6">
                    <h5 class="mb-0"><i class="bi bi-calendar-week"></i> Available Time Slots</h5>
                </div>
                <div class="col-md-6">
                    <form method="GET" class="d-flex gap-2 justify-content-md-end">
                        <input type="hidden" name="id" value="<?php echo $station_id; ?>">
                        <input type="date" name="date" class="form-control" style="max-width: 200px;"
                               value="<?php echo $selected_date; ?>" 
                               min="<?php echo date('Y-m-d'); ?>"
                               max="<?php echo date('Y-m-d', strtotime('+30 days')); ?>"
                               onchange="this.form.submit()">
                    </form>
                </div>
            </div>
        </div>
        <div class="card-body">
            <p class="text-muted mb-3">
                Showing slots for: <strong><?php echo date('l, F j, Y', strtotime($selected_date)); ?></strong>
            </p>

            <?php if (empty($slots)): ?>
                <div class="alert alert-info">
                    <i class="bi bi-info-circle"></i> No slots available for this date. Please try a different date.
                </div>
            <?php else: ?>
                <div class="row">
                    <?php foreach ($slots as $slot): ?>
                        <?php 
                        $is_booked = ($slot['real_status'] === 'booked');
                        $is_past = ($selected_date === date('Y-m-d') && $slot['end_time'] <= date('H:i:s'));
                        $is_my_booking = ($slot['booked_by'] == $_SESSION['user_id']);
                        ?>
                        <div class="col-lg-3 col-md-4 col-sm-6 mb-3">
                            <div class="card slot-card <?php echo $is_booked ? 'border-danger' : ($is_past ? 'border-secondary' : 'border-success'); ?>">
                                <div class="card-body text-center p-3">
                                    <div class="mb-2">
                                        <i class="bi bi-clock fs-4 <?php echo $is_booked ? 'text-danger' : ($is_past ? 'text-secondary' : 'text-success'); ?>"></i>
                                    </div>
                                    <h6 class="mb-1">
                                        <?php echo date('h:i A', strtotime($slot['start_time'])); ?> - 
                                        <?php echo date('h:i A', strtotime($slot['end_time'])); ?>
                                    </h6>
                                    <?php if ($is_booked): ?>
                                        <?php if ($is_my_booking): ?>
                                            <span class="badge bg-primary mb-2">Your Booking</span>
                                        <?php else: ?>
                                            <span class="badge bg-danger mb-2">Booked</span>
                                        <?php endif; ?>
                                    <?php elseif ($is_past): ?>
                                        <span class="badge bg-secondary mb-2">Expired</span>
                                    <?php else: ?>
                                        <span class="badge bg-success mb-2">Available</span>
                                        <!-- Booking Form -->
                                        <form method="POST" action="book_slot.php" 
                                              onsubmit="return confirm('Confirm booking for <?php echo date('h:i A', strtotime($slot['start_time'])); ?> - <?php echo date('h:i A', strtotime($slot['end_time'])); ?>?\nCost: ₹<?php echo number_format($station['price_per_hour'], 2); ?>');">
                                            <input type="hidden" name="station_id" value="<?php echo $station_id; ?>">
                                            <input type="hidden" name="slot_id" value="<?php echo $slot['id']; ?>">
                                            <input type="hidden" name="date" value="<?php echo $selected_date; ?>">
                                            <button type="submit" class="btn btn-success btn-sm w-100 mt-1">
                                                <i class="bi bi-check-circle"></i> Book Now
                                            </button>
                                        </form>
                                    <?php endif; ?>
                                    <div class="mt-1">
                                        <small class="text-muted">₹<?php echo number_format($station['price_per_hour'], 2); ?></small>
                                    </div>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<!-- Station Detail Map Script -->
<script>
document.addEventListener('DOMContentLoaded', function() {
    var lat = <?php echo $station['latitude']; ?>;
    var lng = <?php echo $station['longitude']; ?>;
    var map = L.map('stationMap').setView([lat, lng], 15);
    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        attribution: '© OpenStreetMap contributors'
    }).addTo(map);

    var greenIcon = L.icon({
        iconUrl: 'https://raw.githubusercontent.com/pointhi/leaflet-color-markers/master/img/marker-icon-2x-green.png',
        shadowUrl: 'https://cdnjs.cloudflare.com/ajax/libs/leaflet/1.9.4/images/marker-shadow.png',
        iconSize: [25, 41], iconAnchor: [12, 41], popupAnchor: [1, -34], shadowSize: [41, 41]
    });

    L.marker([lat, lng], {icon: greenIcon}).addTo(map)
        .bindPopup('<strong><?php echo htmlspecialchars($station['name'], ENT_QUOTES); ?></strong><br><?php echo htmlspecialchars($station['address'], ENT_QUOTES); ?>').openPopup();
});
</script>

<?php require_once 'includes/footer.php'; ?>
