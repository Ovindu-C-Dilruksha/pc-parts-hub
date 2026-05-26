<?php
session_start();
require_once '../config.php';
if(!isAdminLoggedIn()) redirect('login.php');

if(!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    redirect('view_orders.php');
}

$orderId = $_GET['id'];

// Get order details
$stmt = $pdo->prepare("SELECT * FROM orders WHERE id = ?");
$stmt->execute([$orderId]);
$order = $stmt->fetch();

if(!$order) {
    echo "<div class='admin-container'><p>Order not found.</p><a href='view_orders.php'>Back to Orders</a></div>";
    exit;
}

// Get order items with product details
$stmt = $pdo->prepare("
    SELECT oi.*, p.name as product_name, p.image 
    FROM order_items oi 
    JOIN products p ON oi.product_id = p.id 
    WHERE oi.order_id = ?
");
$stmt->execute([$orderId]);
$items = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html>
<head>
    <title>Order #<?php echo $orderId; ?> Details</title>
    <link rel="stylesheet" href="../css/style.css">
    <style>
        .detail-card { background: white; border-radius: 16px; padding: 25px; margin-bottom: 30px; box-shadow: 0 2px 10px rgba(0,0,0,0.05); }
        .detail-card h3 { color: #0f172a; margin-bottom: 15px; border-bottom: 2px solid #38bdf8; display: inline-block; }
        .info-row { display: flex; margin: 12px 0; }
        .info-label { font-weight: bold; width: 130px; color: #475569; }
        .info-value { color: #0f172a; }
        .items-table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        .items-table th { background: #0f172a; color: white; padding: 12px; text-align: left; }
        .items-table td { padding: 12px; border-bottom: 1px solid #e2e8f0; }
        .items-table tr:hover { background: #f8fafc; }
        .total-row { background: #f1f5f9; font-weight: bold; }
        .back-btn { display: inline-block; margin-bottom: 20px; }
        img { width: 40px; height: 40px; object-fit: contain; vertical-align: middle; }
    </style>
</head>
<body>
<div class="admin-container">
    <a href="view_orders.php" class="btn back-btn">← Back to Orders</a>
    
    <div class="detail-card">
        <h3>📋 Order Information</h3>
        <div class="info-row">
            <span class="info-label">Order ID:</span>
            <span class="info-value">#<?php echo $order['id']; ?></span>
        </div>
        <div class="info-row">
            <span class="info-label">Order Date:</span>
            <span class="info-value"><?php echo $order['order_date']; ?></span>
        </div>
        <div class="info-row">
            <span class="info-label">Total Amount:</span>
            <span class="info-value" style="color:#38bdf8; font-size:1.3rem;">LKR <?php echo number_format($order['total_amount'], 2); ?></span>
        </div>
    </div>
    

    <div class="detail-card">
        <h3>👤 Customer Information</h3>
        <div class="info-row">
            <span class="info-label">Full Name:</span>
            <span class="info-value"><?php echo htmlspecialchars($order['customer_name']); ?></span>
        </div>
        <div class="info-row">
            <span class="info-label">Email Address:</span>
            <span class="info-value"><?php echo htmlspecialchars($order['customer_email']); ?></span>
        </div>
        <div class="info-row">
            <span class="info-label">Delivery Address:</span>
            <span class="info-value"><?php echo nl2br(htmlspecialchars($order['customer_address'])); ?></span>
        </div>
    </div>

    <div class="detail-card">
        <h3>🛒 Items Ordered</h3>
        <table class="items-table">
            <thead>
                <tr>
                    <th>Image</th>
                    <th>Product Name</th>
                    <th>Quantity</th>
                    <th>Unit Price</th>
                    <th>Subtotal</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach($items as $item): ?>
                <tr>
                    <td><img src="<?php echo htmlspecialchars($item['image']); ?>" width="40" alt=""></td>
                    <td><?php echo htmlspecialchars($item['product_name']); ?></td>
                    <td><?php echo $item['quantity']; ?></td>
                    <td>LKR <?php echo number_format($item['price'], 2); ?></td>
                    <td>LKR <?php echo number_format($item['quantity'] * $item['price'], 2); ?></td>
                </tr>
                <?php endforeach; ?>
            </tbody>
            <tfoot>
                <tr class="total-row">
                    <td colspan="4" style="text-align: right; font-weight: bold;">Grand Total:</td>
                    <td style="font-weight: bold;">LKR <?php echo number_format($order['total_amount'], 2); ?></td>
                </tr>
            </tfoot>
        </table>
    </div>

    <a href="invoice.php?id=<?php echo $order['id']; ?>" class="btn-view" style="background: #10b981; margin-left: 10px;">📄 Print Invoice</a>

</div>
</body>
</html>