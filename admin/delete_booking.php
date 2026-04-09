<?php
require_once __DIR__ . '/../config/database.php';

if (!isset($_SESSION['admin_id'])) {
    header('Location: login.php');
    exit;
}

$booking_id = intval($_GET['id'] ?? 0);

if ($booking_id > 0) {
    // Get booking to free slot
    $stmt = $conn->prepare("SELECT slot_id FROM bookings WHERE id = ?");
    $stmt->bind_param("i", $booking_id);
    $stmt->execute();
    $booking = $stmt->get_result()->fetch_assoc();
    $stmt->close();

    if ($booking) {
        $conn->begin_transaction();
        try {
            // Delete booking
            $stmt = $conn->prepare("DELETE FROM bookings WHERE id = ?");
            $stmt->bind_param("i", $booking_id);
            $stmt->execute();
            $stmt->close();

            // Free the slot
            $stmt = $conn->prepare("UPDATE slots SET status = 'available' WHERE id = ?");
            $stmt->bind_param("i", $booking['slot_id']);
            $stmt->execute();
            $stmt->close();

            $conn->commit();
        } catch (Exception $e) {
            $conn->rollback();
        }
    }
}

header('Location: bookings.php?deleted=1');
exit;
?>
