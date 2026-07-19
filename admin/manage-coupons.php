<?php
session_start();
if (!isset($_SESSION['admin_id'])) { header('Location: index.php'); exit; }
require_once '../config/database.php';

$success = $error = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $code = strtoupper($_POST['code']);
    $discount_type = $_POST['discount_type'];
    $discount_value = $_POST['discount_value'];
    $min_order = $_POST['min_order'] ?? 0;
    $max_discount = $_POST['max_discount'] ?? null;
    $usage_limit = $_POST['usage_limit'] ?? 1;
    $expiry_date = $_POST['expiry_date'] ?? null;
    if (isset($_POST['id']) && $_POST['id'] > 0) {
        $pdo->prepare("UPDATE coupons SET code=?, discount_type=?, discount_value=?, min_order=?, max_discount=?, usage_limit=?, expiry_date=? WHERE id=?")
            ->execute([$code, $discount_type, $discount_value, $min_order, $max_discount, $usage_limit, $expiry_date, $_POST['id']]);
        $success = 'Coupon updated';
    } else {
        $pdo->prepare("INSERT INTO coupons (code, discount_type, discount_value, min_order, max_discount, usage_limit, expiry_date) VALUES (?,?,?,?,?,?,?)")
            ->execute([$code, $discount_type, $discount_value, $min_order, $max_discount, $usage_limit, $expiry_date]);
        $success = 'Coupon added';
    }
}

if (isset($_GET['toggle'])) {
    $stmt = $pdo->prepare("UPDATE coupons SET status = IF(status='active','inactive','active') WHERE id = ?");
    $stmt->execute([$_GET['toggle']]);
    header('Location: manage-coupons.php');
    exit;
}

if (isset($_GET['delete'])) {
    $pdo->prepare("DELETE FROM coupons WHERE id = ?")->execute([$_GET['delete']]);
    header('Location: manage-coupons.php');
    exit;
}

$edit_coupon = null;
if (isset($_GET['edit'])) {
    $edit_coupon = $pdo->prepare("SELECT * FROM coupons WHERE id = ?");
    $edit_coupon->execute([$_GET['edit']]);
    $edit_coupon = $edit_coupon->fetch();
}

$coupons = $pdo->query("SELECT * FROM coupons ORDER BY created_at DESC")->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Coupons - Spice Garden</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
<div class="d-flex">
    <?php include 'sidebar.php'; ?>
    <div class="main-content flex-grow-1 p-4">
        <h3 class="fw-bold mb-4">Manage Coupons</h3>
        <?php if ($success): ?><div class="alert alert-success py-2"><?php echo $success; ?></div><?php endif; ?>
        <div class="card border-0 shadow-sm mb-4">
            <div class="card-body">
                <h5 class="fw-bold mb-3"><?php echo $edit_coupon ? 'Edit Coupon' : 'Add Coupon'; ?></h5>
                <form method="post" class="row g-2">
                    <input type="hidden" name="id" value="<?php echo $edit_coupon['id'] ?? 0; ?>">
                    <div class="col-md-2">
                        <input type="text" name="code" class="form-control" placeholder="CODE" value="<?php echo $edit_coupon['code'] ?? ''; ?>" required>
                    </div>
                    <div class="col-md-2">
                        <select name="discount_type" class="form-select">
                            <option value="percentage" <?php echo ($edit_coupon && $edit_coupon['discount_type'] == 'percentage') ? 'selected' : ''; ?>>Percentage</option>
                            <option value="fixed" <?php echo ($edit_coupon && $edit_coupon['discount_type'] == 'fixed') ? 'selected' : ''; ?>>Fixed Amount</option>
                        </select>
                    </div>
                    <div class="col-md-2">
                        <input type="number" step="0.01" name="discount_value" class="form-control" placeholder="Value" value="<?php echo $edit_coupon['discount_value'] ?? ''; ?>" required>
                    </div>
                    <div class="col-md-2">
                        <input type="number" step="0.01" name="min_order" class="form-control" placeholder="Min Order" value="<?php echo $edit_coupon['min_order'] ?? '0'; ?>">
                    </div>
                    <div class="col-md-2">
                        <input type="date" name="expiry_date" class="form-control" value="<?php echo $edit_coupon['expiry_date'] ?? ''; ?>">
                    </div>
                    <div class="col-md-2">
                        <button type="submit" class="btn btn-warning w-100"><?php echo $edit_coupon ? 'Update' : 'Add'; ?></button>
                    </div>
                </form>
            </div>
        </div>
        <div class="card border-0 shadow-sm">
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover align-middle">
                        <thead class="table-dark">
                            <tr><th>Code</th><th>Type</th><th>Value</th><th>Min Order</th><th>Used</th><th>Expiry</th><th>Status</th><th>Actions</th></tr>
                        </thead>
                        <tbody>
                            <?php foreach ($coupons as $c): ?>
                            <tr>
                                <td><strong><?php echo $c['code']; ?></strong></td>
                                <td><?php echo $c['discount_type']; ?></td>
                                <td><?php echo $c['discount_type'] == 'percentage' ? $c['discount_value'] . '%' : '₹' . $c['discount_value']; ?></td>
                                <td>₹<?php echo $c['min_order']; ?></td>
                                <td><?php echo $c['used_count']; ?>/<?php echo $c['usage_limit']; ?></td>
                                <td><small><?php echo $c['expiry_date'] ? date('d M Y', strtotime($c['expiry_date'])) : '-'; ?></small></td>
                                <td><span class="badge bg-<?php echo $c['status'] == 'active' ? 'success' : 'danger'; ?>"><?php echo $c['status']; ?></span></td>
                                <td>
                                    <a href="manage-coupons.php?edit=<?php echo $c['id']; ?>" class="btn btn-sm btn-outline-warning"><i class="bi bi-pencil"></i></a>
                                    <a href="manage-coupons.php?toggle=<?php echo $c['id']; ?>" class="btn btn-sm btn-outline-info"><i class="bi bi-toggle-on"></i></a>
                                    <a href="manage-coupons.php?delete=<?php echo $c['id']; ?>" class="btn btn-sm btn-outline-danger" onclick="return confirm('Delete?')"><i class="bi bi-trash"></i></a>
                                </td>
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
