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
    <title>Invoice #<?php echo $orderId; ?></title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        body {
            font-family: 'Courier New', Courier, monospace;
            background: #e2e8f0;
            padding: 40px 20px;
        }
        .invoice-container {
            max-width: 800px;
            margin: 0 auto;
            background: white;
            border-radius: 16px;
            box-shadow: 0 10px 40px rgba(0,0,0,0.1);
            overflow: hidden;
        }
        .invoice-header {
            background: #0f172a;
            color: white;
            padding: 30px;
            text-align: center;
        }
        .invoice-header h1 {
            font-size: 28px;
            letter-spacing: 2px;
        }
        .invoice-header p {
            margin-top: 8px;
            opacity: 0.8;
        }
        .invoice-body {
            padding: 30px;
        }
        .invoice-info {
            display: flex;
            justify-content: space-between;
            margin-bottom: 30px;
            padding-bottom: 20px;
            border-bottom: 2px dashed #cbd5e1;
        }
        .info-box h3 {
            color: #0f172a;
            margin-bottom: 10px;
            font-size: 16px;
        }
        .info-box p {
            margin: 5px 0;
            color: #475569;
        }
        .items-table {
            width: 100%;
            border-collapse: collapse;
            margin: 20px 0;
        }
        .items-table th {
            background: #f1f5f9;
            padding: 12px;
            text-align: left;
            font-size: 14px;
            border-bottom: 2px solid #cbd5e1;
        }
        .items-table td {
            padding: 12px;
            border-bottom: 1px solid #e2e8f0;
        }
        .total-section {
            text-align: right;
            margin-top: 20px;
            padding-top: 20px;
            border-top: 2px solid #cbd5e1;
        }
        .total-row {
            font-size: 18px;
            font-weight: bold;
            color: #0f172a;
        }
        .footer {
            background: #f8fafc;
            padding: 20px;
            text-align: center;
            font-size: 12px;
            color: #64748b;
            border-top: 1px solid #e2e8f0;
        }
        .print-btn {
            display: flex;
            justify-content: center;
            gap: 15px;
            margin-bottom: 20px;
        }
        .btn-print {
            background: #38bdf8;
            color: #0f172a;
            border: none;
            padding: 12px 30px;
            border-radius: 40px;
            cursor: pointer;
            font-size: 16px;
            font-weight: bold;
        }
        .btn-back {
            background: #64748b;
            color: white;
            border: none;
            padding: 12px 30px;
            border-radius: 40px;
            cursor: pointer;
            text-decoration: none;
            display: inline-block;
        }
        @media print {
            body {
                background: white;
                padding: 0;
                margin: 0;
            }
            .print-btn {
                display: none;
            }
            .invoice-container {
                box-shadow: none;
                border-radius: 0;
            }
            .invoice-header {
                -webkit-print-color-adjust: exact;
                print-color-adjust: exact;
            }
        }
    </style>
</head>
<body>

<div class="print-btn">
    <button onclick="window.print()" class="btn-print">🖨️ Print Invoice / Save as PDF</button>
    <a href="view_order_detail.php?id=<?php echo $orderId; ?>" class="btn-back">← Back to Order</a>
</div>

<div class="invoice-container">
    <div class="invoice-header">
        <h1>PC PARTS HUB</h1>
        <p>123 Computer Street, Colombo, Sri Lanka | Tel: 075 727 6730</p>
        <p>Email: info@pcpartshub.com | Web: www.pcpartshub.com</p>
    </div>
    
    <div class="invoice-body">
        <div class="invoice-info">
            <div class="info-box">
                <h3>INVOICE DETAILS</h3>
                <p><strong>Invoice No:</strong> INV-<?php echo str_pad($order['id'], 5, '0', STR_PAD_LEFT); ?></p>
                <p><strong>Order ID:</strong> #<?php echo $order['id']; ?></p>
                <p><strong>Date:</strong> <?php echo date('Y-m-d', strtotime($order['order_date'])); ?></p>
            </div>
            <div class="info-box">
                <h3>BILL TO</h3>
                <p><strong><?php echo htmlspecialchars($order['customer_name']); ?></strong></p>
                <p><?php echo nl2br(htmlspecialchars($order['customer_address'])); ?></p>
                <p>Email: <?php echo htmlspecialchars($order['customer_email']); ?></p>
            </div>
        </div>

        <table class="items-table">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Product Name</th>
                    <th>Quantity</th>
                    <th>Unit Price (LKR)</th>
                    <th>Total (LKR)</th>
                </tr>
            </thead>
            <tbody>
                <?php 
                $counter = 1;
                foreach($items as $item): 
                    $subtotal = $item['quantity'] * $item['price'];
                ?>
                <tr>
                    <td><?php echo $counter++; ?></td>
                    <td><?php echo htmlspecialchars($item['product_name']); ?></td>
                    <td><?php echo $item['quantity']; ?></td>
                    <td><?php echo number_format($item['price'], 2); ?></td>
                    <td><?php echo number_format($subtotal, 2); ?></td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>

        <div class="total-section">
            <div class="total-row">
                Grand Total: LKR <?php echo number_format($order['total_amount'], 2); ?>
            </div>
            <p style="margin-top: 10px;">(Inclusive of all taxes)</p>
        </div>
        
        <div style="margin-top: 30px; text-align: center;">
            <p>Thank you for shopping with PC Parts Hub!</p>
            <p>This is a computer generated invoice - no signature required.</p>
        </div>
    </div>
    
    <div class="footer">
        <p>PC Parts Hub - Your Trusted Computer Parts Store in Sri Lanka</p>
        <p>For any inquiries, please contact us at info@pcpartshub.com</p>
    </div>
</div>

</body>
</html>