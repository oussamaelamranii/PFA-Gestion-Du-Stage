<?php session_start(); ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sign Up - InternConnect</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&family=Outfit:wght@400;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <div class="bg-glow"></div>
    <div class="bg-glow-right"></div>

    <div class="auth-page">
        <a href="index.php" class="logo" style="position: absolute; top: 2rem; left: 2rem;">
            <span class="text-gradient">✨ InternConnect</span>
        </a>

        <div class="auth-card glass-card animate-up">
            <div class="auth-header">
                <h1>Create an Account</h1>
                <p>Join the best internship platform today</p>
            </div>

            <?php if(isset($_SESSION['error'])): ?>
                <div style="background: rgba(239, 68, 68, 0.2); border: 1px solid rgb(239, 68, 68); color: #fca5a5; padding: 1rem; border-radius: 8px; margin-bottom: 1.5rem; text-align: center;">
                    <?= htmlspecialchars($_SESSION['error']); unset($_SESSION['error']); ?>
                </div>
            <?php endif; ?>

            <div class="tabs">
                <div class="tab-btn active" data-role="student" onclick="document.getElementById('role-input').value='student'">I'm a Student</div>
                <div class="tab-btn" data-role="company" onclick="document.getElementById('role-input').value='company'">I'm a Company</div>
            </div>

            <form action="auth/register.php" method="POST">
                <input type="hidden" name="role" id="role-input" value="student">

                <div class="form-group company-only" style="display: none;">
                    <label class="form-label">Company Name</label>
                    <input type="text" name="company_name" class="form-control" placeholder="Acme Corp">
                </div>

                <div class="form-group">
                    <label class="form-label">Full Name</label>
                    <input type="text" name="name" class="form-control" placeholder="John Doe" required>
                </div>
                
                <div class="form-group">
                    <label class="form-label">Email Address</label>
                    <input type="email" name="email" class="form-control" placeholder="john@example.com" required>
                </div>
                
                <div class="form-group">
                    <label class="form-label">Password</label>
                    <input type="password" name="password" class="form-control" placeholder="••••••••" required>
                </div>

                <button type="submit" class="btn btn-primary" style="width: 100%; margin-top: 1rem;">Create Account</button>
            </form>

            <div style="text-align: center; margin-top: 2rem; color: var(--text-secondary);">
                Already have an account? <a href="signin.php" style="color: var(--text-primary); font-weight: 500;">Sign in</a>
            </div>
        </div>
    </div>

    <script src="assets/js/main.js"></script>
</body>
</html>
