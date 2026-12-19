<?php
// register.php — public customer registration
include 'auth.php';
include 'config.php';

$message = "";

if (isset($_POST['register'])) {
    $username = trim($_POST['username']);
    $password = $_POST['password'];
    $confirm  = $_POST['confirm'];

    if ($username === '') {
        $message = "<div class='alert alert-danger'>Username is required.</div>";
    } elseif (strlen($password) < 6) {
        $message = "<div class='alert alert-danger'>Password must be at least 6 characters.</div>";
    } elseif ($password !== $confirm) {
        $message = "<div class='alert alert-danger'>Passwords do not match.</div>";
    } else {
        $hash = password_hash($password, PASSWORD_DEFAULT);
        $stmt = mysqli_prepare($conn,
            "INSERT INTO users (username, password, role) VALUES (?, ?, 'customer')");
        mysqli_stmt_bind_param($stmt, "ss", $username, $hash);
        try {
            mysqli_stmt_execute($stmt);
            $message = "<div class='alert alert-success'>Registration successful. <a href='login.php'>Login here</a>.</div>";
        } catch (mysqli_sql_exception $e) {
            // Error 1062 = duplicate value in a UNIQUE column (username)
            $message = "<div class='alert alert-danger'>Username is already taken.</div>";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register — Kopipiro</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

    <div class="container">
        <div class="row justify-content-center" style="margin-top: 12vh;">
            <div class="col-md-4">
                <?= $message ?>
                <div class="card shadow-sm">
                    <div class="card-header bg-warning text-dark text-center">
                        <h5 class="mb-0">Create Customer Account</h5>
                    </div>
                    <div class="card-body">
                        <form method="POST" action="">
                            <div class="mb-3">
                                <label for="username" class="form-label">Username</label>
                                <input type="text" class="form-control" id="username" name="username" required autofocus>
                            </div>
                            <div class="mb-3">
                                <label for="password" class="form-label">Password</label>
                                <input type="password" class="form-control" id="password" name="password" minlength="6" required>
                            </div>
                            <div class="mb-4">
                                <label for="confirm" class="form-label">Confirm Password</label>
                                <input type="password" class="form-control" id="confirm" name="confirm" minlength="6" required>
                            </div>
                            <div class="d-grid">
                                <button type="submit" name="register" class="btn btn-warning">Register</button>
                                <a href="login.php" class="btn btn-link mt-2">Already have an account? Login</a>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

</body>
</html>