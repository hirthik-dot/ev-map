<?php
require_once __DIR__ . '/../config/database.php';

header('Content-Type: application/json');

$stations_query = "SELECT s.*, 
    (SELECT COUNT(*) FROM slots sl WHERE sl.station_id = s.id AND sl.status = 'available' AND sl.slot_date >= CURDATE()) as available_slots
    FROM stations s WHERE s.status = 'active'";
$result = $conn->query($stations_query);

$stations = [];
while ($row = $result->fetch_assoc()) {
    $stations[] = [
        'id' => intval($row['id']),
        'name' => $row['name'],
        'address' => $row['address'],
        'latitude' => floatval($row['latitude']),
        'longitude' => floatval($row['longitude']),
        'charger_type' => $row['charger_type'],
        'price_per_hour' => floatval($row['price_per_hour']),
        'available_slots' => intval($row['available_slots'])
    ];
}

echo json_encode(['status' => 'success', 'stations' => $stations]);
?>
