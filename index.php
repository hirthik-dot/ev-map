<?php
require_once 'config/database.php';

// Redirect if already logged in
if (isset($_SESSION['user_id'])) {
    header('Location: dashboard.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>EV ChargeFind - Electric Vehicle Charging Station Finder</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <!-- Hero Section -->
    <section class="hero-section">
        <div class="hero-overlay"></div>
        <div class="container position-relative">
            <nav class="navbar navbar-expand-lg navbar-dark pt-4">
                <a class="navbar-brand fs-3 fw-bold" href="#">
                    <i class="bi bi-ev-station"></i> EV ChargeFind
                </a>
                <div class="ms-auto">
                    <a href="login.php" class="btn btn-outline-light me-2">Login</a>
                    <a href="register.php" class="btn btn-success">Register</a>
                </div>
            </nav>

            <div class="row min-vh-100 align-items-center">
                <div class="col-lg-7">
                    <h1 class="display-3 fw-bold text-white mb-4">
                        Find & Book <span class="text-success">EV Charging</span> Stations Near You
                    </h1>
                    <p class="lead text-light mb-4 opacity-75">
                        Locate the nearest electric vehicle charging stations on an interactive map, 
                        check real-time availability, and book your charging slot instantly.
                    </p>
                    <div class="d-flex gap-3 mb-5">
                        <a href="register.php" class="btn btn-success btn-lg px-4">
                            <i class="bi bi-person-plus"></i> Get Started
                        </a>
                        <a href="login.php" class="btn btn-outline-light btn-lg px-4">
                            <i class="bi bi-box-arrow-in-right"></i> Sign In
                        </a>
                    </div>

                    <!-- Feature Cards -->
                    <div class="row g-3 mt-3">
                        <div class="col-md-4">
                            <div class="feature-card">
                                <i class="bi bi-geo-alt-fill text-success fs-2"></i>
                                <h6 class="mt-2">Find Stations</h6>
                                <small class="text-muted">Locate nearby charging stations on live map</small>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="feature-card">
                                <i class="bi bi-calendar-check-fill text-success fs-2"></i>
                                <h6 class="mt-2">Book Slots</h6>
                                <small class="text-muted">Reserve your charging time slot instantly</small>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="feature-card">
                                <i class="bi bi-lightning-charge-fill text-success fs-2"></i>
                                <h6 class="mt-2">Charge Up</h6>
                                <small class="text-muted">Arrive and charge without any waiting</small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
