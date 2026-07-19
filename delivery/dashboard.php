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

if (isset($_GET['assign'])) {
    $order_id = intval($_GET['assign']);
    $boy_id = intval($_GET['boy_id']);
    $pdo->prepare("INSERT INTO delivery_assignments (order_id, delivery_boy_id, status) VALUES (?, ?, 'assigned') ON DUPLICATE KEY UPDATE delivery_boy_id = ?, status = 'assigned'")->execute([$order_id, $boy_id, $boy_id]);
    $pdo->prepare("UPDATE orders SET order_status = 'on_the_way' WHERE id = ?")->execute([$order_id]);
    header('Location: dashboard.php');
    exit;
}

$ready_orders = $pdo->query("SELECT * FROM orders WHERE order_status = 'ready' ORDER BY created_at DESC")->fetchAll();
$active_deliveries = $pdo->query("SELECT o.*, da.delivery_boy_id, da.status as delivery_status, e.name as boy_name FROM orders o LEFT JOIN delivery_assignments da ON o.id = da.order_id LEFT JOIN employees e ON da.delivery_boy_id = e.id WHERE o.order_status IN ('on_the_way') ORDER BY o.created_at DESC")->fetchAll();
$delivered_orders = $pdo->query("SELECT o.*, e.name as boy_name FROM orders o LEFT JOIN delivery_assignments da ON o.id = da.order_id LEFT JOIN employees e ON da.delivery_boy_id = e.id WHERE o.order_status = 'delivered' ORDER BY o.created_at DESC LIMIT 10")->fetchAll();
$delivery_boys = $pdo->query("SELECT * FROM employees WHERE role = 'delivery_boy'")->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Delivery Dashboard - Spice Garden</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <link rel="stylesheet" href="../assets/css/style.css">
    <meta http-equiv="refresh" content="30">
</head>
<body>
<nav class="navbar navbar-dark bg-dark">
    <div class="container-fluid px-4">
        <a class="navbar-brand fw-bold" href="#"><i class="fas fa-truck text-warning me-2"></i>Delivery Dashboard</a>
        <div><a href="../admin/logout.php" class="btn btn-sm btn-outline-light"><i class="bi bi-box-arrow-right"></i></a></div>
    </div>
</nav>
<div class="container-fluid p-4">
    <div class="row g-3">
        <div class="col-md-4">
            <h4 class="fw-bold mb-3"><span class="badge bg-primary"><?php echo count($ready_orders); ?></span> Ready for Delivery</h4>
            <?php foreach ($ready_orders as $order): ?>
            <div class="card border-0 shadow-sm mb-3 border-start border-primary border-4">
                <div class="card-body">
                    <h6 class="fw-bold">#<?php echo $order['order_no']; ?></h6>
                    <p class="mb-1 small"><?php echo $order['customer_name']; ?></p>
                    <p class="mb-2 small text-muted"><?php echo $order['customer_address']; ?></p>
                    <form method="get" class="d-flex gap-2">
                        <input type="hidden" name="assign" value="<?php echo $order['id']; ?>">
                        <select name="boy_id" class="form-select form-select-sm" required>
                            <option value="">Assign to...</option>
                            <?php foreach ($delivery_boys as $boy): ?>
                                <option value="<?php echo $boy['id']; ?>"><?php echo $boy['name']; ?></option>
                            <?php endforeach; ?>
                        </select>
                        <button type="submit" class="btn btn-sm btn-primary">Assign</button>
                    </form>
                </div>
            </div>
            <?php endforeach; ?>
            <?php if (count($ready_orders) == 0): ?>
                <p class="text-muted text-center py-4">No orders ready for delivery.</p>
            <?php endif; ?>
        </div>
        <div class="col-md-4">
            <h4 class="fw-bold mb-3"><span class="badge bg-warning text-dark"><?php echo count($active_deliveries); ?></span> On The Way</h4>
            <?php foreach ($active_deliveries as $order): ?>
            <div class="card border-0 shadow-sm mb-3 border-start border-warning border-4">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <h6 class="fw-bold">#<?php echo $order['order_no']; ?></h6>
                        <span class="badge bg-info"><?php echo $order['boy_name'] ?? 'Unassigned'; ?></span>
                    </div>
                    <p class="small mb-2"><?php echo $order['customer_name']; ?> | <?php echo $order['customer_mobile']; ?></p>
                    <p class="small text-muted mb-2"><?php echo $order['customer_address']; ?></p>
                    <a href="dashboard.php?update_status=<?php echo $order['id']; ?>&new_status=delivered" class="btn btn-success btn-sm"><i class="bi bi-check-lg"></i> Mark Delivered</a>
                </div>
            </div>
            <?php endforeach; ?>
            <?php if (count($active_deliveries) == 0): ?>
                <p class="text-muted text-center py-4">No active deliveries.</p>
            <?php endif; ?>
        </div>
        <div class="col-md-4">
            <h4 class="fw-bold mb-3"><span class="badge bg-success"><?php echo count($delivered_orders); ?></span> Delivery History</h4>
            <?php foreach ($delivered_orders as $order): ?>
            <div class="card border-0 shadow-sm mb-2">
                <div class="card-body py-2">
                    <div class="d-flex justify-content-between">
                        <span><strong>#<?php echo $order['order_no']; ?></strong> - <?php echo $order['customer_name']; ?></span>
                        <small class="text-success"><?php echo $order['boy_name'] ?? '-'; ?></small>
                    </div>
                    <small class="text-muted"><?php echo date('d M Y h:i A', strtotime($order['created_at'])); ?></small>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
