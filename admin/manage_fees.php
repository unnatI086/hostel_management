<?php
session_start();
include('../config/db.php');
if (!isset($_SESSION['admin_id'])) header("Location: login.php");

$students = mysqli_query($conn, "
SELECT s.student_id, s.name, f.total_fees, f.paid, f.remaining
FROM students s
LEFT JOIN fees f ON s.student_id = f.student_id
ORDER BY s.student_id ASC
");

if(isset($_POST['update'])) {
    $student_id = $_POST['student_id'];
    $total = $_POST['total'];
    $paid = $_POST['paid'];
    $remaining = $total - $paid;

    mysqli_query($conn, "
        UPDATE fees SET total_fees='$total', paid='$paid', remaining='$remaining' WHERE student_id='$student_id'
    ");

    $success = "Fee updated successfully!";
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Manage Fees</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container mt-4">
    <a href="dashboard.php" class="btn btn-secondary mb-3">Back to Dashboard</a>
    <div class="card shadow">
        <div class="card-header bg-info text-white">Manage Fees</div>
        <div class="card-body">
            <?php if(isset($success)) echo "<div class='alert alert-success'>$success</div>"; ?>
            <table class="table table-bordered table-striped">
                <thead class="table-dark">
                    <tr>
                        <th>Name</th>
                        <th>Total Fees</th>
                        <th>Paid</th>
                        <th>Remaining</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while($s = mysqli_fetch_assoc($students)) { ?>
                    <tr>
                        <form method="POST">
                            <td><?= $s['name']; ?></td>
                            <td><input type="number" name="total" value="<?= $s['total_fees'] ?? 0 ?>" class="form-control" required></td>
                            <td><input type="number" name="paid" value="<?= $s['paid'] ?? 0 ?>" class="form-control" required></td>
                            <td><?= $s['remaining'] ?? 0 ?></td>
                            <td>
                                <input type="hidden" name="student_id" value="<?= $s['student_id'] ?>">
                                <button type="submit" name="update" class="btn btn-success btn-sm">Update</button>
                            </td>
                        </form>
                    </tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
</body>
</html>
