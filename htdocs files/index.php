<?php
// index.php
include 'auth.php';
include 'config.php';

$cat = $_GET['cat'] ?? '';
$sql = "SELECT id, name, description, price, url_image, category, rating
        FROM product
        WHERE is_active = 1";
if ($cat !== '') {
    $catSafe = mysqli_real_escape_string($conn, $cat);
    $sql .= " AND category = '$catSafe'";
}
$sql .= " ORDER BY category, name";
$products   = mysqli_query($conn, $sql);
$categories = mysqli_query($conn, "SELECT DISTINCT category FROM product WHERE is_active=1 ORDER BY category");
$isCustomer = is_logged_in() && is_customer();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kopipiro — Menu</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <?php include 'navbar.php'; ?>

    <div class="container mt-4">
        <div class="d-flex flex-wrap gap-2 mb-3">
            <a href="index.php" class="btn btn-sm <?= $cat===''?'btn-dark':'btn-outline-dark' ?>">All</a>
            <?php while ($c = mysqli_fetch_assoc($categories)): ?>
                <a href="index.php?cat=<?= urlencode($c['category']) ?>"
                   class="btn btn-sm <?= $cat===$c['category']?'btn-dark':'btn-outline-dark' ?>">
                    <?= htmlspecialchars($c['category']) ?>
                </a>
            <?php endwhile; ?>
        </div>

        <div class="row g-3">
            <?php while ($p = mysqli_fetch_assoc($products)): ?>
                <?php
                $price = (float)$p['price'];
                $final = $isCustomer ? $price * (1 - CUSTOMER_DISCOUNT) : $price;
                ?>
                <div class="col-md-4 col-lg-3">
                    <div class="card h-100 shadow-sm">
                        <img src="<?= htmlspecialchars($p['url_image']) ?>"
                             class="card-img-top" style="height:180px;object-fit:cover" alt="">
                        <div class="card-body d-flex flex-column">
                            <span class="badge bg-secondary mb-2 align-self-start">
                                <?= htmlspecialchars($p['category']) ?>
                            </span>
                            <h6 class="card-title"><?= htmlspecialchars($p['name']) ?></h6>
                            <p class="card-text small text-muted flex-grow-1">
                                <?= htmlspecialchars($p['description'] ?? '') ?>
                            </p>
                            <div class="mb-2 small">⭐ <?= number_format((float)$p['rating'], 1) ?></div>
                            <div class="mb-2">
                                <?php if ($isCustomer): ?>
                                    <small class="text-muted"><s>Rp <?= number_format($price,0,',','.') ?></s></small><br>
                                    <strong class="text-success">Rp <?= number_format($final,0,',','.') ?></strong>
                                    <small class="text-success">(-10%)</small>
                                <?php else: ?>
                                    <strong>Rp <?= number_format($price,0,',','.') ?></strong>
                                    <?php if (!is_logged_in()): ?>
                                        <br><small class="text-muted">Login as customer for 10% off</small>
                                    <?php endif; ?>
                                <?php endif; ?>
                            </div>
                            <form method="POST" action="cart.php" class="d-grid">
                                <input type="hidden" name="product_id" value="<?= $p['id'] ?>">
                                <input type="hidden" name="action" value="add">
                                <button class="btn btn-primary btn-sm">+ Add to Cart</button>
                            </form>
                        </div>
                    </div>
                </div>
            <?php endwhile; ?>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
