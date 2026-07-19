<?php
session_start();
if (!isset($_SESSION['admin_id'])) { header('Location: index.php'); exit; }
require_once '../config/database.php';

$report_type = $_GET['type'] ?? 'sales';

$total_revenue = $pdo->query("SELECT COALESCE(SUM(total), 0) FROM orders WHERE order_status = 'delivered'")->fetchColumn();
$total_orders = $pdo->query("SELECT COUNT(*) FROM orders")->fetchColumn();
$total_customers = $pdo->query("SELECT COUNT(*) FROM customers")->fetchColumn();
$avg_order = $total_orders > 0 ? $total_revenue / $total_orders : 0;

$monthly_data = $pdo->query("SELECT DATE_FORMAT(created_at, '%Y-%m') as month, COUNT(*) as orders, SUM(total) as revenue FROM orders WHERE order_status = 'delivered' GROUP BY month ORDER BY month DESC LIMIT 6")->fetchAll();

$top_items = $pdo->query("SELECT oi.item_name, SUM(oi.quantity) as qty, SUM(oi.quantity * oi.price) as revenue FROM order_items oi JOIN orders o ON oi.order_id = o.id WHERE o.order_status = 'delivered' GROUP BY oi.item_name ORDER BY qty DESC LIMIT 10")->fetchAll();

$category_sales = $pdo->query("SELECT c.name, COUNT(oi.id) as total_orders, SUM(oi.quantity * oi.price) as revenue FROM order_items oi JOIN menu_items m ON oi.item_id = m.id JOIN categories c ON m.category_id = c.id JOIN orders o ON oi.order_id = o.id WHERE o.order_status = 'delivered' GROUP BY c.name ORDER BY revenue DESC")->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reports - Spice Garden</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
<div class="d-flex">
    <?php include 'sidebar.php'; ?>
    <div class="main-content flex-grow-1 p-4">
        <h3 class="fw-bold mb-4">Sales Reports</h3>
        <div class="row g-3 mb-4">
            <div class="col-md-3 col-6">
                <div class="card border-0 shadow-sm bg-success text-white"><div class="card-body">
                    <h6>Total Revenue</h6>
                    <h3 class="fw-bold">₹<?php echo number_format($total_revenue, 0); ?></h3>
                </div></div>
            </div>
            <div class="col-md-3 col-6">
                <div class="card border-0 shadow-sm bg-primary text-white"><div class="card-body">
                    <h6>Total Orders</h6>
                    <h3 class="fw-bold"><?php echo $total_orders; ?></h3>
                </div></div>
            </div>
            <div class="col-md-3 col-6">
                <div class="card border-0 shadow-sm bg-info text-white"><div class="card-body">
                    <h6>Total Customers</h6>
                    <h3 class="fw-bold"><?php echo $total_customers; ?></h3>
                </div></div>
            </div>
            <div class="col-md-3 col-6">
                <div class="card border-0 shadow-sm bg-warning text-dark"><div class="card-body">
                    <h6>Avg Order Value</h6>
                    <h3 class="fw-bold">₹<?php echo number_format($avg_order, 0); ?></h3>
                </div></div>
            </div>
        </div>

        <div class="row g-3">
            <div class="col-md-6">
                <div class="card border-0 shadow-sm">
                    <div class="card-body">
                        <h5 class="fw-bold mb-3">Monthly Sales</h5>
                        <canvas id="monthlyChart" height="250"></canvas>
                    </div>
                </div>
            </div>
            <div class="col-md-6">
                <div class="card border-0 shadow-sm">
                    <div class="card-body">
                        <h5 class="fw-bold mb-3">Category Sales</h5>
                        <canvas id="categoryChart" height="250"></canvas>
                    </div>
                </div>
            </div>
        </div>

        <div class="card border-0 shadow-sm mt-4">
            <div class="card-body">
                <h5 class="fw-bold mb-3">Top Selling Items</h5>
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead class="table-dark">
                            <tr><th>#</th><th>Item</th><th>Quantity Sold</th><th>Revenue</th></tr>
                        </thead>
                        <tbody>
                            <?php foreach ($top_items as $i => $item): ?>
                            <tr>
                                <td><?php echo $i + 1; ?></td>
                                <td><strong><?php echo $item['item_name']; ?></strong></td>
                                <td><?php echo $item['qty']; ?></td>
                                <td class="fw-bold text-warning">₹<?php echo number_format($item['revenue'], 0); ?></td>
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
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
const months = <?php echo json_encode(array_reverse(array_column($monthly_data, 'month'))); ?>;
const revenues = <?php echo json_encode(array_reverse(array_column($monthly_data, 'revenue'))); ?>;
new Chart(document.getElementById('monthlyChart'), {
    type: 'bar',
    data: { labels: months, datasets: [{ label: 'Revenue', data: revenues, backgroundColor: '#ffc107' }] }
});
const cats = <?php echo json_encode(array_column($category_sales, 'name')); ?>;
const catRev = <?php echo json_encode(array_column($category_sales, 'revenue')); ?>;
new Chart(document.getElementById('categoryChart'), {
    type: 'pie',
    data: { labels: cats, datasets: [{ data: catRev, backgroundColor: ['#ffc107', '#dc3545', '#198754', '#0d6efd', '#6f42c1', '#fd7e14'] }] }
});
</script>
</body>
</html>
