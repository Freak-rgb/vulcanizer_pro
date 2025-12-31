<?php include 'auth.php'; include 'db.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Dashboard | Vulcanizer Pro</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        .stat-card { transition: transform 0.3s; border: none; border-radius: 15px; }
        .stat-card:hover { transform: translateY(-10px); cursor: pointer; }
        .icon-box { font-size: 3rem; opacity: 0.3; position: absolute; right: 20px; bottom: 20px; }
    </style>
</head>
<body class="bg-light">

<?php include 'navbar.php'; ?>

<div class="container mt-4">
    <div class="row mb-4">
        <div class="col">
            <h2 class="fw-bold">Shop Overview</h2>
            <p class="text-muted">Welcome back, <strong><?php echo $_SESSION['username']; ?></strong></p>
        </div>
    </div>

    <div class="row g-4">
        <div class="col-md-4">
            <div class="card stat-card bg-primary text-white p-3 shadow" onclick="location.href='record_service.php'">
                <div class="card-body">
                    <h5 class="card-title">Record Job</h5>
                    <p>Log a new tire service</p>
                    <i class="fas fa-tools icon-box"></i>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card stat-card bg-success text-white p-3 shadow" onclick="location.href='inventory.php'">
                <div class="card-body">
                    <h5 class="card-title">Inventory</h5>
                    <p>Check patches & valves</p>
                    <i class="fas fa-boxes-stacked icon-box"></i>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card stat-card bg-warning text-dark p-3 shadow" onclick="location.href='reports.php'">
                <div class="card-body">
                    <h5 class="card-title">Revenue</h5>
                    <p>View daily earnings</p>
                    <i class="fas fa-chart-line icon-box"></i>
                </div>
            </div>
        </div>
    </div>

    <div class="row mt-5">
        <div class="col-12">
            <div class="card shadow-sm border-0" style="border-radius: 15px;">
                <div class="card-body">
                    <h5 class="fw-bold mb-3">Recent Transactions</h5>
                    <table class="table table-hover">
                        <thead class="table-light">
                            <tr>
                                <th>Plate Number</th>
                                <th>Amount</th>
                                <th>Time</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $recent = mysqli_query($conn, "SELECT * FROM Transaction ORDER BY TransactionDate DESC LIMIT 5");
                            while($row = mysqli_fetch_assoc($recent)) {
                                echo "<tr>
                                        <td>{$row['PlateNumber']}</td>
                                        <td>GHS " . number_format($row['TotalAmount'], 2) . "</td>
                                        <td>" . date('h:i A', strtotime($row['TransactionDate'])) . "</td>
                                        <td><span class='badge bg-info text-dark'>Completed</span></td>
                                      </tr>";
                            }
                            ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>