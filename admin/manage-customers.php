<?php
session_start();
if (!isset($_SESSION['admin_id'])) { header('Location: index.php'); exit; }
require_once '../config/database.php';
$customers = $pdo->query("SELECT c.*, (SELECT COUNT(*) FROM orders WHERE customer_id = c.id) as order_count, (SELECT COALESCE(SUM(total), 0) FROM orders WHERE customer_id = c.id AND order_status = 'delivered') as total_spent FROM customers c ORDER BY c.created_at DESC")->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Customers - Spice Garden</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
<div class="d-flex">
    <?php include 'sidebar.php'; ?>
    <div class="main-content flex-grow-1 p-4">
        <h3 class="fw-bold mb-4">Manage Customers</h3>
        <div class="card border-0 shadow-sm">
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover align-middle">
                        <thead class="table-dark">
                            <tr><th>ID</th><th>Name</th><th>Mobile</th><th>Email</th><th>City</th><th>Orders</th><th>Total Spent</th><th>Joined</th></tr>
                        </thead>
                        <tbody>
                            <?php foreach ($customers as $c): ?>
                            <tr>
                                <td><?php echo $c['id']; ?></td>
                                <td><strong><?php echo htmlspecialchars($c['name']); ?></strong></td>
                                <td><?php echo $c['mobile']; ?></td>
                                <td><small><?php echo $c['email']; ?></small></td>
                                <td><?php echo $c['city'] ?? '-'; ?></td>
                                <td><span class="badge bg-info"><?php echo $c['order_count']; ?></span></td>
                                <td class="fw-bold text-warning">₹<?php echo number_format($c['total_spent'], 0); ?></td>
                                <td><small><?php echo date('d M Y', strtotime($c['created_at'])); ?></small></td>
                            </tr>
                            <?php endforeach; ?>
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
