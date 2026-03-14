<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>SMARTENROLL | Adreo Montessori Inc.</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <!-- CSS -->
    <link rel="stylesheet" href="style.css">

    <!-- Google Font -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Bodoni+Moda:opsz,wght@6..96,600;6..96,700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <!-- AOS CSS -->
    <link href="https://unpkg.com/aos@2.3.4/dist/aos.css" rel="stylesheet">
</head>
<body id="main-screen">

<!-- Background Slideshow -->
<div class="slideshow">
    <img src="assets/img1.jpg" class="slide active" alt="Campus image">
    <img src="assets/img2.jpg" class="slide" alt="Classroom image">
    <img src="assets/img3.jpg" class="slide" alt="Learning image">
    <img src="assets/img4.jpg" class="slide" alt="Students image">
</div>

<!-- Overlay -->
<div class="overlay"></div>

<!-- Header -->
<header class="landing-header">
    <a href="#main-screen" class="logo" aria-label="Go to main screen">
        <img src="assets/logo.png" alt="Adreo Montessori Inc. Logo">
        <span>SMARTENROLL</span>
    </a>

    <div class="header-actions">
        <a href="login.php" class="header-action-btn">Login</a>
    </div>
</header>

<!-- Hero Section -->
<section class="hero hero-landing">
    <div class="hero-badges" data-aos="fade-down">
        <span class="pill"><i class="fa-solid fa-school"></i> Adreo Montessori Inc.</span>
        <span class="pill"><i class="fa-solid fa-shield-heart"></i> Safe, Guided Enrollment</span>
        <span class="pill"><i class="fa-solid fa-laptop"></i> Modern System</span>
    </div>

    <h1 data-aos="fade-up">SMARTENROLL for Adreo Montessori Inc.</h1>
    <p data-aos="fade-up" data-aos-delay="100">
        A dedicated enrollment management system that simplifies admissions, organizes records, and
        provides a smooth experience for families and staff.
    </p>

    <div class="hero-stats" data-aos="fade-up" data-aos-delay="300">
        <div class="stat-card">
            <h3>5+</h3>
            <p>Programs Offered</p>
        </div>
        <div class="stat-card">
            <h3>100%</h3>
            <p>Guided Admissions</p>
        </div>
        <div class="stat-card">
            <h3>24/7</h3>
            <p>Online Access</p>
        </div>
    </div>
</section>

<!-- Highlights -->
<section class="section about-landing">
    <div class="section-inner" data-aos="fade-up">
        <div class="section-title">
            <p class="eyebrow">Why SMARTENROLL</p>
            <h2>Faster admissions with clear, organized workflows.</h2>
        </div>
        <div class="about-grid">
            <div class="about-card">
                <h3>Streamlined Intake</h3>
                <p>Collect and review requirements with clear steps for parents.</p>
            </div>
            <div class="about-card">
                <h3>Centralized Records</h3>
                <p>Securely manage student profiles and enrollment history.</p>
            </div>
            <div class="about-card">
                <h3>Better Communication</h3>
                <p>Keep families informed through a guided, transparent process.</p>
            </div>
        </div>
    </div>
</section>

<!-- Features -->
<section class="section features">
    <div class="section-inner">
        <div class="section-title" data-aos="fade-up">
            <p class="eyebrow">Core Features</p>
            <h2>Designed for the Adreo Montessori enrollment team.</h2>
        </div>
        <div class="feature-grid">
            <div class="feature-card" data-aos="zoom-in">
                <i class="fa-solid fa-file-circle-check"></i>
                <h3>Requirements Tracker</h3>
                <p>Know exactly which documents are complete or pending.</p>
            </div>
            <div class="feature-card" data-aos="zoom-in" data-aos-delay="100">
                <i class="fa-solid fa-calendar-check"></i>
                <h3>Scheduling Tools</h3>
                <p>Plan visits, assessments, and interviews with ease.</p>
            </div>
            <div class="feature-card" data-aos="zoom-in" data-aos-delay="200">
                <i class="fa-solid fa-chart-line"></i>
                <h3>Enrollment Insights</h3>
                <p>Track progress and spot bottlenecks quickly.</p>
            </div>
            <div class="feature-card" data-aos="zoom-in" data-aos-delay="300">
                <i class="fa-solid fa-user-group"></i>
                <h3>Program Matching</h3>
                <p>Route applications to the right program every time.</p>
            </div>
        </div>
    </div>
</section>

<!-- Footer -->
<footer class="site-footer">
    <div class="footer-container">

        <!-- Logo / Brand -->
        <div class="footer-brand">
            <img src="assets/logo.png" alt="Adreo Montessori Inc. Logo">
        </div>

        <!-- Contact Us -->
        <div class="footer-column">
            <h3>Contact Us</h3>
            <p>0945 467 5202</p>
            <p>Units 43-44 Ground floor Great Mall</p>
            <p>Xevera Plaza, Mabalacat, Philippines, 2010</p>

            <div class="social-icons">
                <a href="https://www.facebook.com/adreomontessoriofficial"><i class="fab fa-facebook-f"></i></a>
                <a href="https://www.instagram.com/adreomontessori?igsh=ZzNmN2F3NHUwNmds"><i class="fab fa-instagram"></i></a>
                <a href="https://www.tiktok.com/@adreo.montessori?_r=1&_t=ZS-94UU1jhKxhC"><i class="fab fa-tiktok"></i></a>
            </div>
        </div>

    </div>

    <!-- Bottom Bar -->
    <div class="footer-bottom">
        &copy; <?php echo date("Y"); ?> SMARTENROLL. All Rights Reserved.
    </div>
</footer>

<!-- AOS JS -->
<script src="https://unpkg.com/aos@2.3.4/dist/aos.js"></script>
<script>
  AOS.init({
    duration: 1000,
    once: true,
    easing: 'ease-in-out'
  });
</script>
<!-- JS -->
<script src="script.js"></script>
</body>
</html>
