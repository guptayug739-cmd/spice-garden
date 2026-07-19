<?php
$page_title = 'QR Menu - Spice Garden';
$base_path = '../';
require_once '../config/database.php';
$hide_navbar = true;
require_once '../includes/header.php';

$categories = $pdo->query("SELECT * FROM categories")->fetchAll();
?>
<style>
body { background: #f8f9fa; }
.qr-header { background: linear-gradient(135deg, #1a1a2e, #16213e); color: white; padding: 2rem 0; text-align: center; }
.qr-header h1 { font-size: 1.8rem; margin-bottom: 0.3rem; }
.qr-header p { margin-bottom: 0; opacity: 0.8; font-size: 0.9rem; }
.category-tabs { position: sticky; top: 0; z-index: 100; background: white; padding: 0.5rem 0; border-bottom: 1px solid #dee2e6; overflow-x: auto; white-space: nowrap; }
.category-tabs .btn { margin: 0 0.2rem; }
.menu-item-card { border: none; border-radius: 10px; }
.menu-item-card .card-body { padding: 0.8rem; }
.menu-item-card .price { color: #ffc107; font-weight: bold; font-size: 1.1rem; }
@media (max-width: 576px) { .qr-header { padding: 1.5rem 0; } }
</style>

<div class="qr-header">
    <div class="container">
        <i class="fas fa-utensils text-warning fs-1 mb-2"></i>
        <h1 class="fw-bold">Spice Garden</h1>
        <p>Multi-cuisine Restaurant | Noida, Uttar Pradesh</p>
        <p><i class="bi bi-clock me-1"></i>11:00 AM – 11:00 PM</p>
    </div>
</div>

<div class="category-tabs">
    <div class="container d-flex gap-1">
        <a href="#all" class="btn btn-warning btn-sm fw-bold" onclick="filterItems('all')">All</a>
        <?php foreach ($categories as $cat): ?>
            <a href="#<?php echo $cat['slug']; ?>" class="btn btn-outline-warning btn-sm" onclick="filterItems('<?php echo $cat['slug']; ?>')"><?php echo $cat['name']; ?></a>
        <?php endforeach; ?>
    </div>
</div>

<div class="container py-3">
    <?php foreach ($categories as $cat):
        $items = $pdo->prepare("SELECT * FROM menu_items WHERE category_id = ? AND status = 'available'");
        $items->execute([$cat['id']]);
        if ($items->rowCount() == 0) continue;
    ?>
    <div class="category-section mb-4" data-category="<?php echo $cat['slug']; ?>">
        <h5 class="fw-bold border-bottom pb-2 mb-3"><?php echo $cat['name']; ?></h5>
        <div class="row g-2">
            <?php while ($item = $items->fetch()): ?>
            <div class="col-6">
                <div class="card menu-item-card shadow-sm">
                    <div class="card-body d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="mb-0 fw-bold"><?php echo $item['name']; ?></h6>
                            <span class="price">₹<?php echo $item['price']; ?></span>
                        </div>
                        <a href="../customer/cart.php?add=<?php echo $item['id']; ?>" class="btn btn-warning btn-sm"><i class="bi bi-plus"></i></a>
                    </div>
                </div>
            </div>
            <?php endwhile; ?>
        </div>
    </div>
    <?php endforeach; ?>
</div>

<div class="text-center py-3 bg-light">
    <p class="small text-muted mb-0">Scan this QR code to view menu on your phone</p>
    <p class="small text-muted">Spice Garden Restaurant | Est. 2019</p>
</div>

<script>
function filterItems(category) {
    document.querySelectorAll('.category-section').forEach(s => {
        s.style.display = (category === 'all' || s.dataset.category === category) ? 'block' : 'none';
    });
}
</script>

<?php require_once '../includes/footer.php'; ?>
