<?php
require_once __DIR__ . '/../config/database.php';

header('Content-Type: application/json');

$station_id = intval($_GET['station_id'] ?? 0);
$date = $_GET['date'] ?? date('Y-m-d');

if ($station_id <= 0) {
    echo json_encode(['status' => 'error', 'message' => 'Invalid station ID']);
    exit;
}

$stmt = $conn->prepare("SELECT s.*, 
    CASE WHEN b.id IS NOT NULL THEN 'booked' ELSE s.status END as real_status
    FROM slots s 
    LEFT JOIN bookings b ON b.slot_id = s.id AND b.status = 'confirmed'
    WHERE s.station_id = ? AND s.slot_date = ? 
    ORDER BY s.start_time");
$stmt->bind_param("is", $station_id, $date);
$stmt->execute();
$result = $stmt->get_result();

$slots = [];
while ($row = $result->fetch_assoc()) {
    $slots[] = [
        'id' => intval($row['id']),
        'start_time' => $row['start_time'],
        'end_time' => $row['end_time'],
        'status' => $row['real_status']
    ];
}
$stmt->close();

echo json_encode(['status' => 'success', 'slots' => $slots]);
?>
