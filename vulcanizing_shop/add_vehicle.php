<?php 
include 'auth.php'; 
include 'db.php'; 

if(isset($_POST['save_vehicle'])) {
    $plate = mysqli_real_escape_string($conn, $_POST['plate']);
    $model = mysqli_real_escape_string($conn, $_POST['model']);
    $cust_id = $_POST['customer_id'];
    
    $query = "INSERT INTO Vehicle (PlateNumber, Model, CustomerID) VALUES ('$plate', '$model', '$cust_id')";
    if(mysqli_query($conn, $query)) {
        $success = "Vehicle linked to customer!";
    } else {
        $error = "Error: " . mysqli_error($conn);
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Add Vehicle</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <?php include 'navbar.php'; ?>
    <div class="container mt-4">
        <div class="card shadow-sm p-4">
            <h2>Register Vehicle</h2>
            <?php if(isset($success)) echo "<div class='alert alert-success'>$success</div>"; ?>
            <form method="POST">
                <input type="text" name="plate" class="form-control mb-2" placeholder="Plate Number (e.g. GW-202-24)" required>
                <input type="text" name="model" class="form-control mb-2" placeholder="Vehicle Model (e.g. Toyota Vitz)" required>
                
                <label class="form-label mt-2">Assign to Owner:</label>
                <select name="customer_id" class="form-control mb-3" required>
                    <option value="">-- Select Customer --</option>
                    <?php
                    $res = mysqli_query($conn, "SELECT * FROM Customer");
                    while($row = mysqli_fetch_assoc($res)) {
                        echo "<option value='{$row['CustomerID']}'>{$row['FullName']} ({$row['PhoneNumber']})</option>";
                    }
                    ?>
                </select>
                <button type="submit" name="save_vehicle" class="btn btn-success">Link Vehicle</button>
            </form>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script
</body>
</html>