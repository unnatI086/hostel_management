<?php
session_start();
include('../config/db.php');

if (!isset($_SESSION['student_id'])) {
    header("Location: login.php");
    exit();
}

$student_id = $_SESSION['student_id'];

/* Fetch room details */
$room = mysqli_query($conn, "
    SELECT r.room_number, r.fees, ra.allotment_date
    FROM room_allotment ra
    JOIN rooms r ON ra.room_id = r.room_id
    WHERE ra.student_id = '$student_id'
");

/* Fetch fee details */
$fees = mysqli_query($conn, "
    SELECT * FROM fees WHERE student_id='$student_id'
");
$fee = mysqli_fetch_assoc($fees);
?>

<!DOCTYPE html>
<html>
<head>
<title>Student Dashboard</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<nav class="navbar navbar-dark bg-primary">
    <div class="container-fluid">
        <span class="navbar-brand">Student Dashboard</span>
        <a href="../logout.php" class="btn btn-light btn-sm">Logout</a>
    </div>
</nav>

<div class="container mt-4">

    <h4>Welcome, <?= $_SESSION['name'] ?> 👋</h4>

    <!-- Room Details -->
    <div class="card mt-3 shadow">
        <div class="card-header bg-success text-white">
            Room Details
        </div>
        <div class="card-body">
            <?php if (mysqli_num_rows($room) > 0) {
                $r = mysqli_fetch_assoc($room); ?>
                <p><strong>Room Number:</strong> <?= $r['room_number']; ?></p>
                <p><strong>Allotment Date:</strong> <?= $r['allotment_date']; ?></p>
                <p><strong>Room Fees:</strong> ₹<?= $r['fees']; ?></p>
            <?php } else { ?>
                <p class="text-danger">Room not allotted yet.</p>
            <?php } ?>
        </div>
    </div>

    <!-- Fee Details -->
    <div class="card mt-3 shadow">
        <div class="card-header bg-warning">
            Fee Details
        </div>
        <div class="card-body">
            <?php if ($fee) { ?>
                <p><strong>Total Fees:</strong> ₹<?= $fee['total_fees']; ?></p>
                <p><strong>Paid:</strong> ₹<?= $fee['paid']; ?></p>
                <p><strong>Remaining:</strong> ₹<?= $fee['remaining']; ?></p>
                <?php if($fee['remaining'] > 0) { ?>
                    <a href="pay_fees.php" class="btn btn-primary mt-2">Pay Fees</a>
                <?php } else { ?>
                    <span class="text-success">Fees Completed ✅</span>
                <?php } ?>
            <?php } else { ?>
                <p class="text-danger">Fee details not updated yet.</p>
            <?php } ?>
        </div>
    </div>

</div>

</body>
</html>
