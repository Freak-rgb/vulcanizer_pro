<?php 
include 'db.php'; 

if(isset($_POST['save_service'])) {
    $name = $_POST['s_name'];
    $price = $_POST['s_price'];
    
    $query = "INSERT INTO Service (ServiceName, Price) VALUES ('$name', '$price')";
    mysqli_query($conn, $query);
    header("Location: add_service.php?status=success");
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Manage Services</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container mt-5">
    <?php include 'navbar.php'?>
    <h2>Add New Service</h2>
    <form method="POST">
        <input type="text" name="s_name" class="form-control mb-2" placeholder="Service Name (e.g. Tire Patching)" required>
        <input type="number" step="0.01" name="s_price" class="form-control mb-2" placeholder="Price (GHS)" required>
        <button type="submit" name="save_service" class="btn btn-success">Add Service</button>
    </form>

    <hr>
    <h3>Current Services</h3>
    <table class="table">
        <tr><th>Service</th><th>Price</th></tr>
        <?php
        $result = mysqli_query($conn, "SELECT * FROM Service");
        while($row = mysqli_fetch_assoc($result)) {
            echo "<tr><td>{$row['ServiceName']}</td><td>GHS {$row['Price']}</td></tr>";
        }
        ?>
    </table>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>