<?php
require_once 'config/database.php';
session_destroy();
header('Location: login.php?logout=1');
exit;
?>
