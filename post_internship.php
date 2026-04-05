<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'company') {
    header('Location: signin.php');
    exit;
}
include 'includes/header.php'; 
?>

<section class="section" style="padding-top: 10rem; min-height: 80vh;">
    <div class="container" style="max-width: 600px;">
        <div class="glass-card animate-up">
            <h2 style="margin-bottom: 2rem; font-size: 2rem;">Post a New <span class="text-gradient">Internship</span></h2>
            
            <form action="company_dashboard.php" method="POST">
                <div class="form-group">
                    <label class="form-label">Job Title</label>
                    <input type="text" name="title" class="form-control" placeholder="e.g. Full Stack Developer Intern" required>
                </div>
                
                <div class="form-group">
                    <label class="form-label">Location</label>
                    <input type="text" name="location" class="form-control" placeholder="e.g. Remote, San Francisco, CA" required>
                </div>
                
                <div class="form-group">
                    <label class="form-label">Description & Requirements</label>
                    <textarea name="description" class="form-control" placeholder="Describe the role, responsibilities, and what you're looking for..." style="min-height: 200px;" required></textarea>
                </div>
                
                <div style="display: flex; gap: 1rem; margin-top: 2rem;">
                    <a href="company_dashboard.php" class="btn btn-outline" style="flex: 1; text-align: center;">Cancel</a>
                    <button type="submit" class="btn btn-primary" style="flex: 2;">Post Internship</button>
                </div>
            </form>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>
