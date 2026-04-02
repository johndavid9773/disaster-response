<?php
require_once 'includes/auth.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Disaster Response System</title>
    <link rel="stylesheet" href="css/style.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
</head>
<body class="landing-page">
    <header class="navbar">
        <div class="logo">
            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><path d="M10.29 3.86L1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0z"></path><line x1="12" y1="9" x2="12" y2="13"></line><line x1="12" y1="17" x2="12.01" y2="17"></line></svg>
            Disaster Response System
        </div>
        <nav>
            <div class="dropdown">
                <button class="dropbtn nav-link">Infor<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"></polyline></svg></button>
                <div class="dropdown-content">
                    <a href="about.html">About</a>
                    <a href="news.html">News</a>
                    <a href="services.html">Services</a>
                    <a href="programme.html">Programs</a>
                    <a href="contact.html">Emergency Contacts</a>                </div>
            </div>
            <?php if (isLoggedIn()): ?>
                <a href="dashboard.php" class="nav-link">Dashboard</a>
                <a href="logout.php" class="btn outline">Logout</a>
            <?php else: ?>
                <a href="login.php" class="nav-link">Login</a>
                <a href="register.php" class="btn primary">Sign-Up</a>
            <?php endif; ?>
        </nav>
    </header>

    <main class="hero-section">
        <div class="hero-content">
            <h1>Emergency Disaster Reporting</h1>
            <p>Report emergencies in real-time. Connect with responders instantly to save lives and mitigate damage.</p>
            <div class="hero-actions">
                <a href="register.php" class="btn primary large">Report an Incident</a>
                <a href="admin_login.php" class="btn outline large admin-entry">Responder(Admin)Portal</a>
            </div>
        </div>
        <div class="hero-graphic">
            <div class="pulse-ring"></div>
            <div class="map-mockup">
                 <div class="pin"></div>
            </div>
        </div>
    </main>

    <footer class="site-footer">
        <div class="footer-top-wrapper">
            <div class="footer-top">
                <div class="footer-logo">
                    <svg width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M10.29 3.86L1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0z"></path><line x1="12" y1="9" x2="12" y2="13"></line><line x1="12" y1="17" x2="12.01" y2="17"></line></svg>
                    <div class="logo-text">
                        <h2>Disaster Response</h2>
                    </div>
                </div>
                <div class="footer-center">
                    <h2 class="support-title">Support our work</h2>
                </div>
                <div class="footer-right">
                    <a href="m-pesa_pay.php" class="btn donate-btn">Donate</a>
                </div>
            </div>
        </div>
        
        <div class="footer-main-wrapper">
            <div class="footer-main">
                <div class="footer-col">
                    <h3>Quick Links</h3>
                    <ul>
                        <li><a href="#">Careers</a></li>
                        <li><a href="#">Publications</a></li>
                        <li><a href="#">Tenders</a></li>
                        <li><a href="#">Branches and Regions</a></li>
                        <li><a href="#">Staff Portal</a></li>
                        <li><a href="#">Staff Email</a></li>
                    </ul>
                </div>
                <div class="footer-col">
                    <h3>Our Affiliates & Partners</h3>
                    <ul>
                        <li><a href="https://redcross.or.ke/">Kenya Red Cross</a></li>
                        <li><a href="https://www.redcross.org.au/globalmigrationlab/">Global Migration Lab</a></li>
                        <li><a href="https://icha.net/">ICHA</a></li>
                        <li><li><a href="#">IFRC</a></li>
                        <li><a href="#">ICRC</a></li>
                    </ul>
                </div>
                <div class="footer-col">
                    <h3>FAQs</h3>
                    <ul>
                        <li><a href = "#">Who can use this system? </a></li>
                        <li><a href = "#">What type of disasters are covered?</a></li>
                        <li><a href = "#">Do I need internet connection? </a></li>
                        <li><a href = "#">Is the system free?</a></li>
                        <li><a href = "#">Is my personal infor safe?</a></li>
                        <li><a href = "#">What happens if servers go down?</a></li>

                    </ul>
                </div>
                <div class="footer-col">
                    <h3>Contact Us</h3>
                    <ul class="contact-info">
                        <li><i class="fas fa-phone-alt"></i> <span>(+254) 792119265</span></li>
                        <li><i class="fas fa-envelope"></i> <span><a href = "https://mail.google.com/mail/u/0/?tab=rm&ogbl#inbox?compose=new">info@responders.co.ke</a></span></li>
                        <li><i class="fas fa-building"></i> <span>P. O. Box 40712 - 00100 CPA Center<br>Nairobi</span></li>
                        <li><i class="fas fa-map-marker-alt"></i> <span><a href = "https://www.google.com/maps/place/Survey+of+Kenya/data=!4m7!3m6!1s0x182f1687d0000001:0x60dca9458a33a718!8m2!3d-1.249445!4d36.857992!16s%2Fg%2F1tfkyl0v!19sChIJAQAA0IcWLxgRGKczikWp3GA?authuser=0&hl=en&rclk=1">Survey, Off Thika Road, Nairobi, Kenya</a></span></li>
                        <li class="report-concern-li"><i class="fas fa-balance-scale"></i> <a href="https://mail.google.com/mail/u/0/?tab=rm&ogbl#inbox?compose=new" class="report-link">Report a Concern</a></li>
                    </ul>
                </div>
                <div class="social-links-small">
                    <h3>Follow Us</h3>
                    <a href="https://www.facebook.com/jay.dee.229309"><i class="fab fa-facebook-f"></i></a>
                    <a href="#"><i class="fab fa-instagram"></i></a>
                    <a href="#"><i class="fab fa-x-twitter"></i></a>
                    <a href="#"><i class="fab fa-linkedin-in"></i></a>
                    <a href="#"><i class="fab fa-youtube"></i></a>
                    <a href="#"><i class="fab fa-tiktok"></i></a>

                </div>
            </div>

            <div class="footer-bottom">
                <div class="footer-copyright">
                    <p>2026 <span class="highlight-tex">Disaster Response System</span>, All Rights Reserved</p>
                </div>
                <div class="footer-bottom-links">
                    <a href="#" class="highlight-text">Accessibility Statement</a> <span class="separator">|</span> <a href="#" class="highlight-tex">Privacy Policy</a>
                </div>
            </div>
        </div>
    </footer>
</body>
</html>
