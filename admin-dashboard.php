<?php
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/includes/functions.php';
require_admin();
$visitors = (int)$pdo->query('SELECT COUNT(*) FROM visitors')->fetchColumn();
$totalPhotos = (int)$pdo->query("SELECT COUNT(*) FROM photos WHERE status <> 'deleted'")->fetchColumn();
$pending = (int)$pdo->query("SELECT COUNT(*) FROM photos WHERE status = 'pending'")->fetchColumn();
$approved = (int)$pdo->query("SELECT COUNT(*) FROM photos WHERE status = 'approved'")->fetchColumn();
$rejected = (int)$pdo->query("SELECT COUNT(*) FROM photos WHERE status = 'rejected'")->fetchColumn();
$recent = $pdo->query("SELECT p.photo_id,p.original_filename,p.status,p.uploaded_at,v.email FROM photos p JOIN visitors v ON p.visitor_id=v.visitor_id ORDER BY p.uploaded_at DESC LIMIT 8")->fetchAll();
$pageTitle = 'Admin Dashboard';
include __DIR__ . '/includes/header.php';
?>
<div class="container-fluid py-4 admin-shell">
<div class="container">
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-4"><div><span class="eyebrow">CONTROL CENTER</span><h1 class="h2 fw-bold mb-0">Admin Dashboard</h1><div class="text-secondary small">Signed in as <?= e($_SESSION['admin_email'] ?? '') ?></div></div><a href="logout.php" class="btn btn-outline-danger">Logout</a></div>
    <div class="row g-3 mb-4">
        <?php foreach ([['Total visitors',$visitors,'👥'],['Uploaded photos',$totalPhotos,'🖼️'],['Pending approval',$pending,'⏳'],['Approved photos',$approved,'✅'],['Rejected photos',$rejected,'🚫']] as $card): ?>
        <div class="col-6 col-lg"><div class="stat-card"><div class="text-secondary small"><?= e($card[0]) ?></div><div class="d-flex justify-content-between align-items-center"><div class="number"><?= (int)$card[1] ?></div><span class="fs-3"><?= $card[2] ?></span></div></div></div>
        <?php endforeach; ?>
    </div>
    <div class="row g-4">
        <div class="col-lg-3"><div class="admin-sidebar"><h5 class="fw-bold mb-3">Management</h5><a class="active" href="admin-dashboard.php">▦ Dashboard</a><a href="admin/visitors.php">👥 Visitors</a><a href="admin/photos.php">🖼️ Photo moderation</a><a href="admin/slideshow-settings.php">▶ Slideshow settings</a><a href="admin/removal-requests.php">✉ Removal requests</a><hr><a href="slideshow.php" target="_blank">↗ Open public display</a></div></div>
        <div class="col-lg-9"><div class="admin-content-card"><div class="d-flex justify-content-between align-items-center mb-3"><h5 class="fw-bold mb-0">Recent photo uploads</h5><a href="admin/photos.php">View all</a></div>
            <?php if (!$recent): ?><div class="empty-state">No photos have been uploaded yet.</div><?php else: ?>
            <div class="table-responsive"><table class="table table-hover"><thead><tr><th>Photo ID</th><th>Visitor email</th><th>Filename</th><th>Status</th><th>Uploaded</th></tr></thead><tbody>
            <?php foreach ($recent as $r): ?><tr><td>#<?= (int)$r['photo_id'] ?></td><td><?= e($r['email']) ?></td><td><?= e($r['original_filename']) ?></td><td><?= status_badge($r['status']) ?></td><td><?= e($r['uploaded_at']) ?></td></tr><?php endforeach; ?>
            </tbody></table></div><?php endif; ?>
        </div></div>
    </div>
</div>
</div>
<?php include __DIR__ . '/includes/footer.php'; ?>
