<?php
session_start();
include('../config/db.php');
if (!isset($_SESSION['admin_id'])) header("Location: login.php");

$students = mysqli_query($conn, "SELECT * FROM students ORDER BY student_id ASC");
$rooms = mysqli_query($conn, "SELECT * FROM rooms WHERE capacity > occupied ORDER BY room_number ASC");

if (isset($_POST['allot'])) {
    $student_id = $_POST['student_id'];
    $room_id = $_POST['room_id'];
    $date = date('Y-m-d');

    // Check if student already allotted
    $check = mysqli_query($conn, "SELECT * FROM room_allotment WHERE student_id='$student_id'");
    if (mysqli_num_rows($check) > 0) {
        $error = "Student already has a room allotted!";
    } else {
        mysqli_query($conn, "INSERT INTO room_allotment (student_id, room_id, allotment_date) VALUES ('$student_id','$room_id','$date')");
        mysqli_query($conn, "UPDATE rooms SET occupied = occupied + 1 WHERE room_id='$room_id'");

        // Initialize fees table
        $room = mysqli_query($conn, "SELECT fees FROM rooms WHERE room_id='$room_id'");
        $f = mysqli_fetch_assoc($room);
        mysqli_query($conn, "INSERT INTO fees (student_id, total_fees, paid, remaining) VALUES ('$student_id','".$f['fees']."',0,'".$f['fees']."')");

        $success = "Room allotted successfully!";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Allot Room</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container mt-4">
    <a href="dashboard.php" class="btn btn-secondary mb-3">Back to Dashboard</a>
    <div class="card shadow">
        <div class="card-header bg-success text-white">Allot Room</div>
        <div class="card-body">
            <?php if(isset($error)) echo "<div class='alert alert-danger'>$error</div>"; ?>
            <?php if(isset($success)) echo "<div class='alert alert-success'>$success</div>"; ?>
            <form method="POST">
                <select name="student_id" class="form-control mb-3" required>
                    <option value="">Select Student</option>
                    <?php while($s = mysqli_fetch_assoc($students)) { ?>
                    <option value="<?= $s['student_id']; ?>"><?= $s['name']; ?> (<?= $s['email']; ?>)</option>
                    <?php } ?>
                </select>

                <select name="room_id" class="form-control mb-3" required>
                    <option value="">Select Room</option>
                    <?php while($r = mysqli_fetch_assoc($rooms)) { ?>
                    <option value="<?= $r['room_id']; ?>"><?= $r['room_number']; ?> (Available: <?= $r['capacity'] - $r['occupied']; ?>)</option>
                    <?php } ?>
                </select>

                <button type="submit" name="allot" class="btn btn-success w-100">Allot Room</button>
            </form>
        </div>
    </div>
</div>
</body>
</html>
