<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>SMARTENROLL | Dashboard</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <!-- CSS -->
    <link rel="stylesheet" href="style.css">

    <!-- Google Font -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Bodoni+Moda:opsz,wght@6..96,600;6..96,700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>
<body class="dashboard-page">

<main class="dashboard-main">
    <div class="dashboard-header">
        <div>
            <h1>Welcome to SMARTENROLL</h1>
            <p>Select a module to continue managing Adreo Montessori Inc. records.</p>
        </div>
        <a href="login.php" class="dashboard-link">Back to Landing</a>
    </div>

    <div class="dashboard-grid">
        <a href="enroll.php" class="dash-card">
            <div class="dash-icon">
                <i class="fa-solid fa-clipboard-list"></i>
            </div>
            <div>
                <h2>Enrollment</h2>
                <p>Manage applications and requirements.</p>
            </div>
        </a>

        <a href="batch_sectioning.php" class="dash-card">
            <div class="dash-icon">
                <i class="fa-solid fa-layer-group"></i>
            </div>
            <div>
                <h2>Batch &amp; Sectioning</h2>
                <p>Organize sections and class groupings.</p>
            </div>
        </a>

        <a href="track_tuition.php" class="dash-card">
            <div class="dash-icon">
                <i class="fa-solid fa-receipt"></i>
            </div>
            <div>
                <h2>Track Tuition</h2>
                <p>Monitor balances and payment history.</p>
            </div>
        </a>

        <a href="student_list.php" class="dash-card">
            <div class="dash-icon">
                <i class="fa-solid fa-user-graduate"></i>
            </div>
            <div>
                <h2>Student List</h2>
                <p>View enrolled students and details.</p>
            </div>
        </a>
    </div>
</main>

</body>
</html>
