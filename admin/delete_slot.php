<?php
require_once __DIR__ . '/../config/database.php';

if (!isset($_SESSION['admin_id'])) {
    header('Location: login.php');
    exit;
}

$slot_id = intval($_GET['id'] ?? 0);
$station_id = intval($_GET['station_id'] ?? 0);
$date = $_GET['date'] ?? date('Y-m-d');

if ($slot_id > 0) {
    // Check if slot has active booking
    $stmt = $conn->prepare("SELECT id FROM bookings WHERE slot_id = ? AND status = 'confirmed'");
    $stmt->bind_param("i", $slot_id);
    $stmt->execute();
    
    if ($stmt->get_result()->num_rows === 0) {
        $stmt->close();
        $stmt = $conn->prepare("DELETE FROM slots WHERE id = ?");
        $stmt->bind_param("i", $slot_id);
        $stmt->execute();
    }
    $stmt->close();
}

header("Location: manage_slots.php?station_id=$station_id&date=$date");
exit;
?>
