<?php
$page_title = 'Admin Dashboard';
require_once __DIR__ . '/../config/database.php';

if (!isset($_SESSION['admin_id'])) {
    header('Location: login.php');
    exit;
}

// Get counts
$total_stations = $conn->query("SELECT COUNT(*) as c FROM stations")->fetch_assoc()['c'];
$total_users = $conn->query("SELECT COUNT(*) as c FROM users")->fetch_assoc()['c'];
$total_bookings = $conn->query("SELECT COUNT(*) as c FROM bookings WHERE status='confirmed'")->fetch_assoc()['c'];
$total_slots = $conn->query("SELECT COUNT(*) as c FROM slots WHERE status='available'")->fetch_assoc()['c'];

// Recent bookings
$recent_bookings = $conn->query("SELECT b.*, u.name as user_name, s.name as station_name 
    FROM bookings b JOIN users u ON u.id = b.user_id JOIN stations s ON s.id = b.station_id 
    ORDER BY b.created_at DESC LIMIT 5");

// All stations
$all_stations = $conn->query("SELECT * FROM stations ORDER BY created_at DESC");

require_once __DIR__ . '/../includes/admin_header.php';
?>

<div class="container-fluid py-4">
    <h4 class="mb-4"><i class="bi bi-speedometer2"></i> Admin Dashboard</h4>

    <!-- Stats Cards -->
    <div class="row mb-4">
        <div class="col-lg-3 col-md-6 mb-3">
            <div class="card admin-stat-card stat-stations">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="text-muted mb-1">Total Stations</h6>
                            <h2 class="mb-0"><?php echo $total_stations; ?></h2>
                        </div>
                        <i class="bi bi-ev-station display-4 opacity-25"></i>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-lg-3 col-md-6 mb-3">
            <div class="card admin-stat-card stat-users">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="text-muted mb-1">Registered Users</h6>
                            <h2 class="mb-0"><?php echo $total_users; ?></h2>
                        </div>
                        <i class="bi bi-people display-4 opacity-25"></i>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-lg-3 col-md-6 mb-3">
            <div class="card admin-stat-card stat-bookings">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="text-muted mb-1">Active Bookings</h6>
                            <h2 class="mb-0"><?php echo $total_bookings; ?></h2>
                        </div>
                        <i class="bi bi-journal-check display-4 opacity-25"></i>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-lg-3 col-md-6 mb-3">
            <div class="card admin-stat-card stat-slots">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="text-muted mb-1">Available Slots</h6>
                            <h2 class="mb-0"><?php echo $total_slots; ?></h2>
                        </div>
                        <i class="bi bi-clock display-4 opacity-25"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Stations Management Table -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="card shadow-sm">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="mb-0"><i class="bi bi-ev-station"></i> Charging Stations</h5>
                    <a href="add_station.php" class="btn btn-warning btn-sm">
                        <i class="bi bi-plus-circle"></i> Add Station
                    </a>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-hover table-dark">
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>Name</th>
                                    <th>Address</th>
                                    <th>Charger</th>
                                    <th>Price/hr</th>
                                    <th>Status</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php $i=1; while($st = $all_stations->fetch_assoc()): ?>
                                <tr>
                                    <td><?php echo $i++; ?></td>
                                    <td><?php echo htmlspecialchars($st['name']); ?></td>
                                    <td class="small"><?php echo htmlspecialchars($st['address']); ?></td>
                                    <td><span class="badge bg-info"><?php echo htmlspecialchars($st['charger_type']); ?></span></td>
                                    <td>₹<?php echo number_format($st['price_per_hour'], 2); ?></td>
                                    <td><span class="badge bg-<?php echo $st['status']==='active'?'success':'secondary'; ?>"><?php echo ucfirst($st['status']); ?></span></td>
                                    <td>
                                        <a href="edit_station.php?id=<?php echo $st['id']; ?>" class="btn btn-sm btn-outline-warning">
                                            <i class="bi bi-pencil"></i>
                                        </a>
                                        <a href="manage_slots.php?station_id=<?php echo $st['id']; ?>" class="btn btn-sm btn-outline-info">
                                            <i class="bi bi-clock"></i>
                                        </a>
                                        <a href="delete_station.php?id=<?php echo $st['id']; ?>" class="btn btn-sm btn-outline-danger"
                                           onclick="return confirm('Delete this station and all its slots/bookings?')">
                                            <i class="bi bi-trash"></i>
                                        </a>
                                    </td>
                                </tr>
                                <?php endwhile; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Recent Bookings -->
    <div class="row">
        <div class="col-12">
            <div class="card shadow-sm">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="mb-0"><i class="bi bi-journal-check"></i> Recent Bookings</h5>
                    <a href="bookings.php" class="btn btn-outline-light btn-sm">View All</a>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-hover table-dark">
                            <thead>
                                <tr>
                                    <th>User</th>
                                    <th>Station</th>
                                    <th>Date</th>
                                    <th>Time</th>
                                    <th>Cost</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php while($bk = $recent_bookings->fetch_assoc()): ?>
                                <tr>
                                    <td><?php echo htmlspecialchars($bk['user_name']); ?></td>
                                    <td><?php echo htmlspecialchars($bk['station_name']); ?></td>
                                    <td><?php echo date('M d, Y', strtotime($bk['booking_date'])); ?></td>
                                    <td><?php echo date('h:i A', strtotime($bk['start_time'])); ?> - <?php echo date('h:i A', strtotime($bk['end_time'])); ?></td>
                                    <td>₹<?php echo number_format($bk['total_cost'], 2); ?></td>
                                    <td><span class="badge bg-<?php echo $bk['status']==='confirmed'?'success':'secondary'; ?>"><?php echo ucfirst($bk['status']); ?></span></td>
                                </tr>
                                <?php endwhile; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../includes/admin_footer.php'; ?>
