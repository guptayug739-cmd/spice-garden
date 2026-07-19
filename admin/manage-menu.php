<?php
session_start();
if (!isset($_SESSION['admin_id'])) { header('Location: index.php'); exit; }
require_once '../config/database.php';

$error = $success = '';

if (isset($_GET['delete'])) {
    $pdo->prepare("DELETE FROM menu_items WHERE id = ?")->execute([$_GET['delete']]);
    $success = 'Item deleted successfully';
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = $_POST['name'];
    $category_id = $_POST['category_id'];
    $price = $_POST['price'];
    $description = $_POST['description'] ?? '';
    $status = $_POST['status'] ?? 'available';
    if (isset($_POST['id']) && $_POST['id'] > 0) {
        $pdo->prepare("UPDATE menu_items SET name=?, category_id=?, price=?, description=?, status=? WHERE id=?")->execute([$name, $category_id, $price, $description, $status, $_POST['id']]);
        $success = 'Item updated successfully';
    } else {
        $pdo->prepare("INSERT INTO menu_items (name, category_id, price, description, status) VALUES (?,?,?,?,?)")->execute([$name, $category_id, $price, $description, $status]);
        $success = 'Item added successfully';
    }
}

$edit_item = null;
if (isset($_GET['edit'])) {
    $edit_item = $pdo->prepare("SELECT * FROM menu_items WHERE id = ?");
    $edit_item->execute([$_GET['edit']]);
    $edit_item = $edit_item->fetch();
}

$categories = $pdo->query("SELECT * FROM categories")->fetchAll();
$menu_items = $pdo->query("SELECT m.*, c.name as cat_name FROM menu_items m JOIN categories c ON m.category_id = c.id ORDER BY c.name, m.name")->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Menu - Spice Garden</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
<div class="d-flex">
    <?php include 'sidebar.php'; ?>
    <div class="main-content flex-grow-1 p-4">
        <h3 class="fw-bold mb-4">Manage Menu</h3>
        <?php if ($success): ?><div class="alert alert-success py-2"><?php echo $success; ?></div><?php endif; ?>
        <?php if ($error): ?><div class="alert alert-danger py-2"><?php echo $error; ?></div><?php endif; ?>

        <div class="card border-0 shadow-sm mb-4">
            <div class="card-body">
                <h5 class="fw-bold mb-3"><?php echo $edit_item ? 'Edit Item' : 'Add New Item'; ?></h5>
                <form method="post" class="row g-2">
                    <input type="hidden" name="id" value="<?php echo $edit_item['id'] ?? 0; ?>">
                    <div class="col-md-3">
                        <input type="text" name="name" class="form-control" placeholder="Item Name" value="<?php echo $edit_item['name'] ?? ''; ?>" required>
                    </div>
                    <div class="col-md-2">
                        <select name="category_id" class="form-select" required>
                            <option value="">Category</option>
                            <?php foreach ($categories as $cat): ?>
                                <option value="<?php echo $cat['id']; ?>" <?php echo ($edit_item && $edit_item['category_id'] == $cat['id']) ? 'selected' : ''; ?>><?php echo $cat['name']; ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-md-2">
                        <input type="number" step="0.01" name="price" class="form-control" placeholder="Price" value="<?php echo $edit_item['price'] ?? ''; ?>" required>
                    </div>
                    <div class="col-md-3">
                        <input type="text" name="description" class="form-control" placeholder="Description (optional)" value="<?php echo $edit_item['description'] ?? ''; ?>">
                    </div>
                    <div class="col-md-2">
                        <button type="submit" class="btn btn-warning w-100"><?php echo $edit_item ? 'Update' : 'Add Item'; ?></button>
                    </div>
                </form>
            </div>
        </div>

        <div class="card border-0 shadow-sm">
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover align-middle">
                        <thead class="table-dark">
                            <tr><th>ID</th><th>Name</th><th>Category</th><th>Price</th><th>Status</th><th>Actions</th></tr>
                        </thead>
                        <tbody>
                            <?php foreach ($menu_items as $item): ?>
                            <tr>
                                <td><?php echo $item['id']; ?></td>
                                <td><strong><?php echo $item['name']; ?></strong></td>
                                <td><?php echo $item['cat_name']; ?></td>
                                <td class="text-warning fw-bold">₹<?php echo $item['price']; ?></td>
                                <td><span class="badge bg-<?php echo $item['status'] == 'available' ? 'success' : 'danger'; ?>"><?php echo $item['status']; ?></span></td>
                                <td>
                                    <a href="manage-menu.php?edit=<?php echo $item['id']; ?>" class="btn btn-sm btn-outline-warning"><i class="bi bi-pencil"></i></a>
                                    <a href="manage-menu.php?delete=<?php echo $item['id']; ?>" class="btn btn-sm btn-outline-danger" onclick="return confirm('Delete this item?')"><i class="bi bi-trash"></i></a>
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
