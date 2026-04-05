<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'student') {
    header('Location: signin.php');
    exit;
}
require_once 'includes/db.php';
include 'includes/header.php'; 

// Fetch all available internships
$stmt = $pdo->query("SELECT i.*, u.company_name FROM internships i JOIN users u ON i.company_id = u.id ORDER BY i.created_at DESC");
$internships = $stmt->fetchAll();
?>

<section class="section" style="padding-top: 10rem; min-height: 80vh;">
    <div class="container">
        <h1 class="hero-title" style="font-size: 2.5rem; margin-bottom: 2rem;">Welcome back, <span class="text-gradient"><?= htmlspecialchars($_SESSION['name']) ?></span> 👋</h1>
        
        <h3 style="margin-bottom: 1.5rem; font-size: 1.5rem;">Available Internships</h3>
        
        <?php if(empty($internships)): ?>
            <div class="glass-card" style="text-align: center; padding: 3rem;">
                <p style="color: var(--text-secondary);">No internships posted yet. Check back later!</p>
            </div>
        <?php else: ?>
            <div class="grid-3">
                <?php foreach($internships as $internship): ?>
                    <div class="glass-card animate-up">
                        <div style="display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 1rem;">
                            <h4 style="color: var(--text-primary); font-size: 1.25rem;"><?= htmlspecialchars($internship['title']) ?></h4>
                            <span class="badge" style="margin: 0;">New</span>
                        </div>
                        <p style="color: var(--accent-blue); font-weight: 500; margin-bottom: 0.5rem;">🏢 <?= htmlspecialchars($internship['company_name']) ?></p>
                        <p style="color: var(--text-secondary); margin-bottom: 1rem; font-size: 0.9rem;">📍 <?= htmlspecialchars($internship['location']) ?></p>
                        <p style="color: var(--text-secondary); font-size: 0.95rem; margin-bottom: 1.5rem; display: -webkit-box; -webkit-line-clamp: 3; -webkit-box-orient: vertical; overflow: hidden;">
                            <?= nl2br(htmlspecialchars($internship['description'])) ?>
                        </p>
                        <a href="#" class="btn btn-primary" style="width: 100%; padding: 0.5rem; font-size: 0.9rem;">Apply Now</a>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</section>

<?php include 'includes/footer.php'; ?>
