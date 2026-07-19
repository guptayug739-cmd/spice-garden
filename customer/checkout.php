<?php
$page_title = 'Checkout - Spice Garden';
$base_path = '../';
require_once '../config/database.php';

if (!isLoggedIn()) {
    header('Location: login.php');
    exit;
}

$cart_items = getCartItems();
if (empty($cart_items)) {
    header('Location: cart.php');
    exit;
}

$subtotal = array_reduce($cart_items, function($sum, $item) { return $sum + ($item['price'] * $item['quantity']); }, 0);
$delivery_charge = getSetting($pdo, 'delivery_charge') ?: 50;
$free_delivery_above = getSetting($pdo, 'free_delivery_above') ?: 500;
$tax_rate = getSetting($pdo, 'gst_rate') ?: 5;
if ($subtotal >= $free_delivery_above) $delivery_charge = 0;
$tax = $subtotal * $tax_rate / 100;
$final_total = $subtotal + $tax + $delivery_charge;

$customer = $pdo->prepare("SELECT * FROM customers WHERE id = ?");
$customer->execute([$_SESSION['user_id']]);
$customer = $customer->fetch();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $order_no = generateOrderNo();
    $name = $_POST['name'];
    $mobile = $_POST['mobile'];
    $email = $_POST['email'];
    $address = $_POST['address'];
    $notes = $_POST['notes'] ?? '';
    $payment_method = $_POST['payment_method'] ?? 'cod';
    $order_type = $_POST['order_type'] ?? 'delivery';
    $table_no = $_POST['table_no'] ?? null;

    $stmt = $pdo->prepare("INSERT INTO orders (order_no, customer_id, customer_name, customer_mobile, customer_email, customer_address, order_type, table_no, subtotal, tax, delivery_charge, total, payment_method, notes, order_status) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 'pending')");
    $stmt->execute([$order_no, $_SESSION['user_id'], $name, $mobile, $email, $address, $order_type, $table_no, $subtotal, $tax, $delivery_charge, $final_total, $payment_method, $notes]);
    $order_id = $pdo->lastInsertId();

    $stmt = $pdo->prepare("INSERT INTO order_items (order_id, item_id, item_name, quantity, price) VALUES (?, ?, ?, ?, ?)");
    foreach ($cart_items as $item) {
        $stmt->execute([$order_id, $item['id'], $item['name'], $item['quantity'], $item['price']]);
    }

    unset($_SESSION['cart']);

    $success = true;
}

require_once '../includes/header.php';
?>

<div class="container py-4" style="margin-top: 60px;">
    <?php if (isset($success)): ?>
    <div class="text-center py-5">
        <i class="fas fa-check-circle text-success display-1 mb-3"></i>
        <h3 class="fw-bold">Order Placed Successfully!</h3>
        <p class="text-muted">Order No: <strong><?php echo $order_no; ?></strong></p>
        <p>Total Amount: <strong class="text-warning">₹<?php echo number_format($final_total, 2); ?></strong></p>
        <?php if ($payment_method == 'online'): ?>
            <p class="text-info">Please complete the payment to confirm your order.</p>
        <?php endif; ?>
        <a href="orders.php" class="btn btn-warning">View Orders</a>
        <a href="menu.php" class="btn btn-outline-warning">Continue Shopping</a>
    </div>
    <?php else: ?>
    <h2 class="fw-bold mb-4">Checkout</h2>
    <div class="row">
        <div class="col-md-7">
            <div class="card border-0 shadow-sm mb-3">
                <div class="card-body">
                    <h5 class="fw-bold mb-3">Delivery Details</h5>
                    <form method="post" id="checkoutForm">
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Full Name</label>
                                <input type="text" name="name" class="form-control" value="<?php echo htmlspecialchars($customer['name']); ?>" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Mobile</label>
                                <input type="text" name="mobile" class="form-control" value="<?php echo htmlspecialchars($customer['mobile']); ?>" required>
                            </div>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Email</label>
                            <input type="email" name="email" class="form-control" value="<?php echo htmlspecialchars($customer['email']); ?>" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Delivery Address</label>
                            <textarea name="address" class="form-control" rows="2" required><?php echo htmlspecialchars($customer['address'] ?? ''); ?></textarea>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Order Type</label>
                            <select name="order_type" class="form-select" id="orderType">
                                <option value="delivery">Delivery</option>
                                <option value="dine_in">Dine In</option>
                                <option value="pickup">Pickup</option>
                            </select>
                        </div>
                        <div class="mb-3" id="tableNoGroup" style="display:none;">
                            <label class="form-label">Table Number</label>
                            <input type="text" name="table_no" class="form-control" placeholder="e.g. T5">
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Payment Method</label>
                            <div class="d-flex gap-3">
                                <div class="form-check">
                                    <input class="form-check-input" type="radio" name="payment_method" value="cod" id="cod" checked>
                                    <label class="form-check-label" for="cod">Cash on Delivery</label>
                                </div>
                                <div class="form-check">
                                    <input class="form-check-input" type="radio" name="payment_method" value="online" id="online">
                                    <label class="form-check-label" for="online">Pay Online</label>
                                </div>
                            </div>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Special Notes</label>
                            <textarea name="notes" class="form-control" rows="2" placeholder="Any special requests..."></textarea>
                        </div>
                </div>
            </div>
        </div>
        <div class="col-md-5">
            <div class="card border-0 shadow-sm mb-3">
                <div class="card-body">
                    <h5 class="fw-bold mb-3">Order Summary</h5>
                    <?php foreach ($cart_items as $item): ?>
                    <div class="d-flex justify-content-between small mb-2">
                        <span><?php echo $item['name']; ?> x<?php echo $item['quantity']; ?></span>
                        <span>₹<?php echo $item['price'] * $item['quantity']; ?></span>
                    </div>
                    <?php endforeach; ?>
                    <hr>
                    <div class="d-flex justify-content-between mb-2">
                        <span>Subtotal</span><span>₹<?php echo number_format($subtotal, 2); ?></span>
                    </div>
                    <div class="d-flex justify-content-between mb-2">
                        <span>GST (<?php echo $tax_rate; ?>%)</span><span>₹<?php echo number_format($tax, 2); ?></span>
                    </div>
                    <div class="d-flex justify-content-between mb-2">
                        <span>Delivery</span><span><?php echo $delivery_charge > 0 ? '₹' . number_format($delivery_charge, 2) : '<span class="text-success">Free</span>'; ?></span>
                    </div>
                    <hr>
                    <div class="d-flex justify-content-between fw-bold fs-5">
                        <span>Total</span><span class="text-warning">₹<?php echo number_format($final_total, 2); ?></span>
                    </div>
                    <button type="submit" class="btn btn-warning w-100 fw-bold mt-3">Place Order</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
    <?php endif; ?>
</div>

<script>
document.getElementById('orderType').addEventListener('change', function() {
    document.getElementById('tableNoGroup').style.display = this.value == 'dine_in' ? 'block' : 'none';
});
</script>

<?php require_once '../includes/footer.php'; ?>
