<?php
$page_title = 'Manage Slots';
require_once __DIR__ . '/../config/database.php';

if (!isset($_SESSION['admin_id'])) {
    header('Location: login.php');
    exit;
}

// Get all stations for dropdown
$all_stations = $conn->query("SELECT id, name FROM stations WHERE status='active' ORDER BY name");

$selected_station = intval($_GET['station_id'] ?? 0);
$selected_date = $_GET['date'] ?? date('Y-m-d');

$station_info = null;
$slots = [];

if ($selected_station > 0) {
    // Get station info
    $stmt = $conn->prepare("SELECT * FROM stations WHERE id = ?");
    $stmt->bind_param("i", $selected_station);
    $stmt->execute();
    $station_info = $stmt->get_result()->fetch_assoc();
    $stmt->close();

    // Get slots
    $stmt = $conn->prepare("SELECT s.*, 
        CASE WHEN b.id IS NOT NULL THEN 'booked' ELSE s.status END as real_status,
        b.id as booking_id, u.name as booked_by
        FROM slots s
        LEFT JOIN bookings b ON b.slot_id = s.id AND b.status = 'confirmed'
        LEFT JOIN users u ON u.id = b.user_id
        WHERE s.station_id = ? AND s.slot_date = ?
        ORDER BY s.start_time");
    $stmt->bind_param("is", $selected_station, $selected_date);
    $stmt->execute();
    $result = $stmt->get_result();
    while ($row = $result->fetch_assoc()) {
        $slots[] = $row;
    }
    $stmt->close();
}

// Handle adding slots
$success = $_GET['success'] ?? '';
$error_msg = $_GET['error'] ?? '';

require_once __DIR__ . '/../includes/admin_header.php';
?>

<div class="container-fluid py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h4><i class="bi bi-clock"></i> Manage Time Slots</h4>
        <a href="dashboard.php" class="btn btn-outline-light btn-sm">
            <i class="bi bi-arrow-left"></i> Back
        </a>
    </div>

    <?php if ($success === '1'): ?>
        <div class="alert alert-success alert-dismissible fade show">
            <i class="bi bi-check-circle"></i> Slots created successfully!
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <?php if ($error_msg): ?>
        <div class="alert alert-danger alert-dismissible fade show">
            <i class="bi bi-exclamation-circle"></i> <?php echo htmlspecialchars($error_msg); ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <div class="row">
        <!-- Select Station & Date -->
        <div class="col-lg-4 mb-4">
            <div class="card shadow-sm">
                <div class="card-header">
                    <h5 class="mb-0"><i class="bi bi-funnel"></i> Select Station & Date</h5>
                </div>
                <div class="card-body">
                    <form method="GET" action="">
                        <div class="mb-3">
                            <label class="form-label text-light">Station</label>
                            <select class="form-select bg-dark text-light border-secondary" name="station_id" required onchange="this.form.submit()">
                                <option value="">-- Select Station --</option>
                                <?php 
                                $all_stations->data_seek(0);
                                while ($st = $all_stations->fetch_assoc()): ?>
                                    <option value="<?php echo $st['id']; ?>" <?php if($selected_station==$st['id']) echo 'selected'; ?>>
                                        <?php echo htmlspecialchars($st['name']); ?>
                                    </option>
                                <?php endwhile; ?>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="form-label text-light">Date</label>
                            <input type="date" class="form-control bg-dark text-light border-secondary" name="date" 
                                   value="<?php echo $selected_date; ?>" onchange="this.form.submit()">
                        </div>
                    </form>
                </div>
            </div>

            <!-- Add Slots Form -->
            <?php if ($selected_station > 0): ?>
            <div class="card shadow-sm mt-3">
                <div class="card-header">
                    <h5 class="mb-0"><i class="bi bi-plus-circle"></i> Add New Slots</h5>
                </div>
                <div class="card-body">
                    <form method="POST" action="add_slot.php">
                        <input type="hidden" name="station_id" value="<?php echo $selected_station; ?>">
                        <div class="mb-3">
                            <label class="form-label text-light">Date</label>
                            <input type="date" class="form-control bg-dark text-light border-secondary" name="slot_date" 
                                   value="<?php echo $selected_date; ?>" min="<?php echo date('Y-m-d'); ?>" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label text-light">Start Time</label>
                            <input type="time" class="form-control bg-dark text-light border-secondary" name="start_time" required value="08:00">
                        </div>
                        <div class="mb-3">
                            <label class="form-label text-light">End Time</label>
                            <input type="time" class="form-control bg-dark text-light border-secondary" name="end_time" required value="18:00">
                        </div>
                        <div class="mb-3">
                            <label class="form-label text-light">Slot Duration (hours)</label>
                            <select class="form-select bg-dark text-light border-secondary" name="duration">
                                <option value="1" selected>1 Hour</option>
                                <option value="2">2 Hours</option>
                                <option value="3">3 Hours</option>
                            </select>
                        </div>
                        <button type="submit" class="btn btn-warning w-100">
                            <i class="bi bi-plus-circle"></i> Generate Slots
                        </button>
                    </form>
                </div>
            </div>
            <?php endif; ?>
        </div>

        <!-- Slots List -->
        <div class="col-lg-8">
            <?php if ($selected_station > 0 && $station_info): ?>
            <div class="card shadow-sm">
                <div class="card-header">
                    <h5 class="mb-0">
                        <i class="bi bi-clock-history"></i> 
                        Slots for <?php echo htmlspecialchars($station_info['name']); ?> 
                        — <?php echo date('M d, Y', strtotime($selected_date)); ?>
                    </h5>
                </div>
                <div class="card-body">
                    <?php if (empty($slots)): ?>
                        <div class="text-center py-4 text-muted">
                            <i class="bi bi-clock display-4"></i>
                            <p class="mt-2">No slots found for this date. Use the form to add slots.</p>
                        </div>
                    <?php else: ?>
                        <div class="table-responsive">
                            <table class="table table-hover table-dark">
                                <thead>
                                    <tr>
                                        <th>#</th>
                                        <th>Start Time</th>
                                        <th>End Time</th>
                                        <th>Status</th>
                                        <th>Booked By</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php $i=1; foreach($slots as $slot): ?>
                                    <tr>
                                        <td><?php echo $i++; ?></td>
                                        <td><?php echo date('h:i A', strtotime($slot['start_time'])); ?></td>
                                        <td><?php echo date('h:i A', strtotime($slot['end_time'])); ?></td>
                                        <td>
                                            <span class="badge bg-<?php echo $slot['real_status']==='booked'?'danger':'success'; ?>">
                                                <?php echo ucfirst($slot['real_status']); ?>
                                            </span>
                                        </td>
                                        <td><?php echo $slot['booked_by'] ? htmlspecialchars($slot['booked_by']) : '-'; ?></td>
                                        <td>
                                            <?php if ($slot['real_status'] !== 'booked'): ?>
                                            <a href="delete_slot.php?id=<?php echo $slot['id']; ?>&station_id=<?php echo $selected_station; ?>&date=<?php echo $selected_date; ?>" 
                                               class="btn btn-sm btn-outline-danger"
                                               onclick="return confirm('Delete this slot?')">
                                                <i class="bi bi-trash"></i>
                                            </a>
                                            <?php else: ?>
                                            <span class="text-muted small">In use</span>
                                            <?php endif; ?>
                                        </td>
                                    </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
            <?php else: ?>
            <div class="card shadow-sm">
                <div class="card-body text-center py-5 text-muted">
                    <i class="bi bi-arrow-left-circle display-4"></i>
                    <p class="mt-3">Select a station to manage its time slots.</p>
                </div>
            </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../includes/admin_footer.php'; ?>
