<?php
include('../config/db.php');

if (isset($_POST['register'])) {

    $username = $_POST['username'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    // 🔴 CHECK QUERY
    $check = mysqli_query($conn,
        "SELECT * FROM admin WHERE username='$username'"
    );

    if (!$check) {
        die("Query Failed: " . mysqli_error($conn));
    }

    if (mysqli_num_rows($check) > 0) {
        $error = "Admin username already exists";
    } else {

        $insert = mysqli_query($conn,
            "INSERT INTO admin (username, password)
             VALUES ('$username', '$password')"
        );

        if (!$insert) {
            die("Insert Failed: " . mysqli_error($conn));
        }

        header("Location: login.php?registered=success");
        exit();
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Admin Registration</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-4">

            <div class="card shadow">
                <div class="card-header bg-dark text-white text-center">
                    <h4>Admin Registration</h4>
                </div>

                <div class="card-body">

                    <?php if (isset($error)) echo "<div class='alert alert-danger'>$error</div>"; ?>

                    <form method="POST">
                        <input type="text" name="username" class="form-control mb-3" placeholder="Admin Username" required>
                        <input type="password" name="password" class="form-control mb-3" placeholder="Password" required>
                        <button type="submit" name="register" class="btn btn-dark w-100">
                            Register
                        </button>
                    </form>

                </div>

                <div class="card-footer text-center">
                    <a href="login.php">Already Admin? Login</a>
                </div>

            </div>
        </div>
    </div>
</div>

</body>
</html>
