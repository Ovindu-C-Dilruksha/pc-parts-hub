<?php
$pageTitle = 'Home - PC Parts Hub';
require_once 'config.php';
require_once 'inc/header.php';

// Get featured products (latest 8)
$stmt = $pdo->query("SELECT * FROM products ORDER BY id DESC LIMIT 8");
$featuredProducts = $stmt->fetchAll();

// Get categories with product counts
$catStmt = $pdo->query("
    SELECT category, COUNT(*) as count 
    FROM products 
    GROUP BY category 
    ORDER BY count DESC 
    LIMIT 8
");
$categories = $catStmt->fetchAll();
?>

<!-- Hero Section with Animation -->
<section class="hero">
    <div class="container">
        <h1>Build Your Dream PC</h1>
        <p>High-performance computer parts at unbeatable prices in Sri Lanka</p>
        <a href="products.php" class="btn btn-primary">Shop Now <i class="fas fa-arrow-right"></i></a>
    </div>
</section>

<!-- Stats / Counter Section -->
<section class="stats-section reveal">
    <div class="container">
        <div class="stats-grid">
            <div class="stat-card">
                <div class="stat-icon">🖥️</div>
                <div class="stat-number" data-target="500">0</div>
                <div class="stat-label">Happy Customers</div>
            </div>
            <div class="stat-card">
                <div class="stat-icon">⚙️</div>
                <div class="stat-number" data-target="150">0</div>
                <div class="stat-label">Computer Parts</div>
            </div>
            <div class="stat-card">
                <div class="stat-icon">🚚</div>
                <div class="stat-number" data-target="24">0</div>
                <div class="stat-label">Hour Delivery</div>
            </div>
            <div class="stat-card">
                <div class="stat-icon">⭐</div>
                <div class="stat-number" data-target="98">0</div>
                <div class="stat-label">Customer Satisfaction</div>
            </div>
        </div>
    </div>
</section>

<!-- Category Showcase with Animation -->
<section class="category-showcase reveal">
    <div class="container">
        <h2>📂 Shop by Category</h2>
        <div class="category-grid">
            <a href="products.php?category=Processor" class="cat-card">
                <span class="cat-emoji">🖥️</span>
                <span class="cat-name">Processors</span>
            </a>
            <a href="products.php?category=Graphics Card" class="cat-card">
                <span class="cat-emoji">🎮</span>
                <span class="cat-name">Graphics Cards</span>
            </a>
            <a href="products.php?category=RAM" class="cat-card">
                <span class="cat-emoji">💾</span>
                <span class="cat-name">RAM</span>
            </a>
            <a href="products.php?category=Storage" class="cat-card">
                <span class="cat-emoji">💿</span>
                <span class="cat-name">Storage</span>
            </a>
            <a href="products.php?category=Monitor" class="cat-card">
                <span class="cat-emoji">🖵</span>
                <span class="cat-name">Monitors</span>
            </a>
            <a href="products.php?category=Keyboard" class="cat-card">
                <span class="cat-emoji">⌨️</span>
                <span class="cat-name">Keyboards</span>
            </a>
            <a href="products.php?category=Mouse" class="cat-card">
                <span class="cat-emoji">🖱️</span>
                <span class="cat-name">Mice</span>
            </a>
            <a href="products.php?category=Power Supply" class="cat-card">
                <span class="cat-emoji">🔌</span>
                <span class="cat-name">Power Supplies</span>
            </a>
        </div>
    </div>
</section>

<!-- Featured Products with Animation -->
<section class="featured-products reveal">
    <div class="container">
        <h2>🔥 Featured Components</h2>
        <div class="product-grid">
            <?php foreach($featuredProducts as $product): ?>
            <div class="product-card">
                <div class="product-badge">HOT</div>
                <img src="<?php echo htmlspecialchars($product['image']); ?>" alt="<?php echo $product['name']; ?>">
                <h3><?php echo htmlspecialchars($product['name']); ?></h3>
                <span class="product-category"><?php echo htmlspecialchars($product['category'] ?? 'Parts'); ?></span>
                <p class="price">LKR <?php echo number_format($product['price'], 2); ?></p>
                <div class="product-actions">
                    <a href="product.php?id=<?php echo $product['id']; ?>" class="btn btn-small">View</a>
                    <a href="add_cart.php?id=<?php echo $product['id']; ?>" class="btn btn-cart">Add to Cart</a>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
        <div class="view-all">
            <a href="products.php" class="btn btn-outline">View All Products <i class="fas fa-arrow-right"></i></a>
        </div>
    </div>
</section>

<!-- Why Choose Us Section -->
<section class="why-choose-us reveal">
    <div class="container">
        <h2>🌟 Why Choose PC Parts Hub?</h2>
        <div class="features-grid">
            <div class="feature-card">
                <div class="feature-icon">✅</div>
                <h3>100% Genuine Products</h3>
                <p>Only original branded components with warranty</p>
            </div>
            <div class="feature-card">
                <div class="feature-icon">🚀</div>
                <h3>Fast Delivery</h3>
                <p>Free shipping island-wide on orders over LKR 50,000</p>
            </div>
            <div class="feature-card">
                <div class="feature-icon">🔧</div>
                <h3>Expert Support</h3>
                <p>24/7 technical support for all your queries</p>
            </div>
            <div class="feature-card">
                <div class="feature-icon">💰</div>
                <h3>Best Prices</h3>
                <p>Price match guarantee - we beat any price</p>
            </div>
        </div>
    </div>
</section>

<!-- Newsletter Section with Animation -->
<section class="newsletter reveal">
    <div class="container">
        <div class="newsletter-content">
            <h2>📧 Subscribe to Our Newsletter</h2>
            <p>Get the latest deals and new arrivals straight to your inbox</p>
            <form class="newsletter-form" id="newsletterForm">
                <input type="email" placeholder="Enter your email address" required>
                <button type="submit">Subscribe <i class="fas fa-paper-plane"></i></button>
            </form>
            <div id="newsletterMessage"></div>
        </div>
    </div>
</section>

<style>
/* Additional styles for the new sections */
.stats-section {
    background: linear-gradient(135deg, #0f172a, #1e293b);
    color: white;
    padding: 60px 0;
}
.stats-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
    gap: 30px;
    text-align: center;
}
.stat-card {
    background: rgba(255,255,255,0.1);
    padding: 30px;
    border-radius: 20px;
    transition: all 0.3s ease;
}
.stat-icon {
    font-size: 40px;
    margin-bottom: 15px;
}
.stat-number {
    font-size: 48px;
    font-weight: bold;
    margin-bottom: 10px;
}
.stat-label {
    font-size: 14px;
    opacity: 0.9;
}
.product-badge {
    position: absolute;
    top: 10px;
    right: 10px;
    background: #ef4444;
    color: white;
    padding: 4px 12px;
    border-radius: 20px;
    font-size: 12px;
    font-weight: bold;
}
.product-card {
    position: relative;
}
.view-all {
    text-align: center;
    margin-top: 40px;
}
.btn-outline {
    background: transparent;
    border: 2px solid #38bdf8;
    color: #38bdf8;
}
.btn-outline:hover {
    background: #38bdf8;
    color: #0f172a;
}
.why-choose-us {
    background: #f8fafc;
    padding: 60px 0;
}
.features-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
    gap: 30px;
    margin-top: 40px;
}
.feature-card {
    text-align: center;
    padding: 30px;
    background: white;
    border-radius: 20px;
    transition: all 0.3s ease;
}
.feature-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 10px 30px rgba(0,0,0,0.1);
}
.feature-icon {
    font-size: 50px;
    margin-bottom: 15px;
}
.newsletter {
    padding: 60px 0;
    background: linear-gradient(135deg, #38bdf8, #0ea5e9);
    color: white;
}
.newsletter-content {
    text-align: center;
}
.newsletter-form {
    display: flex;
    justify-content: center;
    gap: 10px;
    margin-top: 30px;
    flex-wrap: wrap;
}
.newsletter-form input {
    padding: 15px 25px;
    width: 300px;
    border: none;
    border-radius: 50px;
    outline: none;
}
.newsletter-form button {
    padding: 15px 30px;
    background: #0f172a;
    color: white;
    border: none;
    border-radius: 50px;
    cursor: pointer;
    transition: 0.3s;
}
.newsletter-form button:hover {
    background: #1e293b;
    transform: scale(1.05);
}
</style>

<script>
// Counter animation
function animateNumbers() {
    const statNumbers = document.querySelectorAll('.stat-number');
    statNumbers.forEach(stat => {
        const target = parseInt(stat.getAttribute('data-target'));
        let current = 0;
        const increment = target / 50;
        const updateNumber = () => {
            if(current < target) {
                current += increment;
                stat.innerText = Math.ceil(current);
                setTimeout(updateNumber, 20);
            } else {
                stat.innerText = target;
            }
        };
        updateNumber();
    });
}

// Scroll reveal
function revealOnScroll() {
    const reveals = document.querySelectorAll('.reveal');
    reveals.forEach(element => {
        const windowHeight = window.innerHeight;
        const elementTop = element.getBoundingClientRect().top;
        const elementVisible = 150;
        if(elementTop < windowHeight - elementVisible) {
            element.classList.add('active');
        }
    });
}

// Newsletter subscription
document.getElementById('newsletterForm')?.addEventListener('submit', function(e) {
    e.preventDefault();
    const email = this.querySelector('input[type="email"]').value;
    const msgDiv = document.getElementById('newsletterMessage');
    if(email) {
        msgDiv.innerHTML = '<p style="color: white; margin-top: 15px;">✅ Thank you for subscribing! Check your inbox soon.</p>';
        this.reset();
        setTimeout(() => {
            msgDiv.innerHTML = '';
        }, 3000);
    }
});

// Initialize on load
window.addEventListener('load', () => {
    animateNumbers();
    revealOnScroll();
});

window.addEventListener('scroll', revealOnScroll);
</script>

<?php require_once 'inc/footer.php'; ?>