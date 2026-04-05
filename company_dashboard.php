<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'company') {
    header('Location: signin.php');
    exit;
}
require_once 'includes/db.php';

// If submitting a new internship
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = trim($_POST['title'] ?? '');
    $location = trim($_POST['location'] ?? '');
    $description = trim($_POST['description'] ?? '');

    if (!empty($title) && !empty($location) && !empty($description)) {
        $stmt = $pdo->prepare("INSERT INTO internships (company_id, title, description, location) VALUES (?, ?, ?, ?)");
        $stmt->execute([$_SESSION['user_id'], $title, $description, $location]);
        header('Location: company_dashboard.php?success=1');
        exit;
    } else {
        $error = "Please fill in all fields.";
    }
}

include 'includes/header.php'; 

// Fetch company's internships
$stmt = $pdo->prepare("SELECT * FROM internships WHERE company_id = ? ORDER BY created_at DESC");
$stmt->execute([$_SESSION['user_id']]);
$internships = $stmt->fetchAll();
?>

<section class="section" style="padding-top: 10rem; min-height: 80vh;">
    <div class="container">
        <div style="display: flex; justify-content: space-between; align-items: flex-end; margin-bottom: 2rem;">
            <h1 class="hero-title" style="font-size: 2.5rem; margin: 0;">Company <span class="text-gradient">Dashboard</span></h1>
            <a href="post_internship.php" class="btn btn-primary">➕ Post New Offer</a>
        </div>
        
        <?php if(isset($_GET['success'])): ?>
            <div style="background: rgba(16, 185, 129, 0.2); border: 1px solid #10b981; color: #6ee7b7; padding: 1rem; border-radius: 8px; margin-bottom: 2rem;">
                Internship offer posted successfully!
            </div>
        <?php endif; ?>

        <h3 style="margin-bottom: 1.5rem; font-size: 1.5rem;">Your Active Offers</h3>
        
        <?php if(empty($internships)): ?>
            <div class="glass-card" style="text-align: center; padding: 3rem;">
                <p style="color: var(--text-secondary);">You haven't posted any internships yet.</p>
            </div>
        <?php else: ?>
            <div class="grid-3">
                <?php foreach($internships as $internship): ?>
                    <div class="glass-card animate-up">
                        <h4 style="color: var(--text-primary); font-size: 1.25rem; margin-bottom: 0.5rem;"><?= htmlspecialchars($internship['title']) ?></h4>
                        <p style="color: var(--text-secondary); margin-bottom: 1rem; font-size: 0.9rem;">📍 <?= htmlspecialchars($internship['location']) ?> &nbsp; • &nbsp; 📅 <?= date('M d, Y', strtotime($internship['created_at'])) ?></p>
                        <p style="color: var(--text-secondary); font-size: 0.95rem; margin-bottom: 1.5rem; display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden;">
                            <?= nl2br(htmlspecialchars($internship['description'])) ?>
                        </p>
                        <div style="display: flex; gap: 0.5rem;">
                            <a href="#" class="btn btn-outline" style="flex: 1; padding: 0.5rem; font-size: 0.85rem; text-align: center;">View Applicants (0)</a>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</section>

<?php include 'includes/footer.php'; ?>
