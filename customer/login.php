<?php
$page_title = 'Login - Spice Garden';
$base_path = '../';
require_once '../config/database.php';

$error = '';
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $email = $_POST['email'];
    $password = md5($_POST['password']);
    $stmt = $pdo->prepare("SELECT * FROM customers WHERE email = ? AND password = ?");
    $stmt->execute([$email, $password]);
    $customer = $stmt->fetch();
    if ($customer) {
        $_SESSION['user_id'] = $customer['id'];
        $_SESSION['user_name'] = $customer['name'];
        $_SESSION['user_email'] = $customer['email'];
        $_SESSION['user_mobile'] = $customer['mobile'];
        $_SESSION['role'] = 'customer';
        header('Location: menu.php');
        exit;
    } else {
        $error = 'Invalid email or password';
    }
}
require_once '../includes/header.php';
?>

<div class="container py-5" style="margin-top: 60px;">
    <div class="row justify-content-center">
        <div class="col-md-5">
            <div class="card shadow border-0">
                <div class="card-body p-4">
                    <h3 class="text-center fw-bold mb-4">Customer Login</h3>
                    <?php if ($error): ?>
                        <div class="alert alert-danger"><?php echo $error; ?></div>
                    <?php endif; ?>
                    <form method="post">
                        <div class="mb-3">
                            <label class="form-label">Email</label>
                            <input type="email" name="email" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Password</label>
                            <input type="password" name="password" class="form-control" required>
                        </div>
                        <button type="submit" class="btn btn-warning w-100 fw-bold">Login</button>
                    </form>
                    <p class="text-center mt-3 mb-0">Don't have an account? <a href="register.php" class="text-warning">Register</a></p>
                    <hr>
                    <h6 class="text-center text-muted">Admin Login</h6>
                    <a href="../admin/" class="btn btn-outline-dark w-100 btn-sm">Go to Admin Panel</a>
                </div>
            </div>
        </div>
    </div>
</div>

<?php require_once '../includes/footer.php'; ?>
