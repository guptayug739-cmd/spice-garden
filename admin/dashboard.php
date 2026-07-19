<?php
session_start();
if (!isset($_SESSION['admin_id'])) { header('Location: index.php'); exit; }
require_once '../config/database.php';

$today = date('Y-m-d');

$today_orders = $pdo->query("SELECT COUNT(*) FROM orders WHERE DATE(created_at) = '$today'")->fetchColumn();
$total_revenue = $pdo->query("SELECT COALESCE(SUM(total), 0) FROM orders WHERE order_status != 'cancelled'")->fetchColumn();
$pending_orders = $pdo->query("SELECT COUNT(*) FROM orders WHERE order_status = 'pending'")->fetchColumn();
$delivered_orders = $pdo->query("SELECT COUNT(*) FROM orders WHERE order_status = 'delivered'")->fetchColumn();
$active_customers = $pdo->query("SELECT COUNT(*) FROM customers")->fetchColumn();

$best_selling = $pdo->query("SELECT oi.item_name, SUM(oi.quantity) as qty FROM order_items oi JOIN orders o ON oi.order_id = o.id WHERE o.order_status = 'delivered' GROUP BY oi.item_name ORDER BY qty DESC LIMIT 1")->fetch();

$monthly_sales = $pdo->query("SELECT DATE_FORMAT(created_at, '%Y-%m') as month, SUM(total) as total FROM orders WHERE order_status = 'delivered' GROUP BY month ORDER BY month DESC LIMIT 12")->fetchAll();

$recent_orders = $pdo->query("SELECT * FROM orders ORDER BY created_at DESC LIMIT 5")->fetchAll();

$recent_reviews = $pdo->query("SELECT r.*, c.name FROM reviews r JOIN customers c ON r.customer_id = c.id ORDER BY r.created_at DESC LIMIT 5")->fetchAll();

$low_stock = $pdo->query("SELECT * FROM inventory WHERE quantity <= min_stock_level")->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - Spice Garden</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
<div class="d-flex">
    <?php include 'sidebar.php'; ?>
    <div class="main-content flex-grow-1">
        <div class="p-4">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h3 class="fw-bold">Dashboard</h3>
                <div>
                    <span class="text-muted"><?php echo date('d M Y, h:i A'); ?></span>
                    <a href="logout.php" class="btn btn-sm btn-outline-danger ms-2"><i class="bi bi-box-arrow-right"></i></a>
                </div>
            </div>

            <div class="row g-3 mb-4">
                <div class="col-md-3 col-6">
                    <div class="card border-0 shadow-sm bg-primary text-white">
                        <div class="card-body">
                            <div class="d-flex justify-content-between">
                                <div>
                                    <h6 class="fw-bold">Today's Orders</h6>
                                    <h2 class="fw-bold mb-0"><?php echo $today_orders; ?></h2>
                                </div>
                                <i class="fas fa-shopping-bag fs-1 opacity-50"></i>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-3 col-6">
                    <div class="card border-0 shadow-sm bg-success text-white">
                        <div class="card-body">
                            <div class="d-flex justify-content-between">
                                <div>
                                    <h6 class="fw-bold">Total Revenue</h6>
                                    <h2 class="fw-bold mb-0">₹<?php echo number_format($total_revenue, 0); ?></h2>
                                </div>
                                <i class="fas fa-rupee-sign fs-1 opacity-50"></i>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-3 col-6">
                    <div class="card border-0 shadow-sm bg-warning text-dark">
                        <div class="card-body">
                            <div class="d-flex justify-content-between">
                                <div>
                                    <h6 class="fw-bold">Pending Orders</h6>
                                    <h2 class="fw-bold mb-0"><?php echo $pending_orders; ?></h2>
                                </div>
                                <i class="fas fa-clock fs-1 opacity-50"></i>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-3 col-6">
                    <div class="card border-0 shadow-sm bg-info text-white">
                        <div class="card-body">
                            <div class="d-flex justify-content-between">
                                <div>
                                    <h6 class="fw-bold">Delivered</h6>
                                    <h2 class="fw-bold mb-0"><?php echo $delivered_orders; ?></h2>
                                </div>
                                <i class="fas fa-check-circle fs-1 opacity-50"></i>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-3 col-6">
                    <div class="card border-0 shadow-sm bg-secondary text-white">
                        <div class="card-body">
                            <div class="d-flex justify-content-between">
                                <div>
                                    <h6 class="fw-bold">Active Customers</h6>
                                    <h2 class="fw-bold mb-0"><?php echo $active_customers; ?></h2>
                                </div>
                                <i class="fas fa-users fs-1 opacity-50"></i>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-3 col-6">
                    <div class="card border-0 shadow-sm bg-danger text-white">
                        <div class="card-body">
                            <div class="d-flex justify-content-between">
                                <div>
                                    <h6 class="fw-bold">Best Selling</h6>
                                    <h6 class="fw-bold mb-0"><?php echo $best_selling ? $best_selling['item_name'] : 'N/A'; ?></h6>
                                </div>
                                <i class="fas fa-trophy fs-1 opacity-50"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="row g-3 mb-4">
                <div class="col-md-8">
                    <div class="card border-0 shadow-sm">
                        <div class="card-body">
                            <h5 class="fw-bold mb-3">Monthly Sales</h5>
                            <canvas id="salesChart" height="250"></canvas>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card border-0 shadow-sm">
                        <div class="card-body">
                            <h5 class="fw-bold mb-3">Recent Orders</h5>
                            <?php foreach ($recent_orders as $ro): ?>
                            <div class="d-flex justify-content-between align-items-center mb-2 pb-2 border-bottom">
                                <div>
                                    <strong><?php echo $ro['order_no']; ?></strong>
                                    <small class="d-block text-muted"><?php echo $ro['customer_name']; ?></small>
                                </div>
                                <span class="badge bg-<?php echo $ro['order_status'] == 'delivered' ? 'success' : ($ro['order_status'] == 'pending' ? 'warning' : 'info'); ?>">
                                    <?php echo ucfirst(str_replace('_', ' ', $ro['order_status'])); ?>
                                </span>
                            </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                </div>
            </div>

            <div class="row g-3">
                <div class="col-md-6">
                    <div class="card border-0 shadow-sm">
                        <div class="card-body">
                            <h5 class="fw-bold mb-3">Customer Reviews</h5>
                            <?php foreach ($recent_reviews as $rev): ?>
                            <div class="mb-2 pb-2 border-bottom">
                                <div class="d-flex justify-content-between">
                                    <strong><?php echo htmlspecialchars($rev['name']); ?></strong>
                                    <div class="text-warning">
                                        <?php for ($i = 1; $i <= 5; $i++): ?>
                                            <i class="bi bi-star<?php echo $i <= $rev['rating'] ? '-fill' : ''; ?> small"></i>
                                        <?php endfor; ?>
                                    </div>
                                </div>
                                <p class="small text-muted mb-0"><?php echo htmlspecialchars($rev['comment'] ?? ''); ?></p>
                            </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="card border-0 shadow-sm">
                        <div class="card-body">
                            <h5 class="fw-bold mb-3">Inventory Alerts</h5>
                            <?php if (count($low_stock) > 0): ?>
                                <?php foreach ($low_stock as $stock): ?>
                                <div class="alert alert-danger py-2 mb-2">
                                    <strong><?php echo $stock['ingredient_name']; ?></strong> - Low stock: <?php echo $stock['quantity']; ?> <?php echo $stock['unit']; ?> (Min: <?php echo $stock['min_stock_level']; ?>)</div>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <p class="text-success"><i class="bi bi-check-circle"></i> All ingredients are well-stocked.</p>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
const ctx = document.getElementById('salesChart').getContext('2d');
const months = <?php echo json_encode(array_reverse(array_column($monthly_sales, 'month'))); ?>;
const sales = <?php echo json_encode(array_reverse(array_column($monthly_sales, 'total'))); ?>;
new Chart(ctx, {
    type: 'line',
    data: {
        labels: months,
        datasets: [{
            label: 'Revenue (₹)',
            data: sales,
            borderColor: '#ffc107',
            backgroundColor: 'rgba(255, 193, 7, 0.1)',
            fill: true,
            tension: 0.4
        }]
    },
    options: { responsive: true, maintainAspectRatio: false }
});
</script>
</body>
</html>
