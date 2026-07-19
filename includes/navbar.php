<nav class="navbar navbar-expand-lg navbar-dark bg-dark shadow-sm">
    <div class="container">
        <a class="navbar-brand d-flex align-items-center" href="<?php echo $base_path ?? '../'; ?>index.php">
            <i class="fas fa-utensils me-2 text-warning"></i>
            <span class="fw-bold">Spice Garden</span>
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto">
                <li class="nav-item"><a class="nav-link" href="<?php echo $base_path ?? '../'; ?>index.php">Home</a></li>
                <li class="nav-item"><a class="nav-link" href="<?php echo $base_path ?? '../'; ?>customer/menu.php">Menu</a></li>
                <?php if (isset($_SESSION['user_id'])): ?>
                    <li class="nav-item"><a class="nav-link" href="<?php echo $base_path ?? '../'; ?>customer/orders.php">My Orders</a></li>
                    <li class="nav-item"><a class="nav-link position-relative" href="<?php echo $base_path ?? '../'; ?>customer/cart.php">
                        <i class="bi bi-cart"></i> Cart
                        <?php $count = getCartCount(); if ($count > 0): ?>
                            <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger"><?php echo $count; ?></span>
                        <?php endif; ?>
                    </a></li>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown">
                            <i class="bi bi-person-circle"></i> <?php echo $_SESSION['user_name']; ?>
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end">
                            <li><a class="dropdown-item" href="<?php echo $base_path ?? '../'; ?>customer/orders.php">My Orders</a></li>
                            <li><hr class="dropdown-divider"></li>
                            <li><a class="dropdown-item text-danger" href="<?php echo $base_path ?? '../'; ?>customer/logout.php">Logout</a></li>
                        </ul>
                    </li>
                <?php else: ?>
                    <li class="nav-item"><a class="nav-link position-relative" href="<?php echo $base_path ?? '../'; ?>customer/cart.php">
                        <i class="bi bi-cart"></i> Cart
                        <?php $count = getCartCount(); if ($count > 0): ?>
                            <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger"><?php echo $count; ?></span>
                        <?php endif; ?>
                    </a></li>
                    <li class="nav-item"><a class="nav-link" href="<?php echo $base_path ?? '../'; ?>customer/login.php">Login</a></li>
                    <li class="nav-item"><a class="nav-link" href="<?php echo $base_path ?? '../'; ?>customer/register.php">Register</a></li>
                <?php endif; ?>
            </ul>
        </div>
    </div>
</nav>
