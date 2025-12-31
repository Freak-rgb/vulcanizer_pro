<?php 
include 'auth.php'; 
include 'db.php'; 

if(isset($_POST['save_customer'])) {
    $name = mysqli_real_escape_string($conn, $_POST['c_name']);
    $phone = mysqli_real_escape_string($conn, $_POST['c_phone']);
    
    $query = "INSERT INTO Customer (FullName, PhoneNumber) VALUES ('$name', '$phone')";
    if(mysqli_query($conn, $query)) {
        $success = "Customer registered successfully!";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Add Customer</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <?php include 'navbar.php'; ?>
    <div class="container mt-4">
        <div class="card shadow-sm p-4">
            <h2>Register New Customer</h2>
            <?php if(isset($success)) echo "<div class='alert alert-success'>$success</div>"; ?>
            <form method="POST">
                <input type="text" name="c_name" class="form-control mb-2" placeholder="Full Name" required>
                <input type="text" name="c_phone" class="form-control mb-2" placeholder="Phone Number" required>
                <button type="submit" name="save_customer" class="btn btn-primary">Save Customer</button>
            </form>
        </div>
    </div>
     <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>