<?php
$page_title = 'Spice Garden Restaurant - Multi-cuisine Restaurant in Noida';
$base_path = '';
require_once 'config/database.php';
require_once 'includes/header.php';
?>

<section class="hero-section text-white d-flex align-items-center">
    <div class="container text-center">
        <h1 class="display-3 fw-bold mb-3">Welcome to <span class="text-warning">Spice Garden</span></h1>
        <p class="lead mb-4">Experience the finest multi-cuisine dining in Noida | 11:00 AM – 11:00 PM</p>
        <div class="d-flex justify-content-center gap-3 flex-wrap">
            <a href="customer/menu.php" class="btn btn-warning btn-lg px-4"><i class="fas fa-utensils me-2"></i>Order Online</a>
            <a href="qr-menu/" class="btn btn-outline-light btn-lg px-4"><i class="fas fa-qrcode me-2"></i>QR Menu</a>
            <a href="customer/register.php" class="btn btn-success btn-lg px-4"><i class="fas fa-user-plus me-2"></i>Sign Up</a>
        </div>
    </div>
</section>

<section class="py-5 bg-light">
    <div class="container">
        <div class="row text-center g-4">
            <div class="col-md-3 col-6">
                <div class="card border-0 shadow h-100 py-4">
                    <div class="card-body">
                        <i class="fas fa-search display-5 text-warning mb-3"></i>
                        <h5>Browse Menu</h5>
                        <p class="text-muted small">Explore our wide range of cuisines</p>
                    </div>
                </div>
            </div>
            <div class="col-md-3 col-6">
                <div class="card border-0 shadow h-100 py-4">
                    <div class="card-body">
                        <i class="fas fa-shopping-cart display-5 text-warning mb-3"></i>
                        <h5>Order Online</h5>
                        <p class="text-muted small">Easy ordering & secure checkout</p>
                    </div>
                </div>
            </div>
            <div class="col-md-3 col-6">
                <div class="card border-0 shadow h-100 py-4">
                    <div class="card-body">
                        <i class="fas fa-truck display-5 text-warning mb-3"></i>
                        <h5>Fast Delivery</h5>
                        <p class="text-muted small">Track your order in real time</p>
                    </div>
                </div>
            </div>
            <div class="col-md-3 col-6">
                <div class="card border-0 shadow h-100 py-4">
                    <div class="card-body">
                        <i class="fas fa-star display-5 text-warning mb-3"></i>
                        <h5>Rate & Review</h5>
                        <p class="text-muted small">Share your dining experience</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="py-5">
    <div class="container">
        <h2 class="text-center mb-5 fw-bold">Our <span class="text-warning">Popular</span> Menu</h2>
        <?php
        $categories = $pdo->query("SELECT * FROM categories")->fetchAll();
        foreach ($categories as $cat):
            $items = $pdo->prepare("SELECT * FROM menu_items WHERE category_id = ? AND status = 'available' LIMIT 4");
            $items->execute([$cat['id']]);
            if ($items->rowCount() == 0) continue;
        ?>
        <div class="mb-5">
            <h4 class="mb-3 border-bottom pb-2"><?php echo $cat['name']; ?></h4>
            <div class="row g-3">
                <?php while ($item = $items->fetch()): ?>
                <div class="col-md-3 col-6">
                    <div class="card menu-card h-100 border-0 shadow-sm">
                        <div class="card-body text-center">
                            <div class="menu-icon mb-2">
                                <i class="fas fa-utensils text-warning fs-1"></i>
                            </div>
                            <h6 class="fw-bold"><?php echo $item['name']; ?></h6>
                            <p class="text-warning fw-bold mb-2">₹<?php echo $item['price']; ?></p>
                            <a href="customer/cart.php?add=<?php echo $item['id']; ?>" class="btn btn-sm btn-outline-warning w-100">Add to Cart</a>
                        </div>
                    </div>
                </div>
                <?php endwhile; ?>
            </div>
        </div>
        <?php endforeach; ?>
        <div class="text-center mt-4">
            <a href="customer/menu.php" class="btn btn-warning btn-lg px-5">View Full Menu</a>
        </div>
    </div>
</section>

<section class="py-5 bg-dark text-white">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-md-6">
                <h2 class="fw-bold mb-3">Dine-In? Scan Our QR Code Menu</h2>
                <p class="lead mb-4">No waiting. Just scan, order, and enjoy your meal at Spice Garden.</p>
                <a href="qr-menu/" class="btn btn-warning btn-lg"><i class="fas fa-qrcode me-2"></i>Scan QR Menu</a>
            </div>
            <div class="col-md-6 text-center">
                <i class="fas fa-qrcode text-warning" style="font-size: 12rem; opacity: 0.8;"></i>
            </div>
        </div>
    </div>
</section>

<section class="py-5">
    <div class="container">
        <h2 class="text-center mb-4 fw-bold">What Our <span class="text-warning">Customers</span> Say</h2>
        <div class="row g-4">
            <?php
            $reviews = $pdo->query("SELECT r.*, c.name FROM reviews r JOIN customers c ON r.customer_id = c.id ORDER BY r.created_at DESC LIMIT 4");
            if ($reviews->rowCount() > 0):
                while ($rev = $reviews->fetch()):
            ?>
            <div class="col-md-3">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body">
                        <div class="text-warning mb-2">
                            <?php for ($i = 1; $i <= 5; $i++): ?>
                                <i class="bi bi-star<?php echo $i <= $rev['rating'] ? '-fill' : ''; ?>"></i>
                            <?php endfor; ?>
                        </div>
                        <p class="small mb-2">"<?php echo htmlspecialchars($rev['comment'] ?? 'Great food!'); ?>"</p>
                        <p class="fw-bold mb-0 small">- <?php echo htmlspecialchars($rev['name']); ?></p>
                    </div>
                </div>
            </div>
            <?php
                endwhile;
            else:
            ?>
            <div class="col-12 text-center text-muted">
                <p>No reviews yet. Be the first to review!</p>
            </div>
            <?php endif; ?>
        </div>
    </div>
</section>

<footer class="bg-dark text-white py-4">
    <div class="container">
        <div class="row g-4">
            <div class="col-md-4">
                <h5 class="fw-bold text-warning"><i class="fas fa-utensils me-2"></i>Spice Garden</h5>
                <p class="small text-white-50">Multi-cuisine Restaurant<br>Noida, Uttar Pradesh<br>Est. 2019</p>
                <p class="small text-white-50 mb-0"><span class="text-white">Owner:</span> Rahul Sharma</p>
            </div>
            <div class="col-md-4">
                <h6 class="fw-bold">Contact</h6>
                <p class="small text-white-50 mb-1"><i class="fas fa-phone me-2"></i>+91 98765 43210</p>
                <p class="small text-white-50 mb-1"><i class="fas fa-envelope me-2"></i>contact@spicegarden.com</p>
                <p class="small text-white-50 mb-1"><i class="fas fa-clock me-2"></i>11:00 AM – 11:00 PM</p>
                <p class="small text-white-50 mb-0"><i class="fas fa-map-marker-alt me-2"></i>Noida, Uttar Pradesh</p>
            </div>
            <div class="col-md-4">
                <h6 class="fw-bold">Quick Links</h6>
                <a href="customer/menu.php" class="d-block small text-white-50 text-decoration-none mb-1">Menu</a>
                <a href="customer/cart.php" class="d-block small text-white-50 text-decoration-none mb-1">Cart</a>
                <a href="customer/login.php" class="d-block small text-white-50 text-decoration-none">Login</a>
            </div>
        </div>
        <hr class="my-3">
        <p class="text-center text-white-50 small mb-0">&copy; 2026 Spice Garden Restaurant. All rights reserved.</p>
        <p class="text-center text-white-50 small mb-0 mt-1">This project is made by Yug Gupta</p>
    </div>
</footer>

<?php require_once 'includes/footer.php'; ?>
