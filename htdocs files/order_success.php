<?php
include 'auth.php';
include 'config.php';
$id = (int)($_GET['id'] ?? 0);
$order = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM orders WHERE id=$id"));
if (!$order) die("Order not found.");
?>
<!DOCTYPE html>
<html><head>
<meta charset="UTF-8"><title>Order Placed</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head><body class="bg-light">
<?php include 'navbar.php'; ?>
<div class="container mt-5">
    <div class="alert alert-success">
        <h4>Thank you, <?= htmlspecialchars($order['customer_name']) ?>!</h4>
        <p>Your order <strong>#<?= $order['id'] ?></strong> has been placed.</p>
        <p>Total paid: <strong>Rp <?= number_format($order['total'] - $order['discount'],0,',','.') ?></strong></p>
        <a href="index.php" class="btn btn-primary">Back to menu</a>
    </div>
</div>
</body></html>