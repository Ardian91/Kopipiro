<?php
// cart.php
include 'auth.php';
include 'config.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';

    if ($action === 'add' && isset($_POST['product_id'])) {
        $pid = (int)$_POST['product_id'];
        $_SESSION['cart'][$pid] = ($_SESSION['cart'][$pid] ?? 0) + 1;
        header("Location: cart.php"); exit;
    }
    if ($action === 'update') {
        foreach ($_POST['qty'] ?? [] as $pid => $q) {
            $q = (int)$q;
            if ($q <= 0) unset($_SESSION['cart'][$pid]);
            else         $_SESSION['cart'][$pid] = $q;
        }
        header("Location: cart.php"); exit;
    }
    if ($action === 'remove' && isset($_POST['product_id'])) {
        unset($_SESSION['cart'][(int)$_POST['product_id']]);
        header("Location: cart.php"); exit;
    }
    if ($action === 'checkout') {
        $cart = $_SESSION['cart'] ?? [];
        if (!$cart) { header("Location: cart.php"); exit; }

        $customerName = trim($_POST['customer_name'] ?? '');
        if ($customerName === '') {
            $customerName = $_SESSION['username'] ?? 'Guest';
        }
        $isCustomer = is_logged_in() && is_customer();
        $userId     = is_logged_in() ? $_SESSION['user_id'] : null;

        // Build line items + totals
        $total = 0; $items = [];
        $ids = implode(',', array_map('intval', array_keys($cart)));
        $res = mysqli_query($conn, "SELECT id, price FROM product WHERE id IN ($ids)");
        while ($p = mysqli_fetch_assoc($res)) {
            $qty   = (int)$cart[$p['id']];
            $unit  = (float)$p['price'];
            $line  = $unit * $qty;
            $total += $line;
            $items[] = ['pid'=>(int)$p['id'],'qty'=>$qty,'unit'=>$unit,'line'=>$line];
        }
        $discount = $isCustomer ? $total * CUSTOMER_DISCOUNT : 0;

        mysqli_begin_transaction($conn);
        try {
            $stmt = mysqli_prepare($conn,
                "INSERT INTO orders (user_id, customer_name, total, discount, status)
                 VALUES (?, ?, ?, ?, 'pending')");
            mysqli_stmt_bind_param($stmt, "isdd",
                $userId, $customerName, $total, $discount);
            mysqli_stmt_execute($stmt);
            $orderId = mysqli_insert_id($conn);

            $itemStmt = mysqli_prepare($conn,
                "INSERT INTO order_items (order_id, product_id, qty, unit_price, line_total)
                 VALUES (?, ?, ?, ?, ?)");
            foreach ($items as $it) {
                $lineTotal = $isCustomer ? $it['line'] * (1 - CUSTOMER_DISCOUNT) : $it['line'];
                mysqli_stmt_bind_param($itemStmt, "iiidd",
                    $orderId, $it['pid'], $it['qty'], $it['unit'], $lineTotal);
                mysqli_stmt_execute($itemStmt);
            }
            mysqli_commit($conn);
            unset($_SESSION['cart']);
            header("Location: order_success.php?id=" . $orderId); exit;
        } catch (Exception $e) {
            mysqli_rollback($conn);
            die("Checkout failed: " . $e->getMessage());
        }
    }
}

$cart  = $_SESSION['cart'] ?? [];
$items = []; $total = 0;
if ($cart) {
    $ids = implode(',', array_map('intval', array_keys($cart)));
    $res = mysqli_query($conn, "SELECT id, name, price, url_image FROM product WHERE id IN ($ids)");
    while ($row = mysqli_fetch_assoc($res)) {
        $qty   = (int)$cart[$row['id']];
        $line  = $row['price'] * $qty;
        $total += $line;
        $items[] = ['product'=>$row,'qty'=>$qty,'line'=>$line];
    }
}
$isCustomer = is_logged_in() && is_customer();
$discount   = $isCustomer ? $total * CUSTOMER_DISCOUNT : 0;
$grand      = $total - $discount;
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Cart & Checkout</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<?php include 'navbar.php'; ?>
<div class="container mt-4">
    <h3 class="mb-3">Your Cart</h3>

    <?php if (!$items): ?>
        <div class="alert alert-info">Your cart is empty. <a href="index.php">Browse menu</a>.</div>
    <?php else: ?>
        <form method="POST">
            <input type="hidden" name="action" value="update">
            <table class="table table-bordered align-middle">
                <thead class="table-dark">
                    <tr><th>Product</th><th>Price</th><th>Qty</th><th>Subtotal</th><th></th></tr>
                </thead>
                <tbody>
                <?php foreach ($items as $it): ?>
                    <tr>
                        <td>
                            <img src="<?= htmlspecialchars($it['product']['url_image']) ?>" width="50" class="me-2">
                            <?= htmlspecialchars($it['product']['name']) ?>
                        </td>
                        <td>Rp <?= number_format($it['product']['price'],0,',','.') ?></td>
                        <td style="width:120px">
                            <input type="number" name="qty[<?= $it['product']['id'] ?>]"
                                   value="<?= $it['qty'] ?>" min="0" class="form-control form-control-sm">
                        </td>
                        <td>Rp <?= number_format($it['line'],0,',','.') ?></td>
                        <td>
                            <button form="rm<?= $it['product']['id'] ?>" class="btn btn-sm btn-outline-danger">✕</button>
                        </td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
            <button class="btn btn-secondary btn-sm">Update quantities</button>
        </form>

        <?php foreach ($items as $it): ?>
            <form id="rm<?= $it['product']['id'] ?>" method="POST" style="display:none">
                <input type="hidden" name="action" value="remove">
                <input type="hidden" name="product_id" value="<?= $it['product']['id'] ?>">
            </form>
        <?php endforeach; ?>

        <div class="card mt-3">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <span>Subtotal</span><span>Rp <?= number_format($total,0,',','.') ?></span>
                </div>
                <div class="d-flex justify-content-between text-success">
                    <span>Customer discount (10%)</span>
                    <span>- Rp <?= number_format($discount,0,',','.') ?></span>
                </div>
                <hr>
                <div class="d-flex justify-content-between fw-bold fs-5">
                    <span>Total</span><span>Rp <?= number_format($grand,0,',','.') ?></span>
                </div>

                <?php if (!$isCustomer): ?>
                    <div class="alert alert-warning mt-3 mb-0 small">
                        <?php if (is_logged_in()): ?>
                            You're logged in as <strong><?= $_SESSION['role'] ?></strong>.
                            Only <strong>customer</strong> accounts get the 10% discount.
                        <?php else: ?>
                            <a href="login.php">Login as a customer</a> to get 10% off your order.
                        <?php endif; ?>
                    </div>
                <?php endif; ?>

                <form method="POST" class="mt-3">
                    <input type="hidden" name="action" value="checkout">
                    <div class="mb-3">
                        <label class="form-label">Name for the order</label>
                        <input type="text" name="customer_name" class="form-control"
                               value="<?= htmlspecialchars($_SESSION['username'] ?? '') ?>"
                               placeholder="Guest" required>
                    </div>
                    <button class="btn btn-success w-100">Place Order</button>
                </form>
            </div>
        </div>
    <?php endif; ?>
</div>
</body>
</html>