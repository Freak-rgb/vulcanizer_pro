<?php 
include 'auth.php'; 
include 'db.php'; 
$t_id = $_GET['id'];

// Get Transaction & Customer Info
$main_q = mysqli_query($conn, "SELECT t.*, v.Model, c.FullName FROM Transaction t 
                               JOIN Vehicle v ON t.PlateNumber = v.PlateNumber 
                               JOIN Customer c ON v.CustomerID = c.CustomerID 
                               WHERE t.TransactionID = '$t_id'");
$main = mysqli_fetch_assoc($main_q);

// Get All Items for this Receipt
$items_q = mysqli_query($conn, "SELECT d.*, s.ServiceName FROM Transaction_Details d 
                                JOIN Service s ON d.ServiceID = s.ServiceID 
                                WHERE d.TransactionID = '$t_id'");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Receipt #<?php echo $t_id; ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        @media print { .no-print { display: none; } }
        .receipt-box { border: 2px solid #eee; padding: 30px; border-radius: 10px; background: white; }
    </style>
</head>
<body class="bg-light p-5">
    <div class="container receipt-box shadow">
        <div class="text-center mb-4">
            <h2>VULCANIZING SHOP</h2>
            <p>Quality Service for Every Tire</p>
        </div>
        
        <div class="row mb-4">
            <div class="col-6">
                <strong>Customer:</strong> <?php echo $main['FullName']; ?><br>
                <strong>Vehicle:</strong> <?php echo $main['PlateNumber']; ?> (<?php echo $main['Model']; ?>)
            </div>
            <div class="col-6 text-end">
                <strong>Receipt #:</strong> <?php echo $t_id; ?><br>
                <strong>Date:</strong> <?php echo date('d M Y, h:i A', strtotime($main['TransactionDate'])); ?>
            </div>
        </div>

        <table class="table table-bordered">
            <thead class="table-dark">
                <tr>
                    <th>Service Description</th>
                    <th class="text-center">Qty</th>
                    <th class="text-end">Subtotal</th>
                </tr>
            </thead>
            <tbody>
                <?php while($item = mysqli_fetch_assoc($items_q)): ?>
                <tr>
                    <td><?php echo $item['ServiceName']; ?></td>
                    <td class="text-center"><?php echo $item['Quantity']; ?></td>
                    <td class="text-end">GHS <?php echo number_format($item['Subtotal'], 2); ?></td>
                </tr>
                <?php endwhile; ?>
            </tbody>
            <tfoot>
                <tr>
                    <th colspan="2" class="text-end">GRAND TOTAL</th>
                    <th class="text-end">GHS <?php echo number_format($main['TotalAmount'], 2); ?></th>
                </tr>
            </tfoot>
        </table>

        <div class="text-center mt-4 no-print">
            <button onclick="window.print()" class="btn btn-success px-5">Print Receipt</button>
            <a href="index.php" class="btn btn-link">Back to Dashboard</a>
        </div>
    </div>
</body>
</html>