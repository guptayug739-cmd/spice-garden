<?php
$page_title = 'My Orders - Spice Garden';
$base_path = '../';
require_once '../config/database.php';

if (!isLoggedIn()) {
    header('Location: login.php');
    exit;
}

if (isset($_GET['cancel']) && isset($_GET['confirm'])) {
    $cancel_id = intval($_GET['cancel']);
    $stmt = $pdo->prepare("UPDATE orders SET order_status = 'cancelled' WHERE id = ? AND customer_id = ? AND order_status = 'pending'");
    $stmt->execute([$cancel_id, $_SESSION['user_id']]);
    header('Location: orders.php');
    exit;
}

$orders = $pdo->prepare("SELECT * FROM orders WHERE customer_id = ? ORDER BY created_at DESC");
$orders->execute([$_SESSION['user_id']]);

require_once '../includes/header.php';
?>

<div class="container py-4" style="margin-top: 60px;">
    <h2 class="fw-bold mb-4">My <span class="text-warning">Orders</span></h2>
    <?php if ($orders->rowCount() > 0): ?>
    <div class="table-responsive">
        <table class="table table-hover align-middle">
            <thead class="table-dark">
                <tr>
                    <th>Order #</th>
                    <th>Date</th>
                    <th>Items</th>
                    <th>Total</th>
                    <th>Payment</th>
                    <th>Status</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($order = $orders->fetch()):
                    $items = $pdo->prepare("SELECT * FROM order_items WHERE order_id = ?");
                    $items->execute([$order['id']]);
                    $item_list = [];
                    while ($item = $items->fetch()) {
                        $item_list[] = $item['item_name'] . ' x' . $item['quantity'];
                    }
                    $status_class = [
                        'pending' => 'bg-warning',
                        'preparing' => 'bg-info',
                        'ready' => 'bg-primary',
                        'on_the_way' => 'bg-secondary',
                        'delivered' => 'bg-success',
                        'cancelled' => 'bg-danger'
                    ];
                ?>
                <tr>
                    <td><strong><?php echo $order['order_no']; ?></strong></td>
                    <td><small><?php echo date('d M Y, h:i A', strtotime($order['created_at'])); ?></small></td>
                    <td><small><?php echo implode(', ', $item_list); ?></small></td>
                    <td><strong class="text-warning">₹<?php echo number_format($order['total'], 2); ?></strong></td>
                    <td><span class="badge bg-<?php echo $order['payment_status'] == 'paid' ? 'success' : 'warning'; ?>"><?php echo ucfirst($order['payment_status']); ?></span></td>
                    <td><span class="badge <?php echo $status_class[$order['order_status']] ?? 'bg-secondary'; ?>"><?php echo ucwords(str_replace('_', ' ', $order['order_status'])); ?></span></td>
                    <td>
                        <a href="track-order.php?id=<?php echo $order['id']; ?>" class="btn btn-sm btn-outline-warning">Track</a>
                        <?php if ($order['order_status'] == 'delivered'): ?>
                            <a href="track-order.php?id=<?php echo $order['id']; ?>&review=1" class="btn btn-sm btn-outline-success">Rate</a>
                        <?php endif; ?>
                        <?php if ($order['order_status'] == 'pending'): ?>
                            <a href="orders.php?cancel=<?php echo $order['id']; ?>&confirm=1" class="btn btn-sm btn-outline-danger" onclick="return confirm('Cancel this order?')">Cancel</a>
                        <?php endif; ?>
                    </td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>
    <?php else: ?>
    <div class="text-center py-5">
        <i class="fas fa-box-open display-1 text-muted mb-3"></i>
        <h5 class="text-muted">No orders yet</h5>
        <a href="menu.php" class="btn btn-warning mt-3">Order Now</a>
    </div>
    <?php endif; ?>
</div>

<?php require_once '../includes/footer.php'; ?>
