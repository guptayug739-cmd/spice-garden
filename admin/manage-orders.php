<?php
session_start();
if (!isset($_SESSION['admin_id'])) { header('Location: index.php'); exit; }
require_once '../config/database.php';

$status_filter = $_GET['status'] ?? '';

if (isset($_GET['update_status'])) {
    $order_id = intval($_GET['update_status']);
    $new_status = $_GET['new_status'];
    $pdo->prepare("UPDATE orders SET order_status = ? WHERE id = ?")->execute([$new_status, $order_id]);
    header('Location: manage-orders.php');
    exit;
}

$sql = "SELECT * FROM orders";
$params = [];
if ($status_filter) {
    $sql .= " WHERE order_status = ?";
    $params[] = $status_filter;
}
$sql .= " ORDER BY created_at DESC";
$orders = $pdo->prepare($sql);
$orders->execute($params);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Orders - Spice Garden</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
<div class="d-flex">
    <?php include 'sidebar.php'; ?>
    <div class="main-content flex-grow-1 p-4">
        <h3 class="fw-bold mb-4">Manage Orders</h3>
        <div class="d-flex gap-2 mb-3 flex-wrap">
            <a href="manage-orders.php" class="btn btn-sm <?php echo !$status_filter ? 'btn-warning' : 'btn-outline-warning'; ?>">All</a>
            <a href="manage-orders.php?status=pending" class="btn btn-sm <?php echo $status_filter == 'pending' ? 'btn-warning' : 'btn-outline-warning'; ?>">Pending</a>
            <a href="manage-orders.php?status=preparing" class="btn btn-sm <?php echo $status_filter == 'preparing' ? 'btn-warning' : 'btn-outline-warning'; ?>">Preparing</a>
            <a href="manage-orders.php?status=on_the_way" class="btn btn-sm <?php echo $status_filter == 'on_the_way' ? 'btn-warning' : 'btn-outline-warning'; ?>">On The Way</a>
            <a href="manage-orders.php?status=delivered" class="btn btn-sm <?php echo $status_filter == 'delivered' ? 'btn-warning' : 'btn-outline-warning'; ?>">Delivered</a>
        </div>
        <div class="card border-0 shadow-sm">
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover align-middle">
                        <thead class="table-dark">
                            <tr><th>Order #</th><th>Customer</th><th>Items</th><th>Total</th><th>Payment</th><th>Status</th><th>Date</th><th>Action</th></tr>
                        </thead>
                        <tbody>
                            <?php while ($order = $orders->fetch()):
                                $items = $pdo->prepare("SELECT * FROM order_items WHERE order_id = ?");
                                $items->execute([$order['id']]);
                                $item_list = [];
                                while ($item = $items->fetch()) {
                                    $item_list[] = $item['item_name'] . ' x' . $item['quantity'];
                                }
                                $statuses = ['pending', 'preparing', 'ready', 'on_the_way', 'delivered', 'cancelled'];
                            ?>
                            <tr>
                                <td><strong><?php echo $order['order_no']; ?></strong></td>
                                <td><?php echo htmlspecialchars($order['customer_name']); ?><br><small class="text-muted"><?php echo $order['customer_mobile']; ?></small></td>
                                <td><small><?php echo implode(', ', $item_list); ?></small></td>
                                <td class="fw-bold text-warning">₹<?php echo number_format($order['total'], 2); ?></td>
                                <td><span class="badge bg-<?php echo $order['payment_status'] == 'paid' ? 'success' : 'warning'; ?>"><?php echo ucfirst($order['payment_status']); ?></span></td>
                                <td><span class="badge bg-<?php echo $order['order_status'] == 'delivered' ? 'success' : ($order['order_status'] == 'pending' ? 'warning' : ($order['order_status'] == 'cancelled' ? 'danger' : 'info')); ?>">
                                    <?php echo ucwords(str_replace('_', ' ', $order['order_status'])); ?></span></td>
                                <td><small><?php echo date('d M Y', strtotime($order['created_at'])); ?></small></td>
                                <td>
                                    <div class="dropdown">
                                        <button class="btn btn-sm btn-outline-warning dropdown-toggle" data-bs-toggle="dropdown">Update</button>
                                        <ul class="dropdown-menu">
                                            <?php foreach ($statuses as $s): ?>
                                                <li><a class="dropdown-item small" href="manage-orders.php?update_status=<?php echo $order['id']; ?>&new_status=<?php echo $s; ?>"><?php echo ucfirst(str_replace('_', ' ', $s)); ?></a></li>
                                            <?php endforeach; ?>
                                        </ul>
                                    </div>
                                </td>
                            </tr>
                            <?php endwhile; ?>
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
