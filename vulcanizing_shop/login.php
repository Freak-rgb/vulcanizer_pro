<?php
include 'db.php'; // Ensure your database connection is correct
session_start();

// If user is already logged in, redirect them to the dashboard
if (isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit();
}

$error = "";

if (isset($_POST['login'])) {
    // Sanitize input to prevent SQL Injection
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $password = $_POST['password'];

    // Search for the user
    $query = "SELECT * FROM Users WHERE Username = '$username'";
    $result = mysqli_query($conn, $query);

    if ($result && mysqli_num_rows($result) > 0) {
        $user_row = mysqli_fetch_assoc($result);
        
        // TEMPORARY DEBUGGING - REMOVE AFTER FIXING
        //echo "Typed Password: " . $password . "<br>";
        //echo password_hash($password, PASSWORD_DEFAULT) . "<br>";
        //echo "Database Hash: " . $user_row['Password'] . "<br>";

        // Verify the hashed password
        if (password_verify($password, $user_row['Password'])) {
            // Set Session variables
            $_SESSION['user_id'] = $user_row['UserID'];
            $_SESSION['username'] = $user_row['Username'];
            $_SESSION['role'] = $user_row['Role'];
            
            header("Location: index.php");
            exit();
        } else {
            $error = "Incorrect password. Please try again.";
        }
    } else {
        $error = "Username not found.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login | Vulcanizing Shop System</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background: #f4f7f6;
            height: 100vh;
            display: flex;
            align-items: center;
        }
        .login-card {
            border: none;
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
        }
        .btn-primary {
            background-color: #007bff;
            border: none;
            padding: 10px;
        }
    </style>
</head>
<body>

<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-4">
            <div class="card login-card p-4">
                <div class="text-center mb-4">
                    <h3 class="fw-bold">Vulcanizer Pro</h3>
                    <p class="text-muted">Enter your credentials to manage the shop</p>
                </div>

                <?php if ($error): ?>
                    <div class="alert alert-danger text-center py-2" style="font-size: 0.9rem;">
                        <?php echo $error; ?>
                    </div>
                <?php endif; ?>

                <form action="login.php" method="POST">
                    <div class="mb-3">
                        <label class="form-label">Username</label>
                        <input type="text" name="username" class="form-control" placeholder="e.g. admin" required>
                    </div>
                    <div class="mb-4">
                        <label class="form-label">Password</label>
                        <input type="password" name="password" class="form-control" placeholder="••••••••" required>
                    </div>
                    <button type="submit" name="login" class="btn btn-primary w-100 fw-bold">Login to System</button>
                </form>
                
                <div class="text-center mt-4">
                    <small class="text-muted">Powered by Otoo Anneh Yaw Sylvester &copy; 2025</small>
                </div>
            </div>
        </div>
    </div>
</div>

</body>
</html>