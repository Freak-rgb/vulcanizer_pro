<?php 
include 'auth.php'; 
include 'db.php'; 

// Query 1: Total Revenue Today
$today_query = mysqli_query($conn, "SELECT SUM(TotalAmount) as daily_total FROM Transaction WHERE DATE(TransactionDate) = CURDATE()");
$today_data = mysqli_fetch_assoc($today_query);
$daily_revenue = $today_data['daily_total'] ?? 0;

// Query 2: Most Popular Service
$pop_query = mysqli_query($conn, "SELECT s.ServiceName, COUNT(t.TransactionID) as count 
                                  FROM Transaction t 
                                  JOIN Service s ON t.TotalAmount = s.Price 
                                  GROUP BY s.ServiceName 
                                  ORDER BY count DESC LIMIT 1");
$pop_data = mysqli_fetch_assoc($pop_query);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Business Reports</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <?php include 'navbar.php'; ?>
    <div class="container mt-4">
        <h2>Business Summary</h2>
        <div class="row mt-4">
            <div class="col-md-6">
                <div class="card bg-primary text-white shadow">
                    <div class="card-body text-center">
                        <h4>Today's Total Revenue</h4>
                        <h1 class="display-4">GHS <?php echo number_format($daily_revenue, 2); ?></h1>
                    </div>
                </div>
            </div>
            <div class="col-md-6">
                <div class="card bg-success text-white shadow">
                    <div class="card-body text-center">
                        <h4>Most Requested Service</h4>
                        <h1><?php echo $pop_data['ServiceName'] ?? 'No data yet'; ?></h1>
                        <p><?php echo $pop_data['count'] ?? 0; ?> jobs completed</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>