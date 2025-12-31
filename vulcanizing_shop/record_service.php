<?php 
include 'auth.php'; 
include 'db.php'; 

if(isset($_POST['complete_job'])) {
    $plate = mysqli_real_escape_string($conn, $_POST['plate_number']);
    $services = $_POST['services']; // Array of service IDs
    $quantities = $_POST['quantities']; // Array of quantities
    
    // 1. Calculate Grand Total and Insert Transaction Header
    $grand_total = 0;
    foreach($services as $key => $s_id) {
        $q = mysqli_query($conn, "SELECT Price FROM Service WHERE ServiceID = '$s_id'");
        $s_row = mysqli_fetch_assoc($q);
        $grand_total += ($s_row['Price'] * $quantities[$key]);
    }

    $header_query = "INSERT INTO Transaction (PlateNumber, TotalAmount) VALUES ('$plate', '$grand_total')";
    if(mysqli_query($conn, $header_query)) {
        $t_id = mysqli_insert_id($conn);

        // 2. Insert each service into Transaction_Details
        foreach($services as $key => $s_id) {
            $qty = $quantities[$key];
            $q = mysqli_query($conn, "SELECT Price FROM Service WHERE ServiceID = '$s_id'");
            $s_row = mysqli_fetch_assoc($q);
            $subtotal = $s_row['Price'] * $qty;

            mysqli_query($conn, "INSERT INTO Transaction_Details (TransactionID, ServiceID, Quantity, Subtotal) 
                                 VALUES ('$t_id', '$s_id', '$qty', '$subtotal')");
        }
        header("Location: view_receipt.php?id=$t_id");
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Record Multi-Service</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <?php include 'navbar.php'; ?>
    <div class="container mt-4">
        <form method="POST" class="card p-4 shadow">
            <h3>New Transaction</h3>
            <div class="mb-3">
                <label>Vehicle Plate Number</label>
                <select name="plate_number" class="form-select" required>
                    <?php
                    $v_res = mysqli_query($conn, "SELECT PlateNumber FROM Vehicle");
                    while($v = mysqli_fetch_assoc($v_res)) echo "<option>{$v['PlateNumber']}</option>";
                    ?>
                </select>
            </div>

            <div id="service-list">
                <div class="row g-2 mb-2 service-row">
                    <div class="col-md-7">
                        <select name="services[]" class="form-select" required>
                            <?php
                            $s_res = mysqli_query($conn, "SELECT * FROM Service");
                            while($s = mysqli_fetch_assoc($s_res)) 
                                echo "<option value='{$s['ServiceID']}'>{$s['ServiceName']} (GHS {$s['Price']})</option>";
                            ?>
                        </select>
                    </div>
                    <div class="col-md-3">
                        <input type="number" name="quantities[]" class="form-control" value="1" min="1">
                    </div>
                </div>
            </div>
            
            <button type="button" class="btn btn-outline-secondary btn-sm mb-3" onclick="addService()">+ Add Another Service</button>
            <button type="submit" name="complete_job" class="btn btn-primary w-100">Complete & Print Receipt</button>
        </form>
    </div>

    <script>
    function addService() {
        const row = document.querySelector('.service-row').cloneNode(true);
        document.getElementById('service-list').appendChild(row);
    }
    </script>
</body>
</html>