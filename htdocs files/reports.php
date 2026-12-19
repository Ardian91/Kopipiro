<?php
// reports.php — owner only
include 'auth.php';
include 'config.php';
require_owner();

$orders = mysqli_query($conn,
    "SELECT o.*, u.username AS customer_username, c.username AS cashier_username
     FROM orders o
     LEFT JOIN users u ON u.id = o.user_id
     LEFT JOIN users c ON c.id = o.cashier_id
     ORDER BY o.created_at DESC");

$chart = mysqli_query($conn,
    "SELECT DATE(created_at) d, SUM(total - discount) s
     FROM orders
     WHERE created_at >= CURDATE() - INTERVAL 14 DAY
     GROUP BY DATE(created_at) ORDER BY d");

$labels = []; $data = [];
while ($r = mysqli_fetch_assoc($chart)) {
    $labels[] = $r['d'];
    $data[]   = (float)$r['s'];
}
?>
<!DOCTYPE html>
<html><head>
<meta charset="UTF-8"><title>Owner Reports</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head><body class="bg-light">
<?php include 'navbar.php'; ?>
<div class="container mt-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h3>All Orders</h3>
        <a href="export_orders.php" class="btn btn-success">⬇ Download Excel</a>
    </div>

    <div class="card mb-4">
        <div class="card-body">
            <h5>Sales — Last 14 Days</h5>
            <canvas id="salesChart" height="80"></canvas>
        </div>
    </div>

    <table class="table table-bordered table-striped">
        <thead class="table-dark">
            <tr>
                <th>#</th><th>Date</th><th>Customer</th><th>Cashier</th>
                <th>Total</th><th>Discount</th><th>Paid</th><th>Status</th>
            </tr>
        </thead>
        <tbody>
        <?php while ($o = mysqli_fetch_assoc($orders)): ?>
            <tr>
                <td><?= $o['id'] ?></td>
                <td><?= $o['created_at'] ?></td>
                <td><?= htmlspecialchars($o['customer_name']) ?>
                    <?= $o['customer_username'] ? '('.$o['customer_username'].')' : '(guest)' ?></td>
                <td><?= htmlspecialchars($o['cashier_username'] ?? '—') ?></td>
                <td>Rp <?= number_format($o['total'],0,',','.') ?></td>
                <td>Rp <?= number_format($o['discount'],0,',','.') ?></td>
                <td>Rp <?= number_format($o['total'] - $o['discount'],0,',','.') ?></td>
                <td><span class="badge bg-info"><?= $o['status'] ?></span></td>
            </tr>
        <?php endwhile; ?>
        </tbody>
    </table>
</div>

<script>
new Chart(document.getElementById('salesChart'), {
    type: 'bar',
    data: {
        labels: <?= json_encode($labels) ?>,
        datasets: [{
            label: 'Daily Sales (Rp)',
            data: <?= json_encode($data) ?>,
            backgroundColor: 'rgba(13,110,253,0.6)'
        }]
    },
    options: { scales: { y: { beginAtZero: true } } }
});
</script>
</body></html>