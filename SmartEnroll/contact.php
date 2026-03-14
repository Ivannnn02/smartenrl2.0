<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>SMARTENROLL | Contact</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <!-- CSS -->
    <link rel="stylesheet" href="style.css">

    <!-- Google Font -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Bodoni+Moda:opsz,wght@6..96,600;6..96,700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>
<body class="contact-page">

<!-- Header -->
<header>
    <a href="index.php#main-screen" class="logo" aria-label="Go to main screen">
        <img src="assets/logo.png" alt="AMI Nexus Logo">
        <span>SMARTENROLL</span>
    </a>

    <nav>
        <a href="index.php#main-screen">Home</a>
        <a href="#">About us</a>
        <a href="index.php#programs">Programs</a>
        <a href="contact.php">Contact</a>
    </nav>


</header>

<main>
    <section class="contact-hero">
        <div class="contact-hero-inner">
            <h1>Contact Us</h1>
            <p>Reach Adreo Montessori Inc. for inquiries, campus visits, and enrollment assistance.</p>
        </div>
    </section>

    <section class="contact-details">
        <div class="contact-grid">
            <div class="contact-card">
                <h2>Adreo Montessori Inc.</h2>
                <p class="contact-line"><i class="fa-solid fa-phone"></i> 0945 467 5202</p>
                <p class="contact-line"><i class="fa-solid fa-envelope"></i> admin@adreo-montessori.com</p>
                <p class="contact-line"><i class="fa-solid fa-location-dot"></i> Units 43-44 Ground floor Great Mall</p>
                <p class="contact-line">Xevera Plaza, Mabalacat, Philippines, 2010</p>
                <p class="contact-line"><i class="fa-solid fa-clock"></i> Mon-Fri 8:00 AM - 5:00 PM</p>
                <div class="contact-actions">
                    <a class="contact-action-btn" href="tel:09454675202"><i class="fa-solid fa-phone"></i> Call Now</a>
                    <a class="contact-action-btn ghost" href="mailto:admin@adreo-montessori.com"><i class="fa-solid fa-envelope"></i> Email Us</a>
                </div>
                <div class="contact-social">
                    <a href="https://www.facebook.com/adreomontessoriofficial" aria-label="Facebook"><i class="fab fa-facebook-f"></i></a>
                    <a href="https://www.instagram.com/adreomontessori?igsh=ZzNmN2F3NHUwNmds" aria-label="Instagram"><i class="fab fa-instagram"></i></a>
                    <a href="https://www.tiktok.com/@adreo.montessori?_r=1&_t=ZS-94UU1jhKxhC" aria-label="TikTok"><i class="fab fa-tiktok"></i></a>
                </div>
            </div>

            <div class="contact-card map-card">
                <h2>Location Map</h2>
                <div class="map-embed">
                    <iframe
                        title="Adreo Montessori Inc. Map"
                        src="https://www.google.com/maps?q=Adreo%20Montessori%20Inc%2C%20Great%20Mall%20Xevera%20Plaza%2C%20Mabalacat%2C%20Pampanga&output=embed"
                        loading="lazy"
                        referrerpolicy="no-referrer-when-downgrade">
                    </iframe>
                </div>
            </div>
        </div>
    </section>

    <section class="contact-extra">
        <div class="contact-grid contact-grid-3">
            <div class="contact-card">
                <h2>Admission Hours</h2>
                <ul class="contact-list">
                    <li>Monday - Friday: 8:00 AM - 5:00 PM</li>
                    <li>Saturday: 8:00 AM - 12:00 PM</li>
                    <li>Sunday: Closed</li>
                </ul>
            </div>
            <div class="contact-card">
                <h2>What to Bring</h2>
                <ul class="contact-list">
                    <li>Birth certificate (PSA)</li>
                    <li>Report card or transcript</li>
                    <li>2x2 photo</li>
                    <li>Medical record (if available)</li>
                </ul>
            </div>
            <div class="contact-card">
                <h2>Quick Answers</h2>
                <ul class="contact-list">
                    <li>Walk-ins accepted during office hours</li>
                    <li>Campus visits by appointment</li>
                    <li>Tuition details upon inquiry</li>
                </ul>
            </div>
        </div>
    </section>

    <section class="contact-form-section">
        <div class="contact-form-wrap">
            <div class="contact-form-header">
                <h2>Send a Message</h2>
                <p>We will reply within 1-2 business days.</p>
            </div>
            <form class="contact-form" action="#" method="post">
                <div class="contact-form-row">
                    <label>
                        Full Name
                        <input type="text" name="full_name" placeholder="Juan Dela Cruz" required>
                    </label>
                    <label>
                        Email Address
                        <input type="email" name="email" placeholder="you@email.com" required>
                    </label>
                </div>
                <div class="contact-form-row">
                    <label>
                        Contact Number
                        <input type="tel" name="phone" placeholder="09xx xxx xxxx">
                    </label>
                    <label>
                        Child's Program
                        <select name="program">
                            <option value="">Select program</option>
                            <option value="toddler">Toddler</option>
                            <option value="casa">Casa</option>
                            <option value="kindergarten">Kindergarten</option>
                            <option value="brave-sped">Brave SpEd</option>
                            <option value="elementary">Elementary</option>
                        </select>
                    </label>
                </div>
                <label>
                    Message
                    <textarea name="message" rows="5" placeholder="Tell us how we can help." required></textarea>
                </label>
                <button class="contact-submit" type="submit">Send Message</button>
            </form>
        </div>
    </section>
</main>

<!-- Footer -->
<footer class="site-footer">
    <div class="footer-container">

        <!-- Logo / Brand -->
        <div class="footer-brand">
            <img src="assets/logo.png" alt="AMI Nexus Logo">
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

        <!-- Quick Links -->
        <div class="footer-column">
            <h3>Quick Links</h3>
            <a href="index.php#main-screen">Home</a>
            <a href="#">About Us</a>
            <a href="index.php#programs">Programs</a>
            <a href="contact.php">Contact</a>
        </div>

    </div>

    <!-- Bottom Bar -->
    <div class="footer-bottom">
        &copy; <?php echo date("Y"); ?> SMARTENROLL. All Rights Reserved.
    </div>
</footer>

</body>
</html>
