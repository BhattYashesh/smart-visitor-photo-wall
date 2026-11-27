<?php
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/includes/functions.php';
$pageTitle = 'Exhibition Photo Wall';
$setting = $pdo->query('SELECT photo_duration_seconds, slideshow_enabled FROM slideshow_settings WHERE setting_id = 1')->fetch();
$duration = max(1, min(60, (int)($setting['photo_duration_seconds'] ?? 5)));
include __DIR__ . '/includes/header.php';
?>
<div class="container-fluid slideshow-page py-4">
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3 px-lg-4">
        <div><div class="eyebrow">EXHIBITION MEMORIES</div><h1 class="h3 fw-bold mb-0">Our Visitor Photo Wall</h1></div>
        <a href="index.php" class="btn btn-outline-secondary btn-sm">Back to welcome page</a>
    </div>
    <div id="photoWall" class="photo-wall" data-duration="<?= $duration ?>">
        <div id="welcomeState" class="wall-welcome">
            <div class="welcome-camera">📸</div>
            <div class="eyebrow">YOU MAKE THIS EVENT SPECIAL</div>
            <h1>Welcome to our exhibition</h1>
            <p>Capture your moments. Share your memories. Be part of our story.</p>
            <a href="register.php" class="btn btn-light btn-lg mt-3">Share your photos</a>
        </div>
        <div id="slideStage" class="slide-stage d-none">
            <img id="currentSlide" src="" alt="Approved visitor photo">
            <div class="slide-caption">Exhibition memories</div>
        </div>
        <div id="wallLoading" class="wall-loading d-none">Loading photo wall…</div>
    </div>
    <div class="text-center small text-secondary mt-3">Photos shown here have been approved by the event administrator.</div>
</div>
<script src="assets/js/slideshow.js"></script>
<?php include __DIR__ . '/includes/footer.php'; ?>
