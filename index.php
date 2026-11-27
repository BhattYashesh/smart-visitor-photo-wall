<?php
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/includes/functions.php';
$pageTitle = 'Welcome | Smart Visitor Photo Wall';
$stmt = $pdo->query("SELECT COUNT(*) FROM photos WHERE status = 'approved'");
$approvedCount = (int)$stmt->fetchColumn();
include __DIR__ . '/includes/header.php';
?>
<section class="hero-section">
    <div class="container py-5">
        <div class="row align-items-center g-4">
            <div class="col-lg-7">
                <span class="eyebrow">YOUR MOMENTS · OUR MEMORIES</span>
                <h1 class="display-4 fw-bold mt-3">Welcome to our exhibition</h1>
                <p class="lead text-secondary mt-3">Capture your moments. Share your memories. Be part of our story.</p>
                <div class="d-flex flex-wrap gap-3 mt-4">
                    <a href="register.php" class="btn btn-primary btn-lg">Upload your photos</a>
                    <a href="slideshow.php" class="btn btn-outline-dark btn-lg">Open photo wall</a>
                </div>
            </div>
            <div class="col-lg-5">
                <div class="welcome-art">
                    <div class="welcome-art-inner">
                        <div class="display-1">📸</div>
                        <h3 class="fw-bold">Every picture tells a story</h3>
                        <p class="mb-0">Make your exhibition visit memorable.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
<section class="container py-5">
    <div class="row g-4 align-items-stretch">
        <div class="col-md-4"><div class="feature-card h-100"><div class="feature-icon">✉️</div><h5>Register with email</h5><p class="text-secondary mb-0">Use your email so your future visits can be connected to the same visitor profile.</p></div></div>
        <div class="col-md-4"><div class="feature-card h-100"><div class="feature-icon">🖼️</div><h5>Share your photos</h5><p class="text-secondary mb-0">Upload one or multiple photos and accept the public-display consent before sharing.</p></div></div>
        <div class="col-md-4"><div class="feature-card h-100"><div class="feature-icon">📺</div><h5>See the photo wall</h5><p class="text-secondary mb-0">Approved photos appear on the exhibition display in a continuous slideshow.</p></div></div>
    </div>
</section>
<div class="container pb-5">
    <div class="status-strip">
        <div><span class="status-dot"></span> <?= $approvedCount > 0 ? 'The photo wall has approved memories.' : 'The photo wall is ready for its first memories.' ?></div>
        <a href="slideshow.php" class="fw-semibold">View display screen →</a>
    </div>
</div>
<?php include __DIR__ . '/includes/footer.php'; ?>
