<?php
session_start();
require_once '../config/database.php';

if (!isset($_SESSION['admin_id'])) {
    header('Location: ../admin/index.php');
    exit;
}

if (isset($_GET['update_status'])) {
    $order_id = intval($_GET['update_status']);
    $new_status = $_GET['new_status'];
    $pdo->prepare("UPDATE orders SET order_status = ? WHERE id = ?")->execute([$new_status, $order_id]);
    header('Location: dashboard.php');
    exit;
}

$new_orders = $pdo->query("SELECT * FROM orders WHERE order_status IN ('pending', 'preparing') ORDER BY created_at DESC")->fetchAll();
$ready_orders = $pdo->query("SELECT * FROM orders WHERE order_status = 'ready' ORDER BY created_at DESC")->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kitchen Dashboard - Spice Garden</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <link rel="stylesheet" href="../assets/css/style.css">
    <meta http-equiv="refresh" content="30">
</head>
<body>
<nav class="navbar navbar-dark bg-dark">
    <div class="container-fluid px-4">
        <a class="navbar-brand fw-bold" href="#"><i class="fas fa-utensils text-warning me-2"></i>Kitchen Dashboard</a>
        <div>
            <span class="text-white me-3"><i class="bi bi-clock"></i> Auto-refreshes every 30s</span>
            <a href="../admin/logout.php" class="btn btn-sm btn-outline-light"><i class="bi bi-box-arrow-right"></i></a>
        </div>
    </div>
</nav>

<div class="container-fluid p-4">
    <div class="row g-3">
        <div class="col-md-7">
            <h4 class="fw-bold mb-3"><span class="badge bg-warning text-dark"><?php echo count($new_orders); ?></span> New Orders</h4>
            <?php if (count($new_orders) > 0): ?>
                <?php foreach ($new_orders as $order):
                    $items = $pdo->prepare("SELECT * FROM order_items WHERE order_id = ?");
                    $items->execute([$order['id']]);
                ?>
                <div class="card border-0 shadow-sm mb-3 border-start border-warning border-4">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-start mb-2">
                            <div>
                                <h5 class="fw-bold mb-0">#<?php echo $order['order_no']; ?></h5>
                                <small class="text-muted"><?php echo $order['customer_name']; ?> | <?php echo $order['customer_mobile']; ?></small>
                            </div>
                            <span class="badge bg-<?php echo $order['order_status'] == 'pending' ? 'warning' : 'info'; ?> fs-6">
                                <?php echo ucfirst($order['order_status']); ?>
                            </span>
                        </div>
                        <table class="table table-sm mb-2">
                            <thead><tr><th>Item</th><th>Qty</th></tr></thead>
                            <tbody>
                                <?php while ($item = $items->fetch()): ?>
                                <tr><td><?php echo $item['item_name']; ?></td><td><?php echo $item['quantity']; ?></td></tr>
                                <?php endwhile; ?>
                            </tbody>
                        </table>
                        <?php if ($order['notes']): ?>
                            <p class="text-danger small mb-2"><i class="bi bi-exclamation-circle"></i> <?php echo htmlspecialchars($order['notes']); ?></p>
                        <?php endif; ?>
                        <div class="d-flex gap-2">
                            <?php if ($order['order_status'] == 'pending'): ?>
                                <a href="dashboard.php?update_status=<?php echo $order['id']; ?>&new_status=preparing" class="btn btn-warning btn-sm"><i class="bi bi-play-fill"></i> Start Preparing</a>
                            <?php endif; ?>
                            <?php if ($order['order_status'] == 'preparing'): ?>
                                <a href="dashboard.php?update_status=<?php echo $order['id']; ?>&new_status=ready" class="btn btn-success btn-sm"><i class="bi bi-check-lg"></i> Mark Ready</a>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            <?php else: ?>
                <div class="text-center py-4 text-muted">
                    <i class="fas fa-check-circle display-4 mb-2"></i>
                    <p>No pending orders. Great job!</p>
                </div>
            <?php endif; ?>
        </div>
        <div class="col-md-5">
            <h4 class="fw-bold mb-3"><span class="badge bg-success"><?php echo count($ready_orders); ?></span> Ready to Serve</h4>
            <?php if (count($ready_orders) > 0): ?>
                <?php foreach ($ready_orders as $order):
                    $items = $pdo->prepare("SELECT * FROM order_items WHERE order_id = ?");
                    $items->execute([$order['id']]);
                ?>
                <div class="card border-0 shadow-sm mb-3 border-start border-success border-4">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-start mb-2">
                            <div>
                                <h5 class="fw-bold mb-0">#<?php echo $order['order_no']; ?></h5>
                                <small class="text-muted"><?php echo $order['customer_name']; ?></small>
                            </div>
                            <span class="badge bg-success fs-6">Ready</span>
                        </div>
                        <table class="table table-sm mb-2">
                            <thead><tr><th>Item</th><th>Qty</th></tr></thead>
                            <tbody>
                                <?php while ($item = $items->fetch()): ?>
                                <tr><td><?php echo $item['item_name']; ?></td><td><?php echo $item['quantity']; ?></td></tr>
                                <?php endwhile; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
                <?php endforeach; ?>
            <?php else: ?>
                <p class="text-muted text-center py-4">No ready orders.</p>
            <?php endif; ?>
        </div>
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
