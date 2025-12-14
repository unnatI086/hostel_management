<?php
session_start();
if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Admin Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<!-- Navbar -->
<nav class="navbar navbar-dark bg-dark">
    <div class="container-fluid">
        <span class="navbar-brand">Admin Panel</span>
        <a href="../logout.php" class="btn btn-danger btn-sm">Logout</a>
    </div>
</nav>

<div class="container mt-4">
    <h4>Welcome, <?= $_SESSION['admin'] ?> 👋</h4>
    <div class="row g-3 mt-3">

        <!-- Add Rooms -->
        <div class="col-md-3">
            <div class="card shadow text-center">
                <div class="card-body">
                    <h5>Add Rooms</h5>
                    <a href="add_room.php" class="btn btn-primary btn-sm">Open</a>
                </div>
            </div>
        </div>

        <!-- View Rooms -->
        <div class="col-md-3">
            <div class="card shadow text-center">
                <div class="card-body">
                    <h5>View Rooms</h5>
                    <a href="view_rooms.php" class="btn btn-secondary btn-sm">Open</a>
                </div>
            </div>
        </div>

        <!-- Allot Rooms -->
        <div class="col-md-3">
            <div class="card shadow text-center">
                <div class="card-body">
                    <h5>Allot Rooms</h5>
                    <a href="allot_room.php" class="btn btn-success btn-sm">Open</a>
                </div>
            </div>
        </div>

        <!-- Manage Fees -->
        <div class="col-md-3">
            <div class="card shadow text-center">
                <div class="card-body">
                    <h5>Manage Fees</h5>
                    <a href="manage_fees.php" class="btn btn-info btn-sm">Open</a>
                </div>
            </div>
        </div>

        <!-- View Students -->
        <div class="col-md-3">
            <div class="card shadow text-center mt-3">
                <div class="card-body">
                    <h5>View Students</h5>
                    <a href="view_students.php" class="btn btn-warning btn-sm">Open</a>
                </div>
            </div>
        </div>

        <!-- Fee Report -->
        <div class="col-md-3">
            <div class="card shadow text-center mt-3">
                <div class="card-body">
                    <h5>Fee Report</h5>
                    <a href="fee_report.php" class="btn btn-secondary btn-sm">Open</a>
                </div>
            </div>
        </div>

    </div>
</div>

</body>
</html>
