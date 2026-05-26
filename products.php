<?php
$pageTitle = 'All Products';
require_once 'config.php';
require_once 'inc/header.php';

// Get category if selected
$selectedCategory = isset($_GET['category']) ? $_GET['category'] : '';
$search = isset($_GET['search']) ? trim($_GET['search']) : '';

// Build query
$sql = "SELECT * FROM products WHERE 1=1";
$params = [];

if(!empty($selectedCategory)) {
    $sql .= " AND category = ?";
    $params[] = $selectedCategory;
}
if(!empty($search)) {
    $sql .= " AND (name LIKE ? OR description LIKE ?)";
    $params[] = "%$search%";
    $params[] = "%$search%";
}
$sql .= " ORDER BY name ASC";

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$products = $stmt->fetchAll();

// Get all unique categories for filter menu
$catStmt = $pdo->query("SELECT DISTINCT category FROM products ORDER BY category");
$categories = $catStmt->fetchAll(PDO::FETCH_COLUMN);
?>

<section class="products-page">
    <div class="container">
        <h1>Computer Parts</h1>
        
        <!-- Category Filter Bar -->
        <div class="category-filter">
            <a href="products.php" class="filter-btn <?php echo empty($selectedCategory) ? 'active' : ''; ?>">All</a>
            <?php foreach($categories as $cat): ?>
                <a href="products.php?category=<?php echo urlencode($cat); ?>" class="filter-btn <?php echo ($selectedCategory == $cat) ? 'active' : ''; ?>"><?php echo htmlspecialchars($cat); ?></a>
            <?php endforeach; ?>
        </div>
        
        <!-- Search Bar -->
        <div class="search-container">
            <form method="get" action="products.php" class="search-form">
                <?php if(!empty($selectedCategory)): ?>
                    <input type="hidden" name="category" value="<?php echo htmlspecialchars($selectedCategory); ?>">
                <?php endif; ?>
                <input type="text" name="search" placeholder="Search products..." value="<?php echo htmlspecialchars($search); ?>">
                <button type="submit"><i class="fas fa-search"></i> Search</button>
                <?php if(!empty($search)): ?>
                    <a href="products.php<?php echo $selectedCategory ? '?category='.urlencode($selectedCategory) : ''; ?>" class="clear-search">Clear</a>
                <?php endif; ?>
            </form>
        </div>
        
        <p class="results-count">Found <?php echo count($products); ?> product(s)</p>
        
        <div class="product-grid">
            <?php if(empty($products)): ?>
                <p class="no-results">No products found.</p>
            <?php else: ?>
                <?php foreach($products as $product): ?>
                <div class="product-card">
                    <img src="<?php echo htmlspecialchars($product['image']); ?>" alt="<?php echo $product['name']; ?>">
                    <h3><?php echo htmlspecialchars($product['name']); ?></h3>
                    <span class="product-category"><?php echo htmlspecialchars($product['category']); ?></span>
                    <p class="price">LKR <?php echo number_format($product['price'], 2); ?></p>
                    <a href="product.php?id=<?php echo $product['id']; ?>" class="btn btn-small">View</a>
                    <a href="add_cart.php?id=<?php echo $product['id']; ?>" class="btn btn-cart">Add to Cart</a>
                </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </div>
</section>

<?php require_once 'inc/footer.php'; ?>