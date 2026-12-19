<?php
// cashier_orders.php
include 'auth.php';
include 'config.php';
require_cashier();

$uid = $_SESSION['user_id'];

if (isset($_POST['claim'])) {
    $oid = (int)$_POST['order_id'];
    $stmt = mysqli_prepare($conn,
        "UPDATE orders SET cashier_id = ? WHERE id = ? AND cashier_id IS NULL");
    mysqli_stmt_bind_param($stmt, "ii", $uid, $oid);
    mysqli_stmt_execute($stmt);
    header("Location: cashier_orders.php"); exit;
}

if (isset($_POST['status'], $_POST['order_id'])) {
    $oid    = (int)$_POST['order_id'];
    $status = $_POST['status'];
    $allowed = ['pending','preparing','ready','completed','cancelled'];
    if (in_array($status, $allowed, true)) {
        $stmt = mysqli_prepare($conn,
            "UPDATE orders SET status = ? WHERE id = ? AND cashier_id = ?");
        mysqli_stmt_bind_param($stmt, "sii", $status, $oid, $uid);
        mysqli_stmt_execute($stmt);
    }
    header("Location: cashier_orders.php"); exit;
}

$mine = mysqli_query($conn,
    "SELECT * FROM orders WHERE cashier_id = $uid ORDER BY created_at DESC");
$pool = mysqli_query($conn,
    "SELECT * FROM orders WHERE cashier_id IS NULL AND status='pending' ORDER BY created_at ASC");
?>
<!DOCTYPE html>
<html><head>
<meta charset="UTF-8"><title>My Orders — Cashier</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head><body class="bg-light">
<?php include 'navbar.php'; ?>
<div class="container mt-4">
    <h3>My Assigned Orders</h3>
    <table class="table table-bordered">
        <thead class="table-dark">
            <tr><th>#</th><th>Customer</th><th>Paid</th><th>Status</th><th>Action</th></tr>
        </thead>
        <tbody>
        <?php while ($o = mysqli_fetch_assoc($mine)): ?>
            <tr>
                <td><?= $o['id'] ?></td>
                <td><?= htmlspecialchars($o['customer_name']) ?></td>
                <td>Rp <?= number_format($o['total'] - $o['discount'],0,',','.') ?></td>
                <td><span class="badge bg-info"><?= $o['status'] ?></span></td>
                <td>
                    <form method="POST" class="d-flex gap-1">
                        <input type="hidden" name="order_id" value="<?= $o['id'] ?>">
                        <select name="status" class="form-select form-select-sm" style="width:auto">
                            <?php foreach (['pending','preparing','ready','completed','cancelled'] as $s): ?>
                                <option <?= $o['status']===$s?'selected':'' ?>><?= $s ?></option>
                            <?php endforeach; ?>
                        </select>
                        <button class="btn btn-sm btn-primary">Update</button>
                    </form>
                </td>
            </tr>
        <?php endwhile; ?>
        </tbody>
    </table>

    <h4 class="mt-4">Unassigned Pending Orders</h4>
    <table class="table table-striped">
        <thead class="table-secondary">
            <tr><th>#</th><th>Customer</th><th>Paid</th><th></th></tr>
        </thead>
        <tbody>
        <?php while ($o = mysqli_fetch_assoc($pool)): ?>
            <tr>
                <td><?= $o['id'] ?></td>
                <td><?= htmlspecialchars($o['customer_name']) ?></td>
                <td>Rp <?= number_format($o['total'] - $o['discount'],0,',','.') ?></td>
                <td>
                    <form method="POST">
                        <input type="hidden" name="order_id" value="<?= $o['id'] ?>">
                        <button name="claim" class="btn btn-sm btn-success">Claim</button>
                    </form>
                </td>
            </tr>
        <?php endwhile; ?>
        </tbody>
    </table>
</div>
</body></html>