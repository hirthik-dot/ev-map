<?php
$page_title = 'My Bookings';
require_once 'config/database.php';

if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

$user_id = $_SESSION['user_id'];

// Get user's bookings
$stmt = $conn->prepare("SELECT b.*, s.name as station_name, s.address as station_address, 
                         s.charger_type, s.price_per_hour
                         FROM bookings b 
                         JOIN stations s ON s.id = b.station_id 
                         WHERE b.user_id = ? 
                         ORDER BY b.booking_date DESC, b.start_time DESC");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$bookings_result = $stmt->get_result();
$bookings = [];
while ($row = $bookings_result->fetch_assoc()) {
    $bookings[] = $row;
}
$stmt->close();

// Handle cancel message
$cancelled = $_GET['cancelled'] ?? '';

require_once 'includes/header.php';
?>

<div class="container py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h4><i class="bi bi-calendar-check"></i> My Bookings</h4>
        <a href="dashboard.php" class="btn btn-outline-success">
            <i class="bi bi-plus-circle"></i> Book New Slot
        </a>
    </div>

    <?php if ($cancelled === '1'): ?>
        <div class="alert alert-success alert-dismissible fade show">
            <i class="bi bi-check-circle"></i> Booking cancelled successfully.
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <?php if (empty($bookings)): ?>
        <div class="card shadow-sm">
            <div class="card-body text-center py-5">
                <i class="bi bi-calendar-x display-1 text-muted"></i>
                <h5 class="mt-3 text-muted">No Bookings Yet</h5>
                <p class="text-muted">You haven't made any bookings. Go to the dashboard to book a charging slot.</p>
                <a href="dashboard.php" class="btn btn-success">
                    <i class="bi bi-search"></i> Find Stations
                </a>
            </div>
        </div>
    <?php else: ?>
        <!-- Upcoming Bookings -->
        <?php 
        $upcoming = array_filter($bookings, function($b) {
            return $b['status'] === 'confirmed' && ($b['booking_date'] > date('Y-m-d') || 
                   ($b['booking_date'] === date('Y-m-d') && $b['end_time'] > date('H:i:s')));
        });
        $past = array_filter($bookings, function($b) {
            return $b['status'] === 'cancelled' || ($b['booking_date'] < date('Y-m-d')) || 
                   ($b['booking_date'] === date('Y-m-d') && $b['end_time'] <= date('H:i:s'));
        });
        ?>

        <?php if (!empty($upcoming)): ?>
        <h5 class="text-success mb-3"><i class="bi bi-clock-history"></i> Upcoming Bookings</h5>
        <div class="row mb-4">
            <?php foreach ($upcoming as $booking): ?>
            <div class="col-lg-6 mb-3">
                <div class="card shadow-sm border-success">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-start">
                            <div>
                                <h5 class="text-success mb-1">
                                    <i class="bi bi-ev-station"></i> <?php echo htmlspecialchars($booking['station_name']); ?>
                                </h5>
                                <p class="text-muted small mb-2">
                                    <i class="bi bi-geo-alt"></i> <?php echo htmlspecialchars($booking['station_address']); ?>
                                </p>
                            </div>
                            <span class="badge bg-success">Confirmed</span>
                        </div>
                        <hr>
                        <div class="row text-center">
                            <div class="col-4">
                                <small class="text-muted">Date</small>
                                <p class="fw-bold mb-0"><?php echo date('M d, Y', strtotime($booking['booking_date'])); ?></p>
                            </div>
                            <div class="col-4">
                                <small class="text-muted">Time</small>
                                <p class="fw-bold mb-0">
                                    <?php echo date('h:i A', strtotime($booking['start_time'])); ?><br>
                                    <small>to <?php echo date('h:i A', strtotime($booking['end_time'])); ?></small>
                                </p>
                            </div>
                            <div class="col-4">
                                <small class="text-muted">Cost</small>
                                <p class="fw-bold mb-0 text-success">₹<?php echo number_format($booking['total_cost'], 2); ?></p>
                            </div>
                        </div>
                        <hr>
                        <div class="d-flex justify-content-between align-items-center">
                            <span class="badge bg-info"><?php echo htmlspecialchars($booking['charger_type']); ?></span>
                            <form method="POST" action="cancel_booking.php" 
                                  onsubmit="return confirm('Are you sure you want to cancel this booking?');">
                                <input type="hidden" name="booking_id" value="<?php echo $booking['id']; ?>">
                                <button type="submit" class="btn btn-outline-danger btn-sm">
                                    <i class="bi bi-x-circle"></i> Cancel
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
        <?php endif; ?>

        <?php if (!empty($past)): ?>
        <h5 class="text-muted mb-3"><i class="bi bi-archive"></i> Past / Cancelled Bookings</h5>
        <div class="table-responsive">
            <table class="table table-hover">
                <thead class="table-light">
                    <tr>
                        <th>#</th>
                        <th>Station</th>
                        <th>Date</th>
                        <th>Time</th>
                        <th>Cost</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $i = 1; foreach ($past as $booking): ?>
                    <tr class="<?php echo $booking['status'] === 'cancelled' ? 'table-light text-muted' : ''; ?>">
                        <td><?php echo $i++; ?></td>
                        <td><?php echo htmlspecialchars($booking['station_name']); ?></td>
                        <td><?php echo date('M d, Y', strtotime($booking['booking_date'])); ?></td>
                        <td><?php echo date('h:i A', strtotime($booking['start_time'])); ?> - <?php echo date('h:i A', strtotime($booking['end_time'])); ?></td>
                        <td>₹<?php echo number_format($booking['total_cost'], 2); ?></td>
                        <td>
                            <?php if ($booking['status'] === 'cancelled'): ?>
                                <span class="badge bg-secondary">Cancelled</span>
                            <?php else: ?>
                                <span class="badge bg-dark">Completed</span>
                            <?php endif; ?>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        <?php endif; ?>
    <?php endif; ?>
</div>

<?php require_once 'includes/footer.php'; ?>
