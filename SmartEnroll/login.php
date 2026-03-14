<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>SMARTENROLL | Login</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <!-- CSS -->
    <link rel="stylesheet" href="style.css">

    <!-- Google Font -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Bodoni+Moda:opsz,wght@6..96,600;6..96,700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>
<body class="login-page">

<main class="login-main">
    <div class="login-panel">
        <div class="login-intro">
            <h1>Welcome to SMARTENROLL</h1>
            <p>Your official platform for accessing enrollment records, academic resources, and collaboration tools.</p>
            <p class="login-intro-sub">
                Built for Adreo Montessori Inc. to keep admissions organized, accurate, and responsive.
            </p>
            <p class="login-intro-sub">
                Sign in to manage applications, verify requirements, and guide families through each enrollment step.
            </p>
        </div>

        <div class="login-card">
            <h2>Staff Login</h2>
            <p class="login-subtitle">Use your SMARTENROLL credentials.</p>
            <form class="login-form" action="dashboard.php" method="post">
                <label>
                    Email Address
                    <input type="email" name="email" placeholder="adreomontessori@gmail.com" required>
                </label>
                <label>
                    Password
                    <div class="password-field">
                        <input type="password" name="password" placeholder="adreo" required>
                        <span class="password-icon"><i class="fa-solid fa-eye"></i></span>
                    </div>
                </label>
                <div class="login-meta">
                    <label class="remember">
                        <input type="checkbox" name="remember">
                        Remember me
                    </label>
                    <a href="#" class="forgot">Forgot password?</a>
                </div>
                <button class="login-submit" type="submit">Sign In</button>
                <div class="login-help">
                    <p>Need access? Contact the admissions administrator.</p>
                    <a href="contact.php">Go to Contact Page</a>
                </div>
            </form>
        </div>
    </div>
</main>

<script src="script.js"></script>
</body>
</html>
