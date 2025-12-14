<?php
include('../config/db.php');

if (isset($_POST['register'])) {

    $name     = $_POST['name'];
    $email    = $_POST['email'];
    $mobile   = $_POST['mobile'];
    $gender   = $_POST['gender'];
    $course   = $_POST['course'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    $query = "INSERT INTO students 
              (name, email, mobile, gender, course, password)
              VALUES 
              ('$name','$email','$mobile','$gender','$course','$password')";

    if (mysqli_query($conn, $query)) {
        // ✅ Redirect to login page
        header("Location: login.php?registered=success");
        exit();
    } else {
        $error = "Email already exists";
    }
}
?>


<!DOCTYPE html>
<html>
<head>
<title>Student Registration</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<div class="container mt-5">
    <div class="card shadow">
        <div class="card-header bg-primary text-white">
            <h4>Student Registration</h4>
        </div>
        <div class="card-body">

            <form method="POST">
                <input type="text" name="name" class="form-control mb-3" placeholder="Full Name" required>

                <input type="email" name="email" class="form-control mb-3" placeholder="Email" required>

                <input type="text" name="mobile" class="form-control mb-3" placeholder="Mobile Number" required>

                <select name="gender" class="form-control mb-3" required>
                    <option value="">Select Gender</option>
                    <option>Male</option>
                    <option>Female</option>
                </select>

                <input type="text" name="course" class="form-control mb-3" placeholder="Course" required>

                <input type="password" name="password" class="form-control mb-3" placeholder="Password" required>

                <button type="submit" name="register" class="btn btn-success w-100">
                    Register
                </button>
            </form>

        </div>
    </div>
</div>

</body>
</html>
