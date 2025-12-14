<?php
session_start();
include('../config/db.php');

if (!isset($_SESSION['student_id'])) {
    header("Location: login.php");
    exit();
}

$student_id = $_SESSION['student_id'];

/* Fetch current fee details */
$fee_query = mysqli_query($conn, "SELECT * FROM fees WHERE student_id='$student_id'");
$fee = mysqli_fetch_assoc($fee_query);

if (!$fee) {
    $error = "Fee details not found. Contact admin.";
}

if (isset($_POST['pay'])) {
    $amount = intval($_POST['amount']);

    if ($amount <= 0 || $amount > $fee['remaining']) {
        $error = "Invalid payment amount.";
    } else {
        $new_paid = $fee['paid'] + $amount;
        $new_remaining = $fee['total_fees'] - $new_paid;

        mysqli_query($conn, "
            UPDATE fees 
            SET paid='$new_paid', remaining='$new_remaining'
            WHERE student_id='$student_id'
        ");

        $success = "Payment of ₹$amount successful!";
        // Refresh fee data
        $fee['paid'] = $new_paid;
        $fee['remaining'] = $new_remaining;
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Pay Fees</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container mt-4">

    <h4>Hello, <?= $_SESSION['name'] ?></h4>
    <h5>Fee Payment</h5>

    <?php if(isset($error)) echo "<div class='alert alert-danger'>$error</div>"; ?>
    <?php if(isset($success)) echo "<div class='alert alert-success'>$success</div>"; ?>

    <?php if($fee) { ?>
    <div class="card mb-3">
        <div class="card-body">
            <p><strong>Total Fees:</strong> ₹<?= $fee['total_fees'] ?></p>
            <p><strong>Paid:</strong> ₹<?= $fee['paid'] ?></p>
            <p><strong>Remaining:</strong> ₹<?= $fee['remaining'] ?></p>
        </div>
    </div>

    <form method="POST">
        <input type="number" name="amount" class="form-control mb-2" 
               placeholder="Enter amount to pay" max="<?= $fee['remaining'] ?>" required>
        <button type="submit" name="pay" class="btn btn-success w-100">Pay Fees</button>
    </form>
    <?php } ?>

    <a href="dashboard.php" class="btn btn-secondary mt-3">Back to Dashboard</a>

</div>
</body>
</html>
