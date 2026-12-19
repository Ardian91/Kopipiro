<?php // navbar.php — include right after <body> ?>
<?php $cartCount = array_sum($_SESSION['cart'] ?? []); ?>
<nav class="navbar navbar-dark bg-dark">
    <div class="container">
        <a class="navbar-brand" href="index.php">☕ Kopipiro</a>
        <div class="d-flex align-items-center gap-2">
            <?php if (is_logged_in()): ?>
                <?php if (is_owner() || is_admin()): ?>
                    <a href="products.php" class="btn btn-outline-light btn-sm">Products</a>
                    <a href="users.php"    class="btn btn-outline-light btn-sm">Users</a>
                <?php endif; ?>
                <?php if (is_owner()): ?>
                    <a href="reports.php"  class="btn btn-outline-light btn-sm">Reports</a>
                <?php endif; ?>
                <?php if (is_cashier()): ?>
                    <a href="cashier_orders.php" class="btn btn-outline-light btn-sm">My Orders</a>
                <?php endif; ?>

                <a href="cart.php" class="btn btn-outline-light btn-sm">
                    Cart <span class="badge bg-warning text-dark"><?= $cartCount ?></span>
                </a>
                <span class="text-white small">
                    <?= htmlspecialchars($_SESSION['username']) ?>
                    <span class="badge bg-secondary"><?= $_SESSION['role'] ?></span>
                </span>
                <a href="logout.php" class="btn btn-danger btn-sm">Logout</a>
            <?php else: ?>
                <a href="cart.php" class="btn btn-outline-light btn-sm">
                    Cart <span class="badge bg-warning text-dark"><?= $cartCount ?></span>
                </a>
                <a href="login.php"    class="btn btn-outline-light btn-sm">Login</a>
                <a href="register.php" class="btn btn-warning btn-sm">Register</a>
            <?php endif; ?>
        </div>
    </div>
</nav>