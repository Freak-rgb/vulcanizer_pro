<?php 
include 'db.php'; 
include 'auth.php';

if(isset($_POST['save_item'])) {
    $item = $_POST['i_name'];
    $stock = $_POST['i_stock'];
    
    $query = "INSERT INTO Inventory (ItemName, CurrentStock) VALUES ('$item', '$stock')";
    mysqli_query($conn, $query);
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Inventory Management</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container mt-5">
    <?php include 'navbar.php'?>
    <h2>Update Stock</h2>
    <form method="POST" class="mb-4">
        <input type="text" name="i_name" class="form-control mb-2" placeholder="Item Name (e.g. Small Patches)" required>
        <input type="number" name="i_stock" class="form-control mb-2" placeholder="Quantity in Stock" required>
        <button type="submit" name="save_item" class="btn btn-primary">Add to Inventory</button>
    </form>

    <table class="table table-striped">
        <thead>
            <tr><th>Item Name</th><th>Quantity Left</th><th>Status</th></tr>
        </thead>
        <tbody>
            <?php
            $res = mysqli_query($conn, "SELECT * FROM Inventory");
            while($item = mysqli_fetch_assoc($res)) {
                $status = ($item['CurrentStock'] <= $item['ReorderLevel']) ? "<span class='badge bg-danger'>Low Stock</span>" : "<span class='badge bg-success'>OK</span>";
                echo "<tr><td>{$item['ItemName']}</td><td>{$item['CurrentStock']}</td><td>$status</td></tr>";
            }
            ?>
        </tbody>
    </table>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>