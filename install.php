<?php
$host = 'localhost';
$username = 'root';
$password = '';
$dbname = 'computer_parts_db';

$status = [];
$success = false;

if (isset($_POST['install'])) {
    try {
        // Try connecting directly to the database first (essential for remote hosting like InfinityFree where databases must be pre-created)
        $dbConnected = false;
        try {
            $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $username, $password);
            $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            $status[] = "✅ Connected directly to existing database <strong>$dbname</strong>.";
            $dbConnected = true;
        } catch (PDOException $e) {
            // Fallback for local XAMPP: connect to MySQL server to create the database
            $pdo = new PDO("mysql:host=$host;charset=utf8", $username, $password);
            $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        }
        
        if (!$dbConnected) {
            // Create Database (works on local XAMPP)
            $pdo->exec("CREATE DATABASE IF NOT EXISTS `$dbname` CHARACTER SET utf8 COLLATE utf8_general_ci");
            $status[] = "✅ Database <strong>$dbname</strong> created or already exists.";
            $pdo->exec("USE `$dbname`");
        }
        
        // 4. Create admin_users table
        $pdo->exec("
            CREATE TABLE IF NOT EXISTS `admin_users` (
                `id` INT AUTO_INCREMENT PRIMARY KEY,
                `username` VARCHAR(50) NOT NULL UNIQUE,
                `password` VARCHAR(255) NOT NULL
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8;
        ");
        $status[] = "✅ Table <strong>admin_users</strong> created or already exists.";
        
        // 5. Create products table
        $pdo->exec("
            CREATE TABLE IF NOT EXISTS `products` (
                `id` INT AUTO_INCREMENT PRIMARY KEY,
                `name` VARCHAR(255) NOT NULL,
                `description` TEXT,
                `price` DECIMAL(10,2) NOT NULL,
                `image` VARCHAR(255) DEFAULT 'placeholder.jpg',
                `category` VARCHAR(100) NOT NULL
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8;
        ");
        $status[] = "✅ Table <strong>products</strong> created or already exists.";
        
        // 6. Create orders table
        $pdo->exec("
            CREATE TABLE IF NOT EXISTS `orders` (
                `id` INT AUTO_INCREMENT PRIMARY KEY,
                `customer_name` VARCHAR(255) NOT NULL,
                `customer_email` VARCHAR(255) NOT NULL,
                `customer_address` TEXT NOT NULL,
                `total_amount` DECIMAL(10,2) NOT NULL,
                `order_date` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8;
        ");
        $status[] = "✅ Table <strong>orders</strong> created or already exists.";
        
        // 7. Create order_items table
        $pdo->exec("
            CREATE TABLE IF NOT EXISTS `order_items` (
                `id` INT AUTO_INCREMENT PRIMARY KEY,
                `order_id` INT NOT NULL,
                `product_id` INT NOT NULL,
                `quantity` INT NOT NULL,
                `price` DECIMAL(10,2) NOT NULL,
                FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE CASCADE
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8;
        ");
        $status[] = "✅ Table <strong>order_items</strong> created or already exists.";
        
        // 8. Create contact_messages table
        $pdo->exec("
            CREATE TABLE IF NOT EXISTS `contact_messages` (
                `id` INT AUTO_INCREMENT PRIMARY KEY,
                `name` VARCHAR(255) NOT NULL,
                `email` VARCHAR(255) NOT NULL,
                `message` TEXT NOT NULL,
                `submitted_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8;
        ");
        $status[] = "✅ Table <strong>contact_messages</strong> created or already exists.";
        
        // 9. Seed Default Admin User if none exists
        $stmt = $pdo->query("SELECT COUNT(*) FROM `admin_users`");
        if ($stmt->fetchColumn() == 0) {
            $hashedPass = password_hash('admin', PASSWORD_DEFAULT);
            $insertAdmin = $pdo->prepare("INSERT INTO `admin_users` (username, password) VALUES (?, ?)");
            $insertAdmin->execute(['admin', $hashedPass]);
            $status[] = "👤 Default admin user created! (Username: <strong>admin</strong> | Password: <strong>admin</strong>)";
        } else {
            $status[] = "ℹ️ Table <strong>admin_users</strong> already has data. Seeding skipped.";
        }
        
        // 10. Seed Sample Products if table is empty
        $stmt = $pdo->query("SELECT COUNT(*) FROM `products`");
        if ($stmt->fetchColumn() == 0) {
            $sampleProducts = [
                [
                    'name' => 'AMD Ryzen 5 5600X Processor',
                    'category' => 'Processor',
                    'price' => 58500.00,
                    'image' => 'uploads/1777051574_AMD-Ryzen-5-5600X-prosessor-price-300x300.png',
                    'description' => "AMD Ryzen 5 5600X 6-Core 3.7 GHz Socket AM4 65W Desktop Processor. Boost Clock up to 4.6 GHz. Includes Wraith Stealth cooler."
                ],
                [
                    'name' => 'MSI GeForce RTX 3060 Gaming X 12GB',
                    'category' => 'Graphics Card',
                    'price' => 115000.00,
                    'image' => 'uploads/1777051437_68923_216_MSI-GEFORCE-RTX-3060-GAMING-X-12G-1.png',
                    'description' => "MSI GeForce RTX 3060 Gaming X 12G Graphics Card featuring 12GB GDDR6 memory, TWIN FROZR 8 thermal design, and RGB Mystic Light."
                ],
                [
                    'name' => 'Corsair Vengeance RGB Pro 16GB DDR4',
                    'category' => 'RAM',
                    'price' => 18500.00,
                    'image' => 'uploads/1777051323_16GB-CORSAIR-VENGEANCE-RGB-PRO-DDR4-8_C3_972-_E2_80_93-3600MHz-RAM-Memory-Module-Kit-300x300.png',
                    'description' => "Corsair Vengeance RGB Pro 16GB (2 x 8GB) DDR4 DRAM 3600MHz C18 memory kit. High performance overclocking with vivid dynamic multi-zone RGB lighting."
                ],
                [
                    'name' => 'Samsung 980 PRO 1TB NVMe SSD',
                    'category' => 'Storage',
                    'price' => 24500.00,
                    'image' => 'uploads/1777051174_MZ-V8P1T0BW-10.webp',
                    'description' => "Samsung 980 PRO 1TB PCIe NVMe Gen4 M.2 Internal Solid State Drive. Sequential read speeds up to 7000MB/s for gaming and heavy workloads."
                ],
                [
                    'name' => 'EVGA SuperNOVA 750 G5 Power Supply',
                    'category' => 'Power Supply',
                    'price' => 32000.00,
                    'image' => 'uploads/1777050904_vuugo-evga-220-G5-0750-X1-300x300.jpg',
                    'description' => "EVGA SuperNOVA 750 G5, 80 Plus Gold 750W, Fully Modular, Compact 150mm Size, premium components with an ultra-quiet fan."
                ],
                [
                    'name' => 'Lian Li O11 Dynamic EVO RGB Case',
                    'category' => 'Case',
                    'price' => 45000.00,
                    'image' => 'uploads/1777050889_O11DERGB-006.jpg',
                    'description' => "Lian Li O11 Dynamic EVO RGB Mid-Tower Case with dual-chamber layout, adjustable RGB strip, dual-way configuration, and panoramic glass."
                ],
                [
                    'name' => 'Cooler Master Hyper 212 LED Turbo',
                    'category' => 'Cooler',
                    'price' => 12500.00,
                    'image' => 'uploads/1777051731_Cooler-Master-Hyper-212-LED-Turbo-High-Profile-Tower-CPU-Cooler-300x300.png',
                    'description' => "Cooler Master Hyper 212 LED Turbo CPU Cooler with dual Red LED fans, 4 direct contact heatpipes, and universal mounting system."
                ],
                [
                    'name' => 'Acer Nitro EI242QRP 24" Curved Monitor',
                    'category' => 'Monitor',
                    'price' => 52000.00,
                    'image' => 'uploads/1777050843_1-ACER-NITRO-EI242QRPBIIPX-24_E2_80_B3-FHD-VA-144HZ-1MS-CURVED-GAMING-MONITOR.jpg',
                    'description' => "Acer Nitro EI242QRPbiipx 23.6-inch Curved Full HD Gaming Monitor, 144Hz Refresh Rate, 1ms Response Time, VA Panel, AMD FreeSync Premium."
                ],
                [
                    'name' => 'iVoomi Robot Gaming Wired Mouse',
                    'category' => 'Mouse',
                    'price' => 3500.00,
                    'image' => 'uploads/1778419644_robot-gaming-wired-mouse-optical-mouse-ivoomi-original-imagqe55bxqcks2n.jpg',
                    'description' => "iVoomi Robot Gaming Wired Mouse with high precision optical sensor, ergonomic design, and breathing RGB light."
                ]
            ];
            
            $insertProduct = $pdo->prepare("INSERT INTO `products` (name, category, price, image, description) VALUES (?, ?, ?, ?, ?)");
            foreach ($sampleProducts as $p) {
                $insertProduct->execute([$p['name'], $p['category'], $p['price'], $p['image'], $p['description']]);
            }
            $status[] = "🔥 <strong>9 Sample Products</strong> successfully imported with high-quality descriptions and matching images!";
        } else {
            $status[] = "ℹ️ Table <strong>products</strong> already has data. Seeding skipped.";
        }
        
        $success = true;
        
    } catch (PDOException $e) {
        $status[] = "❌ Installation failed: " . $e->getMessage();
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Database Setup - PC Parts Hub</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; font-family: 'Inter', sans-serif; }
        body { background: #f4f7fc; color: #0f172a; display: flex; align-items: center; justify-content: center; min-height: 100vh; padding: 20px; }
        .setup-card { background: white; border-radius: 24px; padding: 40px; max-width: 600px; width: 100%; box-shadow: 0 20px 40px rgba(0,0,0,0.06); text-align: center; }
        .logo { font-size: 2.2rem; font-weight: bold; color: #38bdf8; margin-bottom: 10px; }
        h1 { font-size: 1.8rem; margin-bottom: 20px; color: #1e293b; }
        p { color: #64748b; line-height: 1.6; margin-bottom: 30px; }
        .btn-install { background: linear-gradient(135deg, #38bdf8, #0ea5e9); color: white; border: none; padding: 16px 40px; font-size: 1.1rem; font-weight: bold; border-radius: 50px; cursor: pointer; transition: all 0.3s ease; box-shadow: 0 10px 20px rgba(56, 189, 248, 0.3); }
        .btn-install:hover { transform: translateY(-2px); box-shadow: 0 15px 25px rgba(56, 189, 248, 0.4); }
        .btn-install:active { transform: translateY(0); }
        .results { text-align: left; background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 16px; padding: 25px; margin-top: 30px; }
        .results h3 { font-size: 1.2rem; color: #1e293b; margin-bottom: 15px; }
        .results ul { list-style: none; }
        .results li { margin: 10px 0; font-size: 0.95rem; line-height: 1.5; color: #334155; }
        .next-steps { margin-top: 30px; background: #e0f2fe; border: 1px solid #bae6fd; color: #0369a1; padding: 20px; border-radius: 16px; text-align: left; }
        .next-steps h4 { font-weight: bold; margin-bottom: 8px; }
        .next-steps a { color: #0284c7; font-weight: bold; text-decoration: none; }
        .next-steps a:hover { text-decoration: underline; }
    </style>
</head>
<body>

<div class="setup-card">
    <div class="logo">PC Parts Hub</div>
    <h1>Database Setup Assistant</h1>
    <p>Welcome! This assistant will automatically configure the MySQL database <strong>computer_parts_db</strong>, create all required tables, configure constraints, and populate sample products with high-resolution images so your store is fully alive instantly.</p>
    
    <?php if (!isset($_POST['install'])): ?>
        <form method="post">
            <button type="submit" name="install" class="btn-install">🚀 Install Database & Seed Store</button>
        </form>
    <?php endif; ?>

    <?php if (!empty($status)): ?>
        <div class="results">
            <h3>Installation Progress:</h3>
            <ul>
                <?php foreach ($status as $log): ?>
                    <li><?php echo $log; ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
    <?php endif; ?>

    <?php if ($success): ?>
        <div class="next-steps">
            <h4>🎉 Store Setup Complete!</h4>
            <p style="margin-bottom: 10px; color: inherit;">All tables have been successfully provisioned. Default admin credentials have been configured.</p>
            <p style="color: inherit;">
                👉 <a href="index.php">Go to Store Homepage</a><br>
                👉 <a href="admin/login.php">Go to Admin Control Panel</a> (User: <strong>admin</strong> | Pass: <strong>admin</strong>)
            </p>
        </div>
    <?php endif; ?>
</div>

</body>
</html>
