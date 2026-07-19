<div class="sidebar bg-dark text-white" style="width: 250px; min-height: 100vh;">
    <div class="p-3 border-bottom border-secondary">
        <h5 class="fw-bold text-warning mb-0"><i class="fas fa-utensils me-2"></i>Spice Garden</h5>
        <small class="text-muted">Admin Panel</small>
    </div>
    <ul class="nav flex-column p-3">
        <li class="nav-item"><a href="dashboard.php" class="nav-link text-white <?php echo basename($_SERVER['PHP_SELF']) == 'dashboard.php' ? 'active bg-warning text-dark rounded' : ''; ?>"><i class="bi bi-speedometer2 me-2"></i>Dashboard</a></li>
        <li class="nav-item"><a href="manage-menu.php" class="nav-link text-white <?php echo basename($_SERVER['PHP_SELF']) == 'manage-menu.php' ? 'active bg-warning text-dark rounded' : ''; ?>"><i class="bi bi-menu-app me-2"></i>Manage Menu</a></li>
        <li class="nav-item"><a href="manage-orders.php" class="nav-link text-white <?php echo basename($_SERVER['PHP_SELF']) == 'manage-orders.php' ? 'active bg-warning text-dark rounded' : ''; ?>"><i class="bi bi-truck me-2"></i>Manage Orders</a></li>
        <li class="nav-item"><a href="manage-customers.php" class="nav-link text-white <?php echo basename($_SERVER['PHP_SELF']) == 'manage-customers.php' ? 'active bg-warning text-dark rounded' : ''; ?>"><i class="bi bi-people me-2"></i>Customers</a></li>
        <li class="nav-item"><a href="manage-coupons.php" class="nav-link text-white <?php echo basename($_SERVER['PHP_SELF']) == 'manage-coupons.php' ? 'active bg-warning text-dark rounded' : ''; ?>"><i class="bi bi-ticket me-2"></i>Coupons</a></li>
        <li class="nav-item"><a href="manage-employees.php" class="nav-link text-white <?php echo basename($_SERVER['PHP_SELF']) == 'manage-employees.php' ? 'active bg-warning text-dark rounded' : ''; ?>"><i class="bi bi-person-badge me-2"></i>Employees</a></li>
        <li class="nav-item"><a href="reports.php" class="nav-link text-white <?php echo basename($_SERVER['PHP_SELF']) == 'reports.php' ? 'active bg-warning text-dark rounded' : ''; ?>"><i class="bi bi-bar-chart me-2"></i>Reports</a></li>
        <li class="nav-item"><a href="settings.php" class="nav-link text-white <?php echo basename($_SERVER['PHP_SELF']) == 'settings.php' ? 'active bg-warning text-dark rounded' : ''; ?>"><i class="bi bi-gear me-2"></i>Settings</a></li>
        <li class="nav-item mt-3"><a href="logout.php" class="nav-link text-danger"><i class="bi bi-box-arrow-right me-2"></i>Logout</a></li>
    </ul>
</div>
