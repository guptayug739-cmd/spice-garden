<?php
$page_title = 'Menu - Spice Garden';
$base_path = '../';
require_once '../config/database.php';

$category_filter = isset($_GET['category']) ? intval($_GET['category']) : 0;
$search = isset($_GET['search']) ? $_GET['search'] : '';

require_once '../includes/header.php';
?>

<div class="container py-4" style="margin-top: 60px;">
    <h2 class="fw-bold mb-4">Our <span class="text-warning">Menu</span></h2>
    <div class="row mb-4">
        <div class="col-md-8">
            <form method="get" class="d-flex gap-2">
                <input type="text" name="search" class="form-control" placeholder="Search food..." value="<?php echo htmlspecialchars($search); ?>">
                <button type="submit" class="btn btn-warning"><i class="bi bi-search"></i></button>
            </form>
        </div>
        <div class="col-md-4">
            <div class="d-flex gap-2">
                <a href="menu.php" class="btn <?php echo $category_filter == 0 ? 'btn-warning' : 'btn-outline-warning'; ?> btn-sm">All</a>
                <?php
                $cats = $pdo->query("SELECT * FROM categories")->fetchAll();
                foreach ($cats as $cat):
                ?>
                <a href="menu.php?category=<?php echo $cat['id']; ?>" class="btn <?php echo $category_filter == $cat['id'] ? 'btn-warning' : 'btn-outline-warning'; ?> btn-sm"><?php echo $cat['name']; ?></a>
                <?php endforeach; ?>
            </div>
        </div>
    </div>

    <?php
    $sql = "SELECT m.*, c.name as cat_name FROM menu_items m JOIN categories c ON m.category_id = c.id WHERE m.status = 'available'";
    $params = [];
    if ($category_filter > 0) {
        $sql .= " AND m.category_id = ?";
        $params[] = $category_filter;
    }
    if ($search) {
        $sql .= " AND m.name LIKE ?";
        $params[] = "%$search%";
    }
    $sql .= " ORDER BY c.name, m.name";
    $items = $pdo->prepare($sql);
    $items->execute($params);
    ?>

    <?php if ($items->rowCount() > 0): ?>
    <div class="row g-3">
        <?php while ($item = $items->fetch()): ?>
        <div class="col-md-3 col-6">
            <div class="card menu-card h-100 border-0 shadow-sm">
                <div class="card-body text-center">
                    <div class="menu-icon mb-2">
                        <i class="fas fa-utensils text-warning fs-1"></i>
                    </div>
                    <span class="badge bg-secondary mb-2"><?php echo $item['cat_name']; ?></span>
                    <h6 class="fw-bold"><?php echo $item['name']; ?></h6>
                    <?php if ($item['description']): ?>
                        <p class="small text-muted"><?php echo $item['description']; ?></p>
                    <?php endif; ?>
                    <p class="text-warning fw-bold mb-2 fs-5">₹<?php echo $item['price']; ?></p>
                    <a href="cart.php?add=<?php echo $item['id']; ?>" class="btn btn-warning w-100 btn-sm"><i class="bi bi-cart-plus"></i> Add</a>
                </div>
            </div>
        </div>
        <?php endwhile; ?>
    </div>
    <?php else: ?>
    <div class="text-center py-5">
        <i class="fas fa-search display-1 text-muted mb-3"></i>
        <p class="text-muted">No menu items found.</p>
    </div>
    <?php endif; ?>
</div>

<?php require_once '../includes/footer.php'; ?>
