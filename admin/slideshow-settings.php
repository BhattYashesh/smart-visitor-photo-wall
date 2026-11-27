<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/functions.php';
require_admin();
$message = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $duration = max(1, min(60, (int)($_POST['duration'] ?? 5)));
    $enabled = isset($_POST['enabled']) ? 1 : 0;
    $stmt = $pdo->prepare('UPDATE slideshow_settings SET photo_duration_seconds=?, slideshow_enabled=? WHERE setting_id=1');
    $stmt->execute([$duration, $enabled]);
    $message = 'Slideshow settings saved.';
}
$settings = $pdo->query('SELECT * FROM slideshow_settings WHERE setting_id=1')->fetch();
$pageTitle = 'Slideshow Settings';
include __DIR__ . '/../includes/header.php';
?>
<div class="container py-5"><div class="d-flex justify-content-between align-items-center mb-4"><div><span class="eyebrow">ADMIN MANAGEMENT</span><h1 class="h2 fw-bold">Slideshow settings</h1></div><a href="../admin-dashboard.php" class="btn btn-outline-secondary">← Dashboard</a></div>
<div class="admin-content-card" style="max-width:650px"><?php if ($message): ?><div class="alert alert-success"><?= e($message) ?></div><?php endif; ?>
<form method="post"><input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
<div class="mb-4"><label class="form-label fw-semibold">Photo display duration (seconds)</label><input type="number" name="duration" class="form-control" min="1" max="60" value="<?= (int)($settings['photo_duration_seconds'] ?? 5) ?>" required><div class="form-text">Default is 5 seconds. Allowed range: 1–60 seconds.</div></div>
<div class="form-check form-switch mb-4"><input class="form-check-input" type="checkbox" name="enabled" id="enabled" <?= !empty($settings['slideshow_enabled'])?'checked':'' ?>><label class="form-check-label" for="enabled">Enable automatic slideshow</label></div>
<button class="btn btn-primary">Save settings</button> <a href="../slideshow.php" target="_blank" class="btn btn-outline-secondary">Open display</a>
</form></div></div>
<?php include __DIR__ . '/../includes/footer.php'; ?>
