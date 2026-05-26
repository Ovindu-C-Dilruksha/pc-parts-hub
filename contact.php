<?php
$pageTitle = 'Contact Us - PC Parts Hub';
require_once 'config.php';
require_once 'inc/header.php';

$success = '';
$error = '';

if($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $msg = trim($_POST['message']);
    
    if(empty($name) || empty($email) || empty($msg)) {
        $error = "Please fill in all fields";
    } elseif(!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "Please enter a valid email address";
    } else {
        $stmt = $pdo->prepare("INSERT INTO contact_messages (name, email, message) VALUES (?,?,?)");
        $stmt->execute([$name, $email, $msg]);
        $success = "Thank you! Your message has been sent successfully.";
    }
}
?>

<!-- Contact Hero Section -->
<section class="contact-hero">
    <div class="container">
        <h1>📞 Contact Us</h1>
        <p>We're here to help! Get in touch with us through any of these channels</p>
    </div>
</section>

<div class="container">
    <div class="contact-wrapper">
        
        <!-- ========== LEFT SIDE - CONTACT INFO & SOCIAL MEDIA ========== -->
        <div class="contact-info-card">
            <h2>Get In Touch</h2>
            <p style="color: #64748b; margin-bottom: 25px;">We'd love to hear from you! Choose your preferred way to reach us.</p>
            
            <!-- Contact Details -->
            <div class="contact-detail">
                <div class="contact-icon">📍</div>
                <div class="contact-text">
                    <h3>Visit Us</h3>
                    <p>No. 123, Galle Road, Colombo 03, Sri Lanka</p>
                </div>
            </div>
            
            <div class="contact-detail">
                <div class="contact-icon">📞</div>
                <div class="contact-text">
                    <h3>Call Us</h3>
                    <p><a href="tel:+94757276730">+94 75 727 6730</a> / <a href="tel:+94757276730">+94 75 727 6730</a></p>
                </div>
            </div>
            
            <div class="contact-detail">
                <div class="contact-icon">✉️</div>
                <div class="contact-text">
                    <h3>Email Us</h3>
                    <p><a href="mailto:info@pcpartshub.com">info@pcpartshub.com</a></p>
                    <p><a href="mailto:support@pcpartshub.com">support@pcpartshub.com</a></p>
                </div>
            </div>
            
            <!-- Social Media Section -->
            <div class="social-section">
                <h3>📱 Connect With Us on Social Media</h3>
                <div class="social-grid">
                    <a href="https://facebook.com/pcpartshub" target="_blank" class="social-card facebook">
                        <div class="social-icon">📘</div>
                        <div class="social-name">Facebook</div>
                    </a>
                    <a href="https://wa.me/94757276730" target="_blank" class="social-card whatsapp">
                        <div class="social-icon">💬</div>
                        <div class="social-name">WhatsApp</div>
                    </a>
                    <a href="https://twitter.com/pcpartshub" target="_blank" class="social-card twitter">
                        <div class="social-icon">🐦</div>
                        <div class="social-name">Twitter/X</div>
                    </a>
                    <a href="https://instagram.com/pcpartshub" target="_blank" class="social-card instagram">
                        <div class="social-icon">📷</div>
                        <div class="social-name">Instagram</div>
                    </a>
                    <a href="https://youtube.com/@pcpartshub" target="_blank" class="social-card youtube">
                        <div class="social-icon">🎥</div>
                        <div class="social-name">YouTube</div>
                    </a>
                    <a href="https://lk.linkedin.com/company/pcpartshub" target="_blank" class="social-card linkedin">
                        <div class="social-icon">🔗</div>
                        <div class="social-name">LinkedIn</div>
                    </a>
                    <a href="https://www.tiktok.com/@pcpartshub" target="_blank" class="social-card tiktok">
                        <div class="social-icon">🎵</div>
                        <div class="social-name">TikTok</div>
                    </a>
                    <a href="https://t.me/pcpartshub" target="_blank" class="social-card telegram">
                        <div class="social-icon">✈️</div>
                        <div class="social-name">Telegram</div>
                    </a>
                </div>
            </div>
            
            <!-- Business Hours -->
            <div class="business-hours">
                <h3>🕒 Business Hours</h3>
                <div class="hours-row">
                    <span class="hours-day">Monday - Friday</span>
                    <span class="hours-time">9:00 AM - 6:00 PM</span>
                </div>
                <div class="hours-row">
                    <span class="hours-day">Saturday</span>
                    <span class="hours-time">9:00 AM - 3:00 PM</span>
                </div>
                <div class="hours-row">
                    <span class="hours-day">Sunday</span>
                    <span class="hours-time">Closed <span class="hours-badge">We reply on WhatsApp</span></span>
                </div>
                <div class="hours-row">
                    <span class="hours-day">Public Holidays</span>
                    <span class="hours-time">Closed</span>
                </div>
            </div>
            
            <!-- WhatsApp Quick Chat Button -->
            <div style="margin-top: 20px;">
                <a href="https://wa.me/94757276730?text=Hello!%20I%20need%20help%20with%20computer%20parts" target="_blank" style="display: flex; align-items: center; justify-content: center; gap: 10px; background: #25d366; color: white; padding: 12px; border-radius: 50px; text-decoration: none; font-weight: bold; transition: 0.3s;">
                    <span style="font-size: 1.3rem;">💬</span>
                    Chat with us on WhatsApp
                    <span>→</span>
                </a>
            </div>
        </div>
        
        <!-- ========== RIGHT SIDE - CONTACT FORM ========== -->
        <div class="contact-form-card">
            <h2>Send us a Message</h2>
            <p style="color: #64748b; margin-bottom: 25px;">Fill out the form below and we'll get back to you within 24 hours.</p>
            
            <?php if($success): ?>
                <div class="success-message">
                    <i class="fas fa-check-circle"></i> <?php echo $success; ?>
                </div>
            <?php endif; ?>
            <?php if($error): ?>
                <div class="error-message">
                    <i class="fas fa-exclamation-circle"></i> <?php echo $error; ?>
                </div>
            <?php endif; ?>
            
            <form method="post">
                <div class="form-group">
                    <input type="text" name="name" placeholder="👤 Your Full Name" required>
                </div>
                <div class="form-group">
                    <input type="email" name="email" placeholder="📧 Your Email Address" required>
                </div>
                <div class="form-group">
                    <textarea name="message" rows="6" placeholder="💬 Your Message..." required></textarea>
                </div>
                <button type="submit" class="submit-btn">
                    <i class="fas fa-paper-plane"></i> Send Message
                </button>
            </form>
            
            <div style="margin-top: 25px; text-align: center; font-size: 0.85rem; color: #94a3b8;">
                <p>📌 We typically respond within 24 hours</p>
                <p>🔒 Your information is safe with us</p>
            </div>
        </div>
    </div>
    
    <!-- ========== GOOGLE MAP SECTION ========== -->
    <section class="map-section">
        <div class="map-container">
            <iframe 
                src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3960.9459827184766!2d79.85677931477322!3d6.914340995000536!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3ae2593da65f454f%3A0x8b8a5f5c5e5e5e5e!2sColombo%20003!5e0!3m2!1sen!2slk!4v1700000000000!5m2!1sen!2slk" 
                allowfullscreen="" 
                loading="lazy" 
                referrerpolicy="no-referrer-when-downgrade">
            </iframe>
        </div>
    </section>
</div>

<!-- ========== FLOATING QUICK CONTACT BUTTONS ========== -->
<div style="position: fixed; bottom: 20px; right: 20px; z-index: 1000; display: flex; flex-direction: column; gap: 10px;">
    <a href="https://wa.me/94757276730?text=Hello!%20I%20need%20help%20with%20computer%20parts" target="_blank" style="background: #25d366; width: 55px; height: 55px; border-radius: 50%; display: flex; align-items: center; justify-content: center; color: white; font-size: 28px; text-decoration: none; box-shadow: 0 4px 15px rgba(37, 211, 102, 0.4); transition: 0.3s;">
        💬
    </a>
    <a href="tel:+94757276730" style="background: #38bdf8; width: 55px; height: 55px; border-radius: 50%; display: flex; align-items: center; justify-content: center; color: white; font-size: 28px; text-decoration: none; box-shadow: 0 4px 15px rgba(56, 189, 248, 0.4); transition: 0.3s;">
        📞
    </a>
    <a href="mailto:info@pcpartshub.com" style="background: #ef4444; width: 55px; height: 55px; border-radius: 50%; display: flex; align-items: center; justify-content: center; color: white; font-size: 28px; text-decoration: none; box-shadow: 0 4px 15px rgba(239, 68, 68, 0.4); transition: 0.3s;">
        ✉️
    </a>
</div>

<style>
/* Contact Page Additional Styles */
.contact-hero {
    background: linear-gradient(135deg, #0f172a 0%, #1e293b 100%);
    color: white;
    padding: 60px 0;
    text-align: center;
}
.contact-hero h1 {
    font-size: 2.5rem;
    margin-bottom: 15px;
}
.contact-wrapper {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 40px;
    padding: 60px 0;
}
.contact-info-card, .contact-form-card {
    background: white;
    border-radius: 20px;
    padding: 30px;
    box-shadow: 0 10px 30px rgba(0,0,0,0.08);
}
.contact-info-card h2, .contact-form-card h2 {
    font-size: 1.5rem;
    margin-bottom: 15px;
    color: #0f172a;
    border-left: 4px solid #38bdf8;
    padding-left: 15px;
}
.contact-detail {
    display: flex;
    align-items: center;
    gap: 15px;
    margin: 25px 0;
    padding: 15px;
    background: #f8fafc;
    border-radius: 15px;
    transition: all 0.3s ease;
}
.contact-detail:hover {
    transform: translateX(5px);
    background: #f1f5f9;
}
.contact-icon {
    width: 50px;
    height: 50px;
    background: linear-gradient(135deg, #38bdf8, #0ea5e9);
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.5rem;
    color: white;
}
.contact-text h3 {
    font-size: 0.9rem;
    color: #64748b;
    margin-bottom: 5px;
}
.contact-text p, .contact-text a {
    font-size: 1rem;
    color: #0f172a;
    text-decoration: none;
    font-weight: 500;
}
.contact-text a:hover {
    color: #38bdf8;
}
.social-section {
    margin-top: 30px;
}
.social-section h3 {
    font-size: 1.1rem;
    margin-bottom: 20px;
    color: #0f172a;
}
.social-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(100px, 1fr));
    gap: 12px;
}
.social-card {
    background: #f8fafc;
    border-radius: 12px;
    padding: 15px 10px;
    text-align: center;
    text-decoration: none;
    transition: all 0.3s ease;
}
.social-card:hover {
    transform: translateY(-5px);
}
.social-card.facebook:hover { background: #1877f2; }
.social-card.whatsapp:hover { background: #25d366; }
.social-card.twitter:hover { background: #1da1f2; }
.social-card.instagram:hover { background: #e4405f; }
.social-card.youtube:hover { background: #ff0000; }
.social-card.linkedin:hover { background: #0077b5; }
.social-card.tiktok:hover { background: #000000; }
.social-card.telegram:hover { background: #0088cc; }
.social-card:hover .social-icon,
.social-card:hover .social-name {
    color: white;
}
.social-icon {
    font-size: 1.8rem;
    margin-bottom: 8px;
    display: inline-block;
}
.social-name {
    font-size: 0.75rem;
    color: #475569;
    font-weight: 500;
}
.social-card.facebook .social-icon { color: #1877f2; }
.social-card.whatsapp .social-icon { color: #25d366; }
.social-card.twitter .social-icon { color: #1da1f2; }
.social-card.instagram .social-icon { color: #e4405f; }
.social-card.youtube .social-icon { color: #ff0000; }
.social-card.linkedin .social-icon { color: #0077b5; }
.social-card.tiktok .social-icon { color: #000000; }
.social-card.telegram .social-icon { color: #0088cc; }
.business-hours {
    background: #f8fafc;
    border-radius: 15px;
    padding: 20px;
    margin-top: 20px;
}
.business-hours h3 {
    margin-bottom: 15px;
    color: #0f172a;
}
.hours-row {
    display: flex;
    justify-content: space-between;
    padding: 10px 0;
    border-bottom: 1px solid #e2e8f0;
}
.hours-row:last-child {
    border-bottom: none;
}
.hours-day {
    font-weight: 600;
    color: #0f172a;
}
.hours-time {
    color: #64748b;
}
.hours-badge {
    background: #10b981;
    color: white;
    padding: 2px 10px;
    border-radius: 20px;
    font-size: 0.7rem;
    margin-left: 8px;
}
.form-group {
    margin-bottom: 20px;
}
.form-group input,
.form-group textarea {
    width: 100%;
    padding: 14px 18px;
    border: 2px solid #e2e8f0;
    border-radius: 12px;
    font-size: 1rem;
    transition: all 0.3s ease;
    font-family: inherit;
}
.form-group input:focus,
.form-group textarea:focus {
    outline: none;
    border-color: #38bdf8;
    box-shadow: 0 0 0 3px rgba(56, 189, 248, 0.1);
}
.form-group textarea {
    resize: vertical;
}
.submit-btn {
    background: linear-gradient(135deg, #38bdf8, #0ea5e9);
    color: white;
    border: none;
    padding: 14px 30px;
    border-radius: 40px;
    font-size: 1rem;
    font-weight: bold;
    cursor: pointer;
    transition: all 0.3s ease;
    width: 100%;
}
.submit-btn:hover {
    transform: translateY(-2px);
    box-shadow: 0 10px 20px rgba(56, 189, 248, 0.3);
}
.map-section {
    padding: 0 0 60px 0;
}
.map-container {
    border-radius: 20px;
    overflow: hidden;
    box-shadow: 0 10px 30px rgba(0,0,0,0.1);
}
.map-container iframe {
    width: 100%;
    height: 400px;
    border: none;
}
.success-message {
    background: #d1fae5;
    color: #065f46;
    padding: 15px;
    border-radius: 12px;
    margin-bottom: 20px;
    text-align: center;
}
.error-message {
    background: #fee2e2;
    color: #991b1b;
    padding: 15px;
    border-radius: 12px;
    margin-bottom: 20px;
    text-align: center;
}
@media (max-width: 768px) {
    .contact-wrapper {
        grid-template-columns: 1fr;
        gap: 30px;
        padding: 30px 0;
    }
    .contact-hero h1 {
        font-size: 1.8rem;
    }
    .social-grid {
        grid-template-columns: repeat(auto-fit, minmax(80px, 1fr));
    }
    .social-icon {
        font-size: 1.5rem;
    }
    .social-name {
        font-size: 0.65rem;
    }
}
</style>

<?php require_once 'inc/footer.php'; ?>