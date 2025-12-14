<?php
session_start();
include('../config/db.php');

if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit();
}

/* Fetch all students and their room + fee details */
$query = "
SELECT s.student_id, s.name, s.email, s.mobile, s.gender, s.course,
       r.room_number, f.total_fees, f.paid, f.remaining
FROM students s
LEFT JOIN room_allotment ra ON s.student_id = ra.student_id
LEFT JOIN rooms r ON ra.room_id = r.room_id
LEFT JOIN fees f ON s.student_id = f.student_id
ORDER BY s.student_id ASC
";

$result = mysqli_query($conn, $query);
?>

<!DOCTYPE html>
<html>
<head>
    <title>View Students</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<nav class="navbar navbar-dark bg-dark">
    <div class="container-fluid">
        <span class="navbar-brand">All Students</span>
        <a href="dashboard.php" class="btn btn-light btn-sm">Back</a>
    </div>
</nav>

<div class="container mt-4">
    <div class="card shadow">
        <div class="card-body">
            <h4 class="mb-3">Student List</h4>
            <table class="table table-bordered table-striped">
                <thead class="table-dark">
                    <tr>
                        <th>ID</th>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Mobile</th>
                        <th>Gender</th>
                        <th>Course</th>
                        <th>Room No</th>
                        <th>Total Fees</th>
                        <th>Paid</th>
                        <th>Remaining</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while($row = mysqli_fetch_assoc($result)) { ?>
                    <tr>
                        <td><?= $row['student_id']; ?></td>
                        <td><?= $row['name']; ?></td>
                        <td><?= $row['email']; ?></td>
                        <td><?= $row['mobile']; ?></td>
                        <td><?= $row['gender']; ?></td>
                        <td><?= $row['course']; ?></td>
                        <td><?= $row['room_number'] ?? 'Not Allotted'; ?></td>
                        <td><?= $row['total_fees'] ?? '-'; ?></td>
                        <td><?= $row['paid'] ?? '-'; ?></td>
                        <td><?= $row['remaining'] ?? '-'; ?></td>
                    </tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

</body>
</html>
