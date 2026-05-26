<?php
session_start();
require_once '../config.php';
if(!isAdminLoggedIn()) redirect('login.php');

$orders = $pdo->query("SELECT * FROM orders ORDER BY order_date DESC")->fetchAll();
?>
<!DOCTYPE html>
<html>
<head>
    <title>Orders</title>
    <link rel="stylesheet" href="../css/style.css">
    <style>
        .order-card { background: #f8fafc; margin: 15px 0; padding: 15px; border-radius: 12px; border-left: 5px solid #38bdf8; }
        .order-card p { margin: 5px 0; }
        .btn-view { background: #38bdf8; color: #0f172a; padding: 6px 15px; border-radius: 30px; text-decoration: none; font-size: 0.85rem; display: inline-block; margin-top: 8px; }
        .btn-view:hover { background: #0ea5e9; }
        table { width: 100%; border-collapse: collapse; background: white; border-radius: 12px; overflow: hidden; }
        th, td { padding: 12px; text-align: left; border-bottom: 1px solid #e2e8f0; }
        th { background: #0f172a; color: white; }
        tr:hover { background: #f1f5f9; }
    </style>
</head>
<body>
<div class="admin-container">
    <h1>📦 Customer Orders</h1>
    <a href="dashboard.php" class="btn" style="margin-bottom:20px; display:inline-block;">← Back to Dashboard</a>
    
    <?php if(count($orders) == 0): ?>
        <p>No orders yet.</p>
    <?php else: ?>
        <table>
            <thead>
                <tr>
                    <th>Order #</th>
                    <th>Customer Name</th>
                    <th>Email</th>
                    <th>Total Amount</th>
                    <th>Order Date</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach($orders as $order): ?>
                <tr>
                    <td><?php echo $order['id']; ?></td>
                    <td><?php echo htmlspecialchars($order['customer_name']); ?></td>
                    <td><?php echo htmlspecialchars($order['customer_email']); ?></td>
                    <td>LKR <?php echo number_format($order['total_amount'], 2); ?></td>
                    <td><?php echo $order['order_date']; ?></td>
                    <td>
                        <a href="view_order_detail.php?id=<?php echo $order['id']; ?>" class="btn-view">🔍 View Details</a>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php endif; ?>
</div>
</body>
</html>