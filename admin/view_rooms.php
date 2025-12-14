<?php
session_start();
include('../config/db.php');
if (!isset($_SESSION['admin_id'])) header("Location: login.php");

$rooms = mysqli_query($conn, "SELECT * FROM rooms ORDER BY room_id ASC");
?>

<!DOCTYPE html>
<html>
<head>
    <title>View Rooms</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container mt-4">
    <a href="dashboard.php" class="btn btn-secondary mb-3">Back to Dashboard</a>
    <div class="card shadow">
        <div class="card-header bg-info text-white">All Rooms</div>
        <div class="card-body">
            <table class="table table-bordered table-striped">
                <thead class="table-dark">
                    <tr>
                        <th>ID</th>
                        <th>Room Number</th>
                        <th>Capacity</th>
                        <th>Occupied</th>
                        <th>Fees</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while($r = mysqli_fetch_assoc($rooms)) { ?>
                    <tr>
                        <td><?= $r['room_id']; ?></td>
                        <td><?= $r['room_number']; ?></td>
                        <td><?= $r['capacity']; ?></td>
                        <td><?= $r['occupied']; ?></td>
                        <td>₹<?= $r['fees']; ?></td>
                    </tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
</body>
</html>
