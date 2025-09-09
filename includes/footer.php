<?php
// Database connection
require_once 'db.php';
require_once 'functions.php';
require_once 'config.php';

// Get PDO connection
$pdo = getPDO();

// Get current footer settings
try {
    $query = "SELECT * FROM footer_settings WHERE id = 1";
    $stmt = $pdo->query($query);
    $footer = $stmt->fetch();
    
    // If no settings exist, use default values
    if (!$footer) {
        $footer = [
            'description' => 'The LEO Club of ACGCET is a premier student organization dedicated to community service and leadership development since 2010.',
            'email' => 'leoclubofacgcet@gmail.com',
            'phone' => '+91 6380172840',
            'instagram' => 'https://instagram.com/leo_club_of_acgcet',
            'copyright_text' => '© %Y% LEO Club of ACGCET. All Rights Reserved. Designed by sathish'
        ];
    }
    
    // Replace %Y% with current year in copyright text
    $footer['copyright_text'] = str_replace('%Y%', date('Y'), $footer['copyright_text']);
    
} catch (PDOException $e) {
    // Fallback values if database fails
    $footer = [
        'description' => 'The LEO Club of ACGCET is a premier student organization dedicated to community service and leadership development since 2010.',
        'email' => 'leoclubofacgcet@gmail.com',
        'phone' => '+91 6380172840',
        'instagram' => 'https://instagram.com/leo_club_of_acgcet',
        'copyright_text' => '© ' . date('Y') . ' LEO Club of ACGCET. All Rights Reserved. Designed by sathish'
    ];
}
?>
</main>

<!-- Footer -->
<footer class="main-footer">
    <div class="container">
        <div class="row g-4">
            <div class="col-lg-4 col-md-6">
                <div class="footer-brand">
                    <img src="https://accet-site-media-trial.s3.ap-northeast-1.amazonaws.com/cocurricular/clubs/leologo.webp" 
                         alt="LEO Club Logo" 
                         class="footer-logo img-fluid">
                    <p class="footer-description"><?php echo htmlspecialchars($footer['description']); ?></p>
                    <?php if (!empty($footer['instagram'])): ?>
                        <div class="social-links">
                            <a href="<?php echo htmlspecialchars($footer['instagram']); ?>" target="_blank" rel="noopener noreferrer">
                                <i class="fab fa-instagram"></i>
                            </a>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
            
            <div class="col-lg-2 col-md-6">
                <div class="footer-links">
                    <h5 class="footer-title">Quick Links</h5>
                    <ul class="footer-menu">
                        <li><a href="/">Home</a></li>
                        <li><a href="about.php">About Us</a></li>
                        <li><a href="events.php">Events</a></li>
                        <li><a href="news.php">News</a></li>
                        <li><a href="office-bearers.php">Our Team</a></li>
                    </ul>
                </div>
            </div>
            
            <div class="col-lg-3 col-md-6">
                <div class="footer-contact">
                    <h5 class="footer-title">Contact Us</h5>
                    <ul class="contact-info">
                        <li class="contact-item">
                            <i class="fas fa-map-marker-alt contact-icon"></i>
                            <span>ACGCET Campus, Karaikudi</span>
                        </li>
                        <li class="contact-item">
                            <i class="fas fa-envelope contact-icon"></i>
                            <a href="mailto:<?php echo htmlspecialchars($footer['email']); ?>"><?php echo htmlspecialchars($footer['email']); ?></a>
                        </li>
                        <li class="contact-item">
                            <i class="fas fa-phone-alt contact-icon"></i>
                            <a href="tel:<?php echo htmlspecialchars(str_replace(' ', '', $footer['phone'])); ?>"><?php echo htmlspecialchars($footer['phone']); ?></a>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
        
        <div class="row">
            <div class="col-12">
                <div class="copyright">
                    <p><?php echo htmlspecialchars($footer['copyright_text']); ?></p>
                </div>
            </div>
        </div>
    </div>
</footer>

<!-- Scripts -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="/assets/js/main.js"></script>
    
<style>
:root {
    --primary: #f1c40f;
    --primary-dark: #e1b000;
    --secondary: #2c3e50;
    --light: #ffffff;
    --light-bg: #fffbea;
    --accent: #f39c12;
    --text: #333333;
    --text-light: #6c757d;
}

body {
    font-family: 'Poppins', sans-serif;
    background-color: var(--light-bg);
    color: var(--text);
    padding-top: 80px;
    display: flex;
    flex-direction: column;
    min-height: 100vh;
}

/* Footer Styles */
.main-footer {
    background: linear-gradient(135deg, var(--secondary), #1a252f);
    color: var(--light);
    padding: 60px 0 20px;
    margin-top: auto;
}

.main-footer .container {
    max-width: 1200px;
}

.footer-logo {
    height: 60px;
    margin-bottom: 20px;
    max-width: 100%;
}

.footer-brand {
    margin-bottom: 30px;
}

.footer-description {
    color: rgba(255, 255, 255, 0.8);
    margin-bottom: 20px;
    line-height: 1.6;
}

.footer-title {
    font-weight: 600;
    margin-bottom: 20px;
    position: relative;
    padding-bottom: 10px;
    color: var(--primary);
    font-size: 1.2rem;
}

.footer-title::after {
    content: '';
    position: absolute;
    bottom: 0;
    left: 0;
    width: 40px;
    height: 2px;
    background: var(--primary);
}

.footer-menu {
    list-style: none;
    padding-left: 0;
    margin: 0;
}

.footer-menu li {
    margin-bottom: 12px;
}

.footer-menu a {
    color: rgba(255, 255, 255, 0.7);
    text-decoration: none;
    transition: all 0.3s ease;
    display: inline-block;
    font-size: 0.95rem;
}

.footer-menu a:hover {
    color: var(--primary);
    transform: translateX(5px);
}

.contact-info {
    list-style: none;
    padding-left: 0;
    margin: 0;
}

.contact-item {
    margin-bottom: 15px;
    display: flex;
    align-items: flex-start;
    color: rgba(255, 255, 255, 0.8);
    line-height: 1.5;
}

.contact-icon {
    margin-right: 12px;
    color: var(--primary);
    margin-top: 3px;
    min-width: 20px;
}

.contact-item a {
    color: rgba(255, 255, 255, 0.8);
    text-decoration: none;
    transition: all 0.3s ease;
}

.contact-item a:hover {
    color: var(--primary);
    text-decoration: underline;
}

.social-links {
    display: flex;
    gap: 12px;
    margin-top: 20px;
}

.social-links a {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    width: 40px;
    height: 40px;
    background: rgba(255, 255, 255, 0.1);
    color: var(--light);
    border-radius: 50%;
    text-align: center;
    line-height: 40px;
    transition: all 0.3s ease;
}

.social-links a:hover {
    background: var(--primary);
    color: var(--secondary);
    transform: translateY(-3px);
}

.copyright {
    border-top: 1px solid rgba(255, 255, 255, 0.1);
    padding-top: 20px;
    margin-top: 40px;
    text-align: center;
    font-size: 0.9rem;
    color: rgba(255, 255, 255, 0.6);
}

.copyright p {
    margin: 0;
}

/* Responsive adjustments */
@media (max-width: 991.98px) {
    .main-footer {
        padding: 40px 0 20px;
    }
    
    .footer-brand,
    .footer-links,
    .footer-contact {
        margin-bottom: 30px;
    }
}

@media (max-width: 767.98px) {
    .footer-title {
        font-size: 1.1rem;
    }
    
    .footer-menu a,
    .contact-item {
        font-size: 0.9rem;
    }
}
</style>
    
<script>
    // Add shadow when scrolling
    window.addEventListener('scroll', function() {
        const header = document.querySelector('.main-header');
        if (window.scrollY > 10) {
            header.style.boxShadow = '0 4px 20px rgba(0, 0, 0, 0.15)';
        } else {
            header.style.boxShadow = '0 4px 20px rgba(0, 0, 0, 0.1)';
        }
    });
    
    // Mobile menu close when clicking outside
    document.addEventListener('click', function(e) {
        const navCollapse = document.querySelector('.navbar-collapse');
        const navToggler = document.querySelector('.navbar-toggler');
        
        if (window.innerWidth <= 991.98 && !e.target.closest('.navbar') && navCollapse.classList.contains('show')) {
            navCollapse.classList.remove('show');
        }
    });
</script>