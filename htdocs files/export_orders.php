<?php
// export_orders.php — owner only
include 'auth.php';
include 'config.php';
require_owner();

header("Content-Type: application/vnd.ms-excel");
header("Content-Disposition: attachment; filename=Kopipiro_Orders.xls");
header("Pragma: no-cache");
header("Expires: 0");

$res = mysqli_query($conn,
    "SELECT o.id, o.created_at, o.customer_name, o.total, o.discount,
            o.status, c.username AS cashier
     FROM orders o LEFT JOIN users c ON c.id = o.cashier_id
     ORDER BY o.created_at DESC");
?>
<table border="1">
    <thead>
        <tr>
            <th>Order #</th><th>Date</th><th>Customer</th>
            <th>Total</th><th>Discount</th><th>Paid</th>
            <th>Status</th><th>Cashier</th>
        </tr>
    </thead>
    <tbody>
    <?php while ($o = mysqli_fetch_assoc($res)): ?>
        <tr>
            <td><?= $o['id'] ?></td>
            <td><?= $o['created_at'] ?></td>
            <td><?= htmlspecialchars($o['customer_name']) ?></td>
            <td><?= $o['total'] ?></td>
            <td><?= $o['discount'] ?></td>
            <td><?= $o['total'] - $o['discount'] ?></td>
            <td><?= $o['status'] ?></td>
            <td><?= htmlspecialchars($o['cashier'] ?? '') ?></td>
        </tr>
    <?php endwhile; ?>
    </tbody>
</table>