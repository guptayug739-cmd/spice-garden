<?php
session_start();
if (!isset($_SESSION['admin_id'])) { header('Location: index.php'); exit; }
require_once '../config/database.php';

$success = '';
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    foreach ($_POST as $key => $value) {
        $stmt = $pdo->prepare("INSERT INTO settings (setting_key, setting_value) VALUES (?, ?) ON DUPLICATE KEY UPDATE setting_value = ?");
        $stmt->execute([$key, $value, $value]);
    }
    $success = 'Settings updated successfully';
}

$settings = [];
$result = $pdo->query("SELECT * FROM settings");
while ($row = $result->fetch()) {
    $settings[$row['setting_key']] = $row['setting_value'];
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Settings - Spice Garden</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
<div class="d-flex">
    <?php include 'sidebar.php'; ?>
    <div class="main-content flex-grow-1 p-4">
        <h3 class="fw-bold mb-4">Restaurant Settings</h3>
        <?php if ($success): ?><div class="alert alert-success"><?php echo $success; ?></div><?php endif; ?>
        <form method="post">
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-body">
                    <h5 class="fw-bold mb-3">Restaurant Info</h5>
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label">Restaurant Name</label>
                            <input type="text" name="restaurant_name" class="form-control" value="<?php echo $settings['restaurant_name'] ?? ''; ?>">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Owner Name</label>
                            <input type="text" name="restaurant_owner" class="form-control" value="<?php echo $settings['restaurant_owner'] ?? ''; ?>">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Address</label>
                            <input type="text" name="restaurant_address" class="form-control" value="<?php echo $settings['restaurant_address'] ?? ''; ?>">
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">Phone</label>
                            <input type="text" name="restaurant_phone" class="form-control" value="<?php echo $settings['restaurant_phone'] ?? ''; ?>">
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">Email</label>
                            <input type="email" name="restaurant_email" class="form-control" value="<?php echo $settings['restaurant_email'] ?? ''; ?>">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Opening Hours</label>
                            <input type="text" name="opening_hours" class="form-control" value="<?php echo $settings['opening_hours'] ?? ''; ?>">
                        </div>
                    </div>
                </div>
            </div>
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-body">
                    <h5 class="fw-bold mb-3">Pricing & Tax</h5>
                    <div class="row g-3">
                        <div class="col-md-3">
                            <label class="form-label">GST Rate (%)</label>
                            <input type="number" step="0.01" name="gst_rate" class="form-control" value="<?php echo $settings['gst_rate'] ?? '5'; ?>">
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">Delivery Charge (₹)</label>
                            <input type="number" step="0.01" name="delivery_charge" class="form-control" value="<?php echo $settings['delivery_charge'] ?? '50'; ?>">
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">Free Delivery Above (₹)</label>
                            <input type="number" step="0.01" name="free_delivery_above" class="form-control" value="<?php echo $settings['free_delivery_above'] ?? '500'; ?>">
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">Currency Symbol</label>
                            <input type="text" name="currency" class="form-control" value="<?php echo $settings['currency'] ?? '₹'; ?>">
                        </div>
                    </div>
                </div>
            </div>
            <button type="submit" class="btn btn-warning btn-lg px-5">Save Settings</button>
        </form>
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
