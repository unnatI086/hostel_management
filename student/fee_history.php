<?php
session_start();
include('../config/db.php');

if (!isset($_SESSION['student_id'])) {
    header("Location: login.php");
    exit();
}

$student_id = $_SESSION['student_id'];

/* Fetch all payments */
$payments = mysqli_query($conn, "
    SELECT * FROM fee_payments
    WHERE student_id='$student_id'
    ORDER BY payment_date DESC
");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Fee Payment History</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<div class="container mt-4">
    <h4>Payment History for <?= $_SESSION['name'] ?></h4>
    <a href="dashboard.php" class="btn btn-secondary btn-sm mb-3">Back to Dashboard</a>

    <div class="card shadow">
        <div class="card-body">
            <table class="table table-bordered table-striped">
                <thead class="table-dark">
                    <tr>
                        <th>#</th>
                        <th>Amount Paid (₹)</th>
                        <th>Payment Date</th>
                    </tr>
                </thead>
                <tbody>
                    <?php 
                    $i = 1;
                    if(mysqli_num_rows($payments) > 0) {
                        while($p = mysqli_fetch_assoc($payments)) { ?>
                        <tr>
                            <td><?= $i++; ?></td>
                            <td><?= $p['amount']; ?></td>
                            <td><?= $p['payment_date']; ?></td>
                        </tr>
                    <?php } 
                    } else { ?>
                        <tr>
                            <td colspan="3" class="text-center">No payments made yet</td>
                        </tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

</body>
</html>
