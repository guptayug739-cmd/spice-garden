<?php
$page_title = 'Cart - Spice Garden';
$base_path = '../';
require_once '../config/database.php';

if (isset($_GET['add'])) {
    $id = intval($_GET['add']);
    if (!isset($_SESSION['cart'])) $_SESSION['cart'] = [];
    if (isset($_SESSION['cart'][$id])) $_SESSION['cart'][$id]++;
    else $_SESSION['cart'][$id] = 1;
    header('Location: cart.php');
    exit;
}

if (isset($_GET['remove'])) {
    $id = intval($_GET['remove']);
    if (isset($_SESSION['cart'][$id])) unset($_SESSION['cart'][$id]);
    header('Location: cart.php');
    exit;
}

if (isset($_GET['update'])) {
    $id = intval($_GET['update']);
    $qty = intval($_GET['qty']);
    if ($qty <= 0) unset($_SESSION['cart'][$id]);
    else $_SESSION['cart'][$id] = $qty;
    header('Location: cart.php');
    exit;
}

$coupon_error = '';
$coupon_discount = 0;
$applied_coupon = '';

if (isset($_POST['apply_coupon'])) {
    $code = strtoupper($_POST['coupon_code']);
    $stmt = $pdo->prepare("SELECT * FROM coupons WHERE code = ? AND status = 'active' AND (expiry_date IS NULL OR expiry_date >= CURDATE())");
    $stmt->execute([$code]);
    $coupon = $stmt->fetch();
    if ($coupon) {
        $cart_total = array_reduce(getCartItems(), function($sum, $item) { return $sum + ($item['price'] * $item['quantity']); }, 0);
        if ($cart_total >= $coupon['min_order']) {
            if ($coupon['usage_limit'] > $coupon['used_count']) {
                if ($coupon['discount_type'] == 'percentage') {
                    $coupon_discount = min($cart_total * $coupon['discount_value'] / 100, $coupon['max_discount'] ?? $cart_total);
                } else {
                    $coupon_discount = min($coupon['discount_value'], $cart_total);
                }
                $applied_coupon = $code;
            } else {
                $coupon_error = 'Coupon usage limit reached';
            }
        } else {
            $coupon_error = 'Minimum order amount: ₹' . $coupon['min_order'];
        }
    } else {
        $coupon_error = 'Invalid or expired coupon';
    }
}

$cart_items = getCartItems();
$subtotal = array_reduce($cart_items, function($sum, $item) { return $sum + ($item['price'] * $item['quantity']); }, 0);
$delivery_charge = getSetting($pdo, 'delivery_charge') ?: 50;
$free_delivery_above = getSetting($pdo, 'free_delivery_above') ?: 500;
$tax_rate = getSetting($pdo, 'gst_rate') ?: 5;

if ($subtotal >= $free_delivery_above) $delivery_charge = 0;
$tax = $subtotal * $tax_rate / 100;
$final_total = $subtotal + $tax + $delivery_charge - $coupon_discount;

require_once '../includes/header.php';
?>

<div class="container py-4" style="margin-top: 60px;">
    <h2 class="fw-bold mb-4">Your <span class="text-warning">Cart</span></h2>
    <?php if (empty($cart_items)): ?>
    <div class="text-center py-5">
        <i class="fas fa-shopping-cart display-1 text-muted mb-3"></i>
        <h5 class="text-muted">Your cart is empty</h5>
        <a href="menu.php" class="btn btn-warning mt-3">Browse Menu</a>
    </div>
    <?php else: ?>
    <div class="row">
        <div class="col-md-8">
            <?php foreach ($cart_items as $item): ?>
            <div class="card mb-2 border-0 shadow-sm">
                <div class="card-body d-flex align-items-center justify-content-between">
                    <div>
                        <h6 class="mb-0 fw-bold"><?php echo $item['name']; ?></h6>
                        <small class="text-muted">₹<?php echo $item['price']; ?> each</small>
                    </div>
                    <div class="d-flex align-items-center gap-3">
                        <div class="input-group input-group-sm" style="width: 120px;">
                            <a href="cart.php?update=<?php echo $item['id']; ?>&qty=<?php echo max(0, $item['quantity'] - 1); ?>" class="btn btn-outline-secondary">-</a>
                            <span class="input-group-text bg-white fw-bold"><?php echo $item['quantity']; ?></span>
                            <a href="cart.php?update=<?php echo $item['id']; ?>&qty=<?php echo $item['quantity'] + 1; ?>" class="btn btn-outline-secondary">+</a>
                        </div>
                        <span class="fw-bold text-warning">₹<?php echo $item['price'] * $item['quantity']; ?></span>
                        <a href="cart.php?remove=<?php echo $item['id']; ?>" class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></a>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
        <div class="col-md-4">
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <h5 class="fw-bold mb-3">Order Summary</h5>
                    <div class="d-flex justify-content-between mb-2">
                        <span>Subtotal</span>
                        <span>₹<?php echo number_format($subtotal, 2); ?></span>
                    </div>
                    <div class="d-flex justify-content-between mb-2">
                        <span>GST (<?php echo $tax_rate; ?>%)</span>
                        <span>₹<?php echo number_format($tax, 2); ?></span>
                    </div>
                    <div class="d-flex justify-content-between mb-2">
                        <span>Delivery</span>
                        <span><?php echo $delivery_charge > 0 ? '₹' . number_format($delivery_charge, 2) : '<span class="text-success">Free</span>'; ?></span>
                    </div>
                    <?php if ($coupon_discount > 0): ?>
                    <div class="d-flex justify-content-between mb-2 text-success">
                        <span>Discount (<?php echo $applied_coupon; ?>)</span>
                        <span>-₹<?php echo number_format($coupon_discount, 2); ?></span>
                    </div>
                    <?php endif; ?>
                    <hr>
                    <div class="d-flex justify-content-between mb-3 fw-bold fs-5">
                        <span>Total</span>
                        <span class="text-warning">₹<?php echo number_format($final_total, 2); ?></span>
                    </div>
                    <?php if (!$applied_coupon): ?>
                    <form method="post" class="mb-3">
                        <div class="input-group input-group-sm">
                            <input type="text" name="coupon_code" class="form-control" placeholder="Coupon code">
                            <button type="submit" name="apply_coupon" class="btn btn-outline-warning">Apply</button>
                        </div>
                    </form>
                    <?php endif; ?>
                    <?php if ($coupon_error): ?>
                        <div class="alert alert-danger py-1 small"><?php echo $coupon_error; ?></div>
                    <?php endif; ?>
                    <a href="checkout.php" class="btn btn-warning w-100 fw-bold">Proceed to Checkout</a>
                </div>
            </div>
        </div>
    </div>
    <?php endif; ?>
</div>

<?php require_once '../includes/footer.php'; ?>
