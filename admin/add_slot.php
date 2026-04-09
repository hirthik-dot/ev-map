<?php
require_once __DIR__ . '/../config/database.php';

if (!isset($_SESSION['admin_id'])) {
    header('Location: login.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: manage_slots.php');
    exit;
}

$station_id = intval($_POST['station_id'] ?? 0);
$slot_date = $_POST['slot_date'] ?? '';
$start_time = $_POST['start_time'] ?? '';
$end_time = $_POST['end_time'] ?? '';
$duration = intval($_POST['duration'] ?? 1);

if ($station_id <= 0 || empty($slot_date) || empty($start_time) || empty($end_time)) {
    header("Location: manage_slots.php?station_id=$station_id&error=All fields required");
    exit;
}

// Generate slots based on duration
$current = strtotime($start_time);
$end = strtotime($end_time);
$slots_added = 0;

while ($current < $end) {
    $slot_start = date('H:i:s', $current);
    $slot_end_time = $current + ($duration * 3600);
    
    if ($slot_end_time > $end) break;
    
    $slot_end = date('H:i:s', $slot_end_time);
    
    // Check if slot already exists
    $stmt = $conn->prepare("SELECT id FROM slots WHERE station_id = ? AND slot_date = ? AND start_time = ? AND end_time = ?");
    $stmt->bind_param("isss", $station_id, $slot_date, $slot_start, $slot_end);
    $stmt->execute();
    
    if ($stmt->get_result()->num_rows === 0) {
        $stmt->close();
        $stmt = $conn->prepare("INSERT INTO slots (station_id, slot_date, start_time, end_time) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("isss", $station_id, $slot_date, $slot_start, $slot_end);
        $stmt->execute();
        $slots_added++;
    }
    $stmt->close();
    
    $current = $slot_end_time;
}

if ($slots_added > 0) {
    header("Location: manage_slots.php?station_id=$station_id&date=$slot_date&success=1");
} else {
    header("Location: manage_slots.php?station_id=$station_id&date=$slot_date&error=No new slots to add (may already exist)");
}
exit;
?>
