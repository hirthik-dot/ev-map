<?php
require_once __DIR__ . '/../config/database.php';

if (!isset($_SESSION['admin_id'])) {
    header('Location: login.php');
    exit;
}

$station_id = intval($_GET['id'] ?? 0);
if ($station_id > 0) {
    // Cascade delete handled by foreign keys
    $stmt = $conn->prepare("DELETE FROM stations WHERE id = ?");
    $stmt->bind_param("i", $station_id);
    $stmt->execute();
    $stmt->close();
}

header('Location: dashboard.php');
exit;
?>
