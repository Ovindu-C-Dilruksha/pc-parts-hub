<?php
$pageTitle = 'About Us - PC Parts Hub';
require_once 'config.php';
require_once 'inc/header.php';
?>

<style>
    /* About Page Specific Styles */
    .about-hero {
        background: linear-gradient(135deg, #0f172a 0%, #1e293b 100%);
        color: white;
        padding: 80px 0;
        text-align: center;
        position: relative;
        overflow: hidden;
    }
    .about-hero:before {
        content: '';
        position: absolute;
        top: -50%;
        right: -50%;
        width: 200%;
        height: 200%;
        background: radial-gradient(circle, rgba(56,189,248,0.1) 0%, transparent 70%);
        animation: rotate 20s linear infinite;
    }
    @keyframes rotate {
        from { transform: rotate(0deg); }
        to { transform: rotate(360deg); }
    }
    .about-hero h1 {
        font-size: 3rem;
        margin-bottom: 20px;
        animation: fadeInDown 0.8s ease-out;
    }
    .about-hero p {
        font-size: 1.2rem;
        opacity: 0.9;
        max-width: 600px;
        margin: 0 auto;
        animation: fadeInUp 0.8s ease-out 0.2s both;
    }
    @keyframes fadeInDown {
        from {
            opacity: 0;
            transform: translateY(-30px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }
    @keyframes fadeInUp {
        from {
            opacity: 0;
            transform: translateY(30px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    /* Mission & Vision Section */
    .mission-vision {
        padding: 60px 0;
        background: #f8fafc;
    }
    .mv-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
        gap: 30px;
    }
    .mv-card {
        background: white;
        padding: 40px;
        border-radius: 20px;
        text-align: center;
        transition: all 0.4s ease;
        box-shadow: 0 4px 6px rgba(0,0,0,0.05);
    }
    .mv-card:hover {
        transform: translateY(-10px);
        box-shadow: 0 20px 40px rgba(0,0,0,0.1);
    }
    .mv-icon {
        font-size: 50px;
        margin-bottom: 20px;
        display: inline-block;
        animation: pulse 2s infinite;
    }
    @keyframes pulse {
        0%, 100% { transform: scale(1); }
        50% { transform: scale(1.1); }
    }
    .mv-card h3 {
        font-size: 1.8rem;
        margin-bottom: 15px;
        color: #0f172a;
    }
    .mv-card p {
        color: #475569;
        line-height: 1.6;
    }

    /* Story Section */
    .story-section {
        padding: 60px 0;
        background: white;
    }
    .story-wrapper {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 50px;
        align-items: center;
    }
    .story-content h2 {
        font-size: 2rem;
        margin-bottom: 20px;
        color: #0f172a;
        position: relative;
        display: inline-block;
    }
    .story-content h2:after {
        content: '';
        position: absolute;
        bottom: -10px;
        left: 0;
        width: 60px;
        height: 4px;
        background: #38bdf8;
        border-radius: 2px;
    }
    .story-content p {
        color: #475569;
        line-height: 1.8;
        margin-bottom: 20px;
    }
    .story-image {
        text-align: center;
    }
    .story-image img {
        max-width: 100%;
        border-radius: 20px;
        box-shadow: 0 20px 40px rgba(0,0,0,0.1);
        transition: transform 0.4s ease;
    }
    .story-image img:hover {
        transform: scale(1.02);
    }
    @media (max-width: 768px) {
        .story-wrapper {
            grid-template-columns: 1fr;
        }
    }

    /* Team Section */
    .team-section {
        padding: 60px 0;
        background: #f8fafc;
    }
    .team-section h2 {
        text-align: center;
        font-size: 2rem;
        margin-bottom: 40px;
        color: #0f172a;
    }
    .team-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
        gap: 30px;
    }
    .team-card {
        background: white;
        border-radius: 20px;
        overflow: hidden;
        text-align: center;
        transition: all 0.4s ease;
        box-shadow: 0 4px 6px rgba(0,0,0,0.05);
    }
    .team-card:hover {
        transform: translateY(-10px);
        box-shadow: 0 20px 40px rgba(0,0,0,0.15);
    }
    .team-image {
        width: 150px;
        height: 150px;
        margin: 30px auto 20px;
        background: linear-gradient(135deg, #38bdf8, #0ea5e9);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 60px;
        transition: transform 0.3s ease;
    }
    .team-card:hover .team-image {
        transform: scale(1.1);
    }
    .team-card h3 {
        font-size: 1.3rem;
        margin-bottom: 5px;
        color: #0f172a;
    }
    .team-title {
        color: #38bdf8;
        font-weight: 600;
        margin-bottom: 15px;
    }
    .team-bio {
        color: #64748b;
        padding: 0 20px 20px;
        font-size: 0.9rem;
        line-height: 1.5;
    }

    /* Values Section */
    .values-section {
        padding: 60px 0;
        background: white;
    }
    .values-section h2 {
        text-align: center;
        font-size: 2rem;
        margin-bottom: 40px;
        color: #0f172a;
    }
    .values-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 25px;
    }
    .value-card {
        text-align: center;
        padding: 30px;
        background: #f8fafc;
        border-radius: 20px;
        transition: all 0.3s ease;
    }
    .value-card:hover {
        background: #38bdf8;
        color: white;
        transform: translateY(-5px);
    }
    .value-icon {
        font-size: 40px;
        margin-bottom: 15px;
        display: inline-block;
    }
    .value-card h4 {
        font-size: 1.2rem;
        margin-bottom: 10px;
    }
    .value-card p {
        font-size: 0.85rem;
        opacity: 0.8;
    }
    .value-card:hover .value-icon {
        animation: bounce 0.5s ease;
    }
    @keyframes bounce {
        0%, 100% { transform: translateY(0); }
        50% { transform: translateY(-10px); }
    }

    /* CTA Section */
    .cta-section {
        padding: 60px 0;
        background: linear-gradient(135deg, #0f172a, #1e293b);
        color: white;
        text-align: center;
    }
    .cta-section h2 {
        font-size: 2rem;
        margin-bottom: 15px;
    }
    .cta-section p {
        margin-bottom: 30px;
        opacity: 0.9;
    }
    .cta-buttons {
        display: flex;
        gap: 15px;
        justify-content: center;
        flex-wrap: wrap;
    }
    .btn-cta {
        background: #38bdf8;
        color: #0f172a;
        padding: 12px 30px;
        border-radius: 40px;
        text-decoration: none;
        font-weight: bold;
        transition: all 0.3s ease;
    }
    .btn-cta:hover {
        background: white;
        transform: translateY(-3px);
        box-shadow: 0 10px 20px rgba(0,0,0,0.2);
    }
    .btn-cta-outline {
        background: transparent;
        border: 2px solid #38bdf8;
        color: #38bdf8;
        padding: 12px 30px;
        border-radius: 40px;
        text-decoration: none;
        font-weight: bold;
        transition: all 0.3s ease;
    }
    .btn-cta-outline:hover {
        background: #38bdf8;
        color: #0f172a;
        transform: translateY(-3px);
    }

    /* Scroll Reveal */
    .reveal {
        opacity: 0;
        transform: translateY(30px);
        transition: all 0.6s ease;
    }
    .reveal.active {
        opacity: 1;
        transform: translateY(0);
    }
</style>

<!-- Hero Section -->
<section class="about-hero">
    <div class="container">
        <h1>About PC Parts Hub</h1>
        <p>Your trusted partner for genuine computer components in Sri Lanka since 2020</p>
    </div>
</section>

<!-- Mission & Vision -->
<section class="mission-vision">
    <div class="container">
        <div class="mv-grid">
            <div class="mv-card reveal">
                <div class="mv-icon">🎯</div>
                <h3>Our Mission</h3>
                <p>To provide high-quality, genuine computer components at affordable prices, empowering every Sri Lankan to build their dream PC.</p>
            </div>
            <div class="mv-card reveal">
                <div class="mv-icon">👁️</div>
                <h3>Our Vision</h3>
                <p>To become Sri Lanka's most trusted and preferred online destination for computer hardware and gaming peripherals.</p>
            </div>
        </div>
    </div>
</section>

<!-- Our Story -->
<section class="story-section">
    <div class="container">
        <div class="story-wrapper">
            <div class="story-content reveal">
                <h2>Our Story</h2>
                <p>PC Parts Hub was founded in 2020 by a group of passionate PC enthusiasts who understood the struggle of finding genuine computer components in Sri Lanka at fair prices.</p>
                <p>What started as a small online store has now grown into one of the leading computer parts retailers in the country, serving thousands of happy customers from Colombo to Jaffna.</p>
                <p>We pride ourselves on offering only 100% genuine products with full manufacturer warranty, backed by expert technical support and fast island-wide delivery.</p>
                <p><strong>✨ Over 500+ happy customers</strong><br>
                <strong>⚡ 24-hour delivery across Sri Lanka</strong><br>
                <strong>🔧 Lifetime technical support on all products</strong></p>
            </div>
            <div class="story-image reveal">
                <img src="https://via.placeholder.com/500x400?text=PC+Parts+Hub+Store" alt="Our Store">
            </div>
        </div>
    </div>
</section>

<!-- Our Team -->
<section class="team-section">
    <div class="container">
        <h2 class="reveal">Meet Our Team</h2>
        <div class="team-grid">
            <div class="team-card reveal">
                <div class="team-image">👨‍💻</div>
                <h3>Kamal Perera</h3>
                <div class="team-title">Founder & CEO</div>
                <p class="team-bio">15+ years experience in PC hardware industry. Passionate about bringing the best tech to Sri Lanka.</p>
            </div>
            <div class="team-card reveal">
                <div class="team-image">👩‍🔧</div>
                <h3>Nimali Fernando</h3>
                <div class="team-title">Technical Lead</div>
                <p class="team-bio">PC building expert and gaming enthusiast. Helps customers choose the perfect components.</p>
            </div>
            <div class="team-card reveal">
                <div class="team-image">👨‍🚀</div>
                <h3>Dulanja Wijesinghe</h3>
                <div class="team-title">Operations Manager</div>
                <p class="team-bio">Ensures fast delivery and smooth customer experience from order to doorstep.</p>
            </div>
            <div class="team-card reveal">
                <div class="team-image">👩‍💼</div>
                <h3>Shehara Jayawardena</h3>
                <div class="team-title">Customer Support</div>
                <p class="team-bio">Always ready to assist with any questions. Your satisfaction is our priority.</p>
            </div>
        </div>
    </div>
</section>

<!-- Our Values -->
<section class="values-section">
    <div class="container">
        <h2 class="reveal">Our Core Values</h2>
        <div class="values-grid">
            <div class="value-card reveal">
                <div class="value-icon">🔒</div>
                <h4>Trust & Transparency</h4>
                <p>100% genuine products with clear warranty terms</p>
            </div>
            <div class="value-card reveal">
                <div class="value-icon">⚡</div>
                <h4>Speed & Reliability</h4>
                <p>Fast shipping and responsive customer service</p>
            </div>
            <div class="value-card reveal">
                <div class="value-icon">💡</div>
                <h4>Innovation</h4>
                <p>Always stocking the latest technology</p>
            </div>
            <div class="value-card reveal">
                <div class="value-icon">🤝</div>
                <h4>Customer First</h4>
                <p>Your satisfaction drives everything we do</p>
            </div>
            <div class="value-card reveal">
                <div class="value-icon">🌍</div>
                <h4>Sustainability</h4>
                <p>Eco-friendly packaging and practices</p>
            </div>
        </div>
    </div>
</section>

<!-- Call to Action -->
<section class="cta-section">
    <div class="container">
        <h2 class="reveal">Ready to Build Your Dream PC?</h2>
        <p class="reveal">Browse our collection of premium computer components</p>
        <div class="cta-buttons reveal">
            <a href="products.php" class="btn-cta">Shop Now <i class="fas fa-arrow-right"></i></a>
            <a href="contact.php" class="btn-cta-outline">Contact Us <i class="fas fa-envelope"></i></a>
        </div>
    </div>
</section>

<script>
// Scroll reveal animation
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

window.addEventListener('load', revealOnScroll);
window.addEventListener('scroll', revealOnScroll);
</script>

<?php require_once 'inc/footer.php'; ?>