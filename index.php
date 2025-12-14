<!DOCTYPE html>
<html>
<head>
    <title>Hostel Management System</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<nav class="navbar navbar-dark bg-dark">
    <div class="container-fluid">
        <span class="navbar-brand">Hostel Management System</span>
    </div>
</nav>

<div class="container mt-5">
    <div class="row justify-content-center">

        <!-- Admin Panel -->
        <div class="col-md-4">
            <div class="card shadow text-center">
                <div class="card-header bg-dark text-white">
                    Admin Panel
                </div>
                <div class="card-body">
                    <p>Login as Hostel Administrator</p>
                    <a href="admin/login.php" class="btn btn-dark w-100 mb-2">Admin Login</a>
                    <a href="admin/register.php" class="btn btn-outline-dark w-100">Admin Register</a>
                </div>
            </div>
        </div>

        <!-- Student Panel -->
        <div class="col-md-4">
            <div class="card shadow text-center">
                <div class="card-header bg-primary text-white">
                    Student Panel
                </div>
                <div class="card-body">
                    <p>Login or Register as Student</p>
                    <a href="student/login.php" class="btn btn-primary w-100 mb-2">Student Login</a>
                    <a href="student/register.php" class="btn btn-outline-primary w-100">Student Register</a>
                </div>
            </div>
        </div>

    </div>

    <div class="text-center mt-4">
        <p class="text-muted">
            © <?= date("Y"); ?> Hostel Management System | PHP & Bootstrap
        </p>
    </div>
</div>

</body>
</html>

