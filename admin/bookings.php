<?php
$page_title = 'All Bookings';
require_once __DIR__ . '/../config/database.php';

if (!isset($_SESSION['admin_id'])) {
    header('Location: login.php');
    exit;
}

// Get all bookings
$bookings_query = "SELECT b.*, u.name as user_name, u.email as user_email, u.phone as user_phone,
    s.name as station_name, s.address as station_address, s.charger_type
    FROM bookings b 
    JOIN users u ON u.id = b.user_id 
    JOIN stations s ON s.id = b.station_id 
    ORDER BY b.booking_date DESC, b.start_time DESC";
$bookings_result = $conn->query($bookings_query);

$deleted = $_GET['deleted'] ?? '';

require_once __DIR__ . '/../includes/admin_header.php';
?>

<div class="container-fluid py-4">
    <h4 class="mb-4"><i class="bi bi-journal-check"></i> All Bookings</h4>

    <?php if ($deleted === '1'): ?>
        <div class="alert alert-success alert-dismissible fade show">
            <i class="bi bi-check-circle"></i> Booking deleted successfully.
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <div class="card shadow-sm">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover table-dark">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>User</th>
                            <th>Email</th>
                            <th>Phone</th>
                            <th>Station</th>
                            <th>Date</th>
                            <th>Time Slot</th>
                            <th>Cost</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $i=1; while($bk = $bookings_result->fetch_assoc()): ?>
                        <tr class="<?php echo $bk['status']==='cancelled'?'table-secondary':''; ?>">
                            <td><?php echo $i++; ?></td>
                            <td><?php echo htmlspecialchars($bk['user_name']); ?></td>
                            <td class="small"><?php echo htmlspecialchars($bk['user_email']); ?></td>
                            <td><?php echo htmlspecialchars($bk['user_phone']); ?></td>
                            <td><?php echo htmlspecialchars($bk['station_name']); ?></td>
                            <td><?php echo date('M d, Y', strtotime($bk['booking_date'])); ?></td>
                            <td>
                                <?php echo date('h:i A', strtotime($bk['start_time'])); ?> - 
                                <?php echo date('h:i A', strtotime($bk['end_time'])); ?>
                            </td>
                            <td>₹<?php echo number_format($bk['total_cost'], 2); ?></td>
                            <td>
                                <span class="badge bg-<?php echo $bk['status']==='confirmed'?'success':'secondary'; ?>">
                                    <?php echo ucfirst($bk['status']); ?>
                                </span>
                            </td>
                            <td>
                                <a href="delete_booking.php?id=<?php echo $bk['id']; ?>" class="btn btn-sm btn-outline-danger"
                                   onclick="return confirm('Delete this booking?')">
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

<?php require_once __DIR__ . '/../includes/admin_footer.php'; ?>
