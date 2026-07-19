<?php
session_start();
if (!isset($_SESSION['admin_id'])) { header('Location: index.php'); exit; }
require_once '../config/database.php';

$success = '';
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $role = $_POST['role'];
    $mobile = $_POST['mobile'] ?? '';
    if (isset($_POST['id']) && $_POST['id'] > 0) {
        $pdo->prepare("UPDATE employees SET name=?, email=?, role=?, mobile=? WHERE id=?")->execute([$name, $email, $role, $mobile, $_POST['id']]);
        $success = 'Employee updated';
    } else {
        $password = md5($_POST['password']);
        $pdo->prepare("INSERT INTO employees (name, email, password, role, mobile) VALUES (?,?,?,?,?)")->execute([$name, $email, $password, $role, $mobile]);
        $success = 'Employee added';
    }
}
if (isset($_GET['delete'])) {
    $pdo->prepare("DELETE FROM employees WHERE id = ?")->execute([$_GET['delete']]);
    header('Location: manage-employees.php');
    exit;
}
$employees = $pdo->query("SELECT * FROM employees ORDER BY role, name")->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Employees - Spice Garden</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
<div class="d-flex">
    <?php include 'sidebar.php'; ?>
    <div class="main-content flex-grow-1 p-4">
        <h3 class="fw-bold mb-4">Manage Employees</h3>
        <?php if ($success): ?><div class="alert alert-success py-2"><?php echo $success; ?></div><?php endif; ?>
        <div class="card border-0 shadow-sm mb-4">
            <div class="card-body">
                <h5 class="fw-bold mb-3">Add Employee</h5>
                <form method="post" class="row g-2">
                    <div class="col-md-3"><input type="text" name="name" class="form-control" placeholder="Name" required></div>
                    <div class="col-md-3"><input type="email" name="email" class="form-control" placeholder="Email" required></div>
                    <div class="col-md-2">
                        <select name="role" class="form-select" required>
                            <option value="">Role</option>
                            <option value="admin">Admin</option>
                            <option value="manager">Manager</option>
                            <option value="chef">Chef</option>
                            <option value="cashier">Cashier</option>
                            <option value="delivery_boy">Delivery Boy</option>
                        </select>
                    </div>
                    <div class="col-md-2"><input type="password" name="password" class="form-control" placeholder="Password" required></div>
                    <div class="col-md-2"><button type="submit" class="btn btn-warning w-100">Add</button></div>
                </form>
            </div>
        </div>
        <div class="card border-0 shadow-sm">
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover align-middle">
                        <thead class="table-dark">
                            <tr><th>Name</th><th>Email</th><th>Role</th><th>Mobile</th><th>Actions</th></tr>
                        </thead>
                        <tbody>
                            <?php foreach ($employees as $e): ?>
                            <tr>
                                <td><strong><?php echo $e['name']; ?></strong></td>
                                <td><?php echo $e['email']; ?></td>
                                <td><span class="badge bg-<?php echo $e['role'] == 'admin' ? 'danger' : ($e['role'] == 'chef' ? 'info' : ($e['role'] == 'delivery_boy' ? 'secondary' : 'primary')); ?>"><?php echo ucfirst(str_replace('_', ' ', $e['role'])); ?></span></td>
                                <td><?php echo $e['mobile'] ?? '-'; ?></td>
                                <td>
                                    <a href="manage-employees.php?delete=<?php echo $e['id']; ?>" class="btn btn-sm btn-outline-danger" onclick="return confirm('Delete?')"><i class="bi bi-trash"></i></a>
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
