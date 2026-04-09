<?php
require_once 'config/database.php';

if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: dashboard.php');
    exit;
}

$user_id = $_SESSION['user_id'];
$station_id = intval($_POST['station_id'] ?? 0);
$slot_id = intval($_POST['slot_id'] ?? 0);
$booking_date = $_POST['date'] ?? '';

if ($station_id <= 0 || $slot_id <= 0 || empty($booking_date)) {
    header("Location: station_details.php?id=$station_id&error=failed");
    exit;
}

// Check if slot exists and is available
$stmt = $conn->prepare("SELECT sl.*, st.price_per_hour FROM slots sl 
                         JOIN stations st ON st.id = sl.station_id 
                         WHERE sl.id = ? AND sl.station_id = ? AND sl.slot_date = ?");
$stmt->bind_param("iis", $slot_id, $station_id, $booking_date);
$stmt->execute();
$slot = $stmt->get_result()->fetch_assoc();
$stmt->close();

if (!$slot) {
    header("Location: station_details.php?id=$station_id&error=failed");
    exit;
}

// Check if slot is already booked
if ($slot['status'] === 'booked') {
    header("Location: station_details.php?id=$station_id&date=$booking_date&error=already_booked");
    exit;
}

// Check if booking already exists for this slot
$stmt = $conn->prepare("SELECT id FROM bookings WHERE slot_id = ? AND status = 'confirmed'");
$stmt->bind_param("i", $slot_id);
$stmt->execute();
if ($stmt->get_result()->num_rows > 0) {
    $stmt->close();
    header("Location: station_details.php?id=$station_id&date=$booking_date&error=already_booked");
    exit;
}
$stmt->close();

// Check if the slot time is in the past
if ($booking_date === date('Y-m-d') && $slot['end_time'] <= date('H:i:s')) {
    header("Location: station_details.php?id=$station_id&date=$booking_date&error=past_time");
    exit;
}

// Create booking
$conn->begin_transaction();

try {
    // Insert booking
    $stmt = $conn->prepare("INSERT INTO bookings (user_id, station_id, slot_id, booking_date, start_time, end_time, total_cost, status) 
                            VALUES (?, ?, ?, ?, ?, ?, ?, 'confirmed')");
    $stmt->bind_param("iiisssd", $user_id, $station_id, $slot_id, $booking_date, 
                       $slot['start_time'], $slot['end_time'], $slot['price_per_hour']);
    $stmt->execute();
    $stmt->close();

    // Update slot status
    $stmt = $conn->prepare("UPDATE slots SET status = 'booked' WHERE id = ?");
    $stmt->bind_param("i", $slot_id);
    $stmt->execute();
    $stmt->close();

    $conn->commit();
    header("Location: station_details.php?id=$station_id&date=$booking_date&booked=1");
    exit;

} catch (Exception $e) {
    $conn->rollback();
    header("Location: station_details.php?id=$station_id&date=$booking_date&error=failed");
    exit;
}
?>
