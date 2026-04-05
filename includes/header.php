<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>InternConnect - The Premium Internship Platform</title>
    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&family=Outfit:wght@400;600;700;800&display=swap" rel="stylesheet">
    <!-- CSS -->
    <link rel="stylesheet" href="assets/css/style.css">
    <script>
        // Adjust paths for scripts/CSS if we are inside subfolders
        // We will assume the site is served from the root.
        const base_url = '/';
    </script>
</head>
<body>
    <div class="bg-glow"></div>
    <div class="bg-glow-right"></div>

    <!-- Navigation -->
    <nav class="navbar">
        <div class="container nav-container">
            <a href="index.php" class="logo">
                <span class="text-gradient">✨ InternConnect</span>
            </a>
            <div class="nav-links">
                <a href="index.php">Home</a>
                <a href="about.php">About Us</a>
                <a href="contact.php">Contact Us</a>
                
                <?php if(isset($_SESSION['user_id'])): ?>
                    <?php if($_SESSION['role'] === 'student'): ?>
                        <a href="student_dashboard.php">Dashboard</a>
                    <?php else: ?>
                        <a href="company_dashboard.php">Dashboard</a>
                    <?php endif; ?>
                    <a href="auth/logout.php" class="btn btn-outline" style="padding: 0.5rem 1.25rem;">Logout</a>
                <?php else: ?>
                    <a href="signin.php" class="btn btn-outline" style="padding: 0.5rem 1.25rem;">Sign In</a>
                    <a href="signup.php" class="btn btn-primary" style="padding: 0.5rem 1.25rem;">Get Started</a>
                <?php endif; ?>
            </div>
            <button class="mobile-menu-btn">☰</button>
        </div>
    </nav>
