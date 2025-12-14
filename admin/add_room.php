<?php
session_start();
include('../config/db.php');

if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit();
}

if (isset($_POST['add_room'])) {
    $room_number = $_POST['room_number'];
    $capacity = $_POST['capacity'];
    $fees = $_POST['fees'];

    $check = mysqli_query($conn, "SELECT * FROM rooms WHERE room_number='$room_number'");
    if (mysqli_num_rows($check) > 0) {
        $error = "Room already exists!";
    } else {
        mysqli_query($conn, "INSERT INTO rooms (room_number, capacity, fees) VALUES ('$room_number','$capacity','$fees')");
        $success = "Room added successfully!";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Add Room</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container mt-4">
    <a href="dashboard.php" class="btn btn-secondary mb-3">Back to Dashboard</a>
    <div class="card shadow">
        <div class="card-header bg-primary text-white">Add New Room</div>
        <div class="card-body">
            <?php if(isset($error)) echo "<div class='alert alert-danger'>$error</div>"; ?>
            <?php if(isset($success)) echo "<div class='alert alert-success'>$success</div>"; ?>
            <form method="POST">
                <input type="text" name="room_number" class="form-control mb-3" placeholder="Room Number" required>
                <input type="number" name="capacity" class="form-control mb-3" placeholder="Capacity" required>
                <input type="number" name="fees" class="form-control mb-3" placeholder="Fees" required>
                <button type="submit" name="add_room" class="btn btn-primary w-100">Add Room</button>
            </form>
        </div>
    </div>
</div>
</body>
</html>
