<?php
$page_title = 'Track Order - Spice Garden';
$base_path = '../';
require_once '../config/database.php';

if (!isLoggedIn()) {
    header('Location: login.php');
    exit;
}

$order_id = isset($_GET['id']) ? intval($_GET['id']) : 0;
$order = $pdo->prepare("SELECT * FROM orders WHERE id = ? AND customer_id = ?");
$order->execute([$order_id, $_SESSION['user_id']]);
$order = $order->fetch();

if (!$order) {
    header('Location: orders.php');
    exit;
}

$items = $pdo->prepare("SELECT * FROM order_items WHERE order_id = ?");
$items->execute([$order_id]);

$existing_review = $pdo->prepare("SELECT * FROM reviews WHERE order_id = ? AND customer_id = ?");
$existing_review->execute([$order_id, $_SESSION['user_id']]);
$existing_review = $existing_review->fetch();

if (isset($_GET['cancel']) && $_GET['confirm'] == 1 && $order['order_status'] == 'pending') {
    $stmt = $pdo->prepare("UPDATE orders SET order_status = 'cancelled' WHERE id = ? AND customer_id = ?");
    $stmt->execute([$order_id, $_SESSION['user_id']]);
    header('Location: track-order.php?id=' . $order_id);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['submit_review'])) {
    $rating = intval($_POST['rating']);
    $comment = $_POST['comment'] ?? '';
    if (!$existing_review) {
        $stmt = $pdo->prepare("INSERT INTO reviews (customer_id, order_id, rating, comment) VALUES (?, ?, ?, ?)");
        $stmt->execute([$_SESSION['user_id'], $order_id, $rating, $comment]);
        header('Location: track-order.php?id=' . $order_id);
        exit;
    }
}

$status_steps = ['pending', 'preparing', 'ready', 'on_the_way', 'delivered'];
$current_step = array_search($order['order_status'], $status_steps);

require_once '../includes/header.php';
?>

<div class="container py-4" style="margin-top: 60px;">
    <a href="orders.php" class="btn btn-sm btn-outline-secondary mb-3"><i class="bi bi-arrow-left"></i> Back to Orders</a>
    <div class="row">
        <div class="col-md-8">
            <div class="card border-0 shadow-sm mb-3">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h4 class="fw-bold mb-0">Order #<?php echo $order['order_no']; ?></h4>
                        <span class="badge bg-<?php echo $order['order_status'] == 'delivered' ? 'success' : 'warning'; ?> fs-6">
                            <?php echo ucwords(str_replace('_', ' ', $order['order_status'])); ?>
                        </span>
                    </div>
                    <p class="text-muted small">Placed on <?php echo date('d M Y, h:i A', strtotime($order['created_at'])); ?></p>
                    
                    <div class="tracking-steps my-4">
                        <?php foreach ($status_steps as $i => $step): ?>
                        <div class="d-flex align-items-center mb-3">
                            <div class="step-indicator d-flex align-items-center">
                                <div class="rounded-circle d-flex align-items-center justify-content-center me-2 fw-bold text-white <?php echo $i <= $current_step ? 'bg-warning' : 'bg-secondary'; ?>" style="width: 30px; height: 30px;">
                                    <?php echo $i < $current_step ? '<i class="bi bi-check"></i>' : ($i + 1); ?>
                                </div>
                                <span class="<?php echo $i <= $current_step ? 'fw-bold' : 'text-muted'; ?>"><?php echo ucwords(str_replace('_', ' ', $step)); ?></span>
                            </div>
                        </div>
                        <?php if ($i < count($status_steps) - 1): ?>
                        <div class="ms-3 ps-4" style="border-left: 2px dashed <?php echo $i < $current_step ? '#ffc107' : '#dee2e6'; ?>; height: 20px; margin-left: 15px;"></div>
                        <?php endif; ?>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>

            <div class="card border-0 shadow-sm mb-3">
                <div class="card-body">
                    <h5 class="fw-bold mb-3">Order Items</h5>
                    <div class="table-responsive">
                        <table class="table">
                            <thead><tr><th>Item</th><th>Qty</th><th>Price</th><th>Total</th></tr></thead>
                            <tbody>
                                <?php while ($item = $items->fetch()): ?>
                                <tr>
                                    <td><?php echo $item['item_name']; ?></td>
                                    <td><?php echo $item['quantity']; ?></td>
                                    <td>₹<?php echo number_format($item['price'], 2); ?></td>
                                    <td>₹<?php echo number_format($item['price'] * $item['quantity'], 2); ?></td>
                                </tr>
                                <?php endwhile; ?>
                            </tbody>
                            <tfoot>
                                <tr><td colspan="3" class="fw-bold">Total</td><td class="fw-bold text-warning">₹<?php echo number_format($order['total'], 2); ?></td></tr>
                            </tfoot>
                        </table>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card border-0 shadow-sm mb-3">
                <div class="card-body">
                    <h5 class="fw-bold mb-3">Order Details</h5>
                    <p class="mb-1"><small class="text-muted">Payment:</small> <?php echo ucfirst($order['payment_method']); ?></p>
                    <p class="mb-1"><small class="text-muted">Payment Status:</small> <?php echo ucfirst($order['payment_status']); ?></p>
                    <p class="mb-1"><small class="text-muted">Type:</small> <?php echo ucfirst(str_replace('_', ' ', $order['order_type'])); ?></p>
                    <?php if ($order['customer_address']): ?>
                        <p class="mb-0"><small class="text-muted">Address:</small><br><?php echo htmlspecialchars($order['customer_address']); ?></p>
                    <?php endif; ?>
                </div>
            </div>

            <?php if ($order['order_status'] == 'pending'): ?>
            <div class="card border-0 shadow-sm mb-3 border-danger">
                <div class="card-body text-center">
                    <h5 class="fw-bold text-danger mb-3">Cancel Order</h5>
                    <p class="small text-muted mb-3">You can cancel this order while it's still pending.</p>
                    <a href="track-order.php?id=<?php echo $order['id']; ?>&cancel=1&confirm=1" class="btn btn-danger w-100" onclick="return confirm('Are you sure you want to cancel this order?')"><i class="bi bi-x-circle me-2"></i>Cancel Order</a>
                </div>
            </div>
            <?php endif; ?>

            <?php if (isset($_GET['review']) && $order['order_status'] == 'delivered'): ?>
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <h5 class="fw-bold mb-3"><?php echo $existing_review ? 'Your Review' : 'Rate Your Experience'; ?></h5>
                    <?php if ($existing_review): ?>
                        <div class="text-warning mb-2">
                            <?php for ($i = 1; $i <= 5; $i++): ?>
                                <i class="bi bi-star<?php echo $i <= $existing_review['rating'] ? '-fill' : ''; ?> fs-4"></i>
                            <?php endfor; ?>
                        </div>
                        <p class="text-muted"><?php echo htmlspecialchars($existing_review['comment'] ?? ''); ?></p>
                    <?php else: ?>
                    <form method="post">
                        <div class="mb-3">
                            <label class="form-label">Rating</label>
                            <div class="rating-stars">
                                <?php for ($i = 5; $i >= 1; $i--): ?>
                                <input type="radio" name="rating" value="<?php echo $i; ?>" id="star<?php echo $i; ?>" class="btn-check" required>
                                <label for="star<?php echo $i; ?>" class="btn btn-outline-warning btn-sm"><i class="bi bi-star<?php echo $i <= 3 ? '' : '-fill'; ?>"></i></label>
                                <?php endfor; ?>
                            </div>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Comment</label>
                            <textarea name="comment" class="form-control" rows="3" placeholder="Tell us about your experience..."></textarea>
                        </div>
                        <button type="submit" name="submit_review" class="btn btn-warning w-100">Submit Review</button>
                    </form>
                    <?php endif; ?>
                </div>
            </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<?php require_once '../includes/footer.php'; ?>
