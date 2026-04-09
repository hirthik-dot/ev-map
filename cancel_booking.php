<?php
require_once 'config/database.php';

if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: my_bookings.php');
    exit;
}

$user_id = $_SESSION['user_id'];
$booking_id = intval($_POST['booking_id'] ?? 0);

if ($booking_id <= 0) {
    header('Location: my_bookings.php');
    exit;
}

// Verify booking belongs to user
$stmt = $conn->prepare("SELECT b.*, s.start_time as slot_start FROM bookings b 
                         JOIN slots s ON s.id = b.slot_id
                         WHERE b.id = ? AND b.user_id = ? AND b.status = 'confirmed'");
$stmt->bind_param("ii", $booking_id, $user_id);
$stmt->execute();
$booking = $stmt->get_result()->fetch_assoc();
$stmt->close();

if (!$booking) {
    header('Location: my_bookings.php');
    exit;
}

// Cancel booking and free up slot
$conn->begin_transaction();

try {
    // Update booking status
    $stmt = $conn->prepare("UPDATE bookings SET status = 'cancelled' WHERE id = ?");
    $stmt->bind_param("i", $booking_id);
    $stmt->execute();
    $stmt->close();

    // Free the slot
    $stmt = $conn->prepare("UPDATE slots SET status = 'available' WHERE id = ?");
    $stmt->bind_param("i", $booking['slot_id']);
    $stmt->execute();
    $stmt->close();

    $conn->commit();
    header('Location: my_bookings.php?cancelled=1');
    exit;

} catch (Exception $e) {
    $conn->rollback();
    header('Location: my_bookings.php');
    exit;
}
?>
