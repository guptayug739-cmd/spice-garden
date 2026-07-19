<?php
session_start();
if (isset($_SESSION['admin_id'])) {
    header('Location: dashboard.php');
    exit;
}

$error = '';
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    require_once '../config/database.php';
    $email = $_POST['email'];
    $password = md5($_POST['password']);
    $stmt = $pdo->prepare("SELECT * FROM employees WHERE email = ? AND password = ? AND role = 'admin'");
    $stmt->execute([$email, $password]);
    $admin = $stmt->fetch();
    if ($admin) {
        $_SESSION['admin_id'] = $admin['id'];
        $_SESSION['admin_name'] = $admin['name'];
        $_SESSION['role'] = 'admin';
        header('Location: dashboard.php');
        exit;
    } else {
        $error = 'Invalid admin credentials';
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login - Spice Garden</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <style>
        body { background: linear-gradient(135deg, #1a1a2e 0%, #16213e 100%); min-height: 100vh; display: flex; align-items: center; }
        .login-card { border: none; border-radius: 15px; overflow: hidden; }
        .login-card .card-header { background: #ffc107; padding: 2rem; text-align: center; }
        .login-card .card-body { padding: 2rem; }
    </style>
</head>
<body>
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-5">
                <div class="card login-card shadow-lg">
                    <div class="card-header">
                        <i class="fas fa-utensils fs-1 text-dark"></i>
                        <h4 class="fw-bold mt-2 text-dark">Spice Garden Admin</h4>
                    </div>
                    <div class="card-body bg-white">
                        <?php if ($error): ?>
                            <div class="alert alert-danger py-2"><?php echo $error; ?></div>
                        <?php endif; ?>
                        <form method="post">
                            <div class="mb-3">
                                <label class="form-label fw-bold">Email</label>
                                <input type="email" name="email" class="form-control" value="admin@spicegarden.com" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label fw-bold">Password</label>
                                <input type="password" name="password" class="form-control" placeholder="admin123" required>
                            </div>
                            <button type="submit" class="btn btn-warning w-100 fw-bold py-2">Login to Dashboard</button>
                        </form>
                        <div class="mt-3 text-center">
                            <small class="text-muted">Default: admin@spicegarden.com / admin123</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
