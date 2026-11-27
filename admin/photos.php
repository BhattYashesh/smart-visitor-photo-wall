<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/functions.php';
require_admin();
$notice = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $id = (int)($_POST['photo_id'] ?? 0);
    $action = $_POST['action'] ?? '';
    $allowed = ['approve' => 'approved', 'reject' => 'rejected', 'delete' => 'deleted'];
    if ($id > 0 && isset($allowed[$action])) {
        $stmt = $pdo->prepare('SELECT stored_filename FROM photos WHERE photo_id=?');
        $stmt->execute([$id]);
        $file = $stmt->fetchColumn();
        $upd = $pdo->prepare('UPDATE photos SET status=?, reviewed_at=NOW() WHERE photo_id=?');
        $upd->execute([$allowed[$action], $id]);
        if ($action === 'delete' && $file) {
            $path = __DIR__ . '/../uploads/' . basename($file);
            if (is_file($path)) @unlink($path);
        }
        $notice = 'Photo status updated.';
    }
}
$filter = $_GET['status'] ?? 'all';
$sql = "SELECT p.*,v.email FROM photos p JOIN visitors v ON p.visitor_id=v.visitor_id";
$params = [];
if (in_array($filter, ['pending','approved','rejected','deleted'], true)) {
    $sql .= " WHERE p.status = ?";
    $params[] = $filter;
}
$sql .= " ORDER BY p.uploaded_at DESC";
$stmt = $pdo->prepare($sql); $stmt->execute($params); $photos = $stmt->fetchAll();
$pageTitle = 'Photo Moderation';
include __DIR__ . '/../includes/header.php';
?>
<div class="container py-5"><div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-4"><div><span class="eyebrow">ADMIN MANAGEMENT</span><h1 class="h2 fw-bold">Photo moderation</h1></div><a href="../admin-dashboard.php" class="btn btn-outline-secondary">← Dashboard</a></div>
<?php if ($notice): ?><div class="alert alert-success"><?= e($notice) ?></div><?php endif; ?>
<div class="d-flex flex-wrap gap-2 mb-4"><?php foreach (['all','pending','approved','rejected','deleted'] as $s): ?><a class="btn btn-sm <?= $filter===$s?'btn-primary':'btn-outline-primary' ?>" href="?status=<?= e($s) ?>"><?= ucfirst($s) ?></a><?php endforeach; ?></div>
<div class="row g-4">
<?php foreach ($photos as $p): ?>
<div class="col-sm-6 col-lg-4"><div class="admin-content-card h-100">
<?php if ($p['status'] !== 'deleted' && is_file(__DIR__ . '/../' . $p['file_path'])): ?><img class="photo-thumb mb-3" src="../<?= e($p['file_path']) ?>" alt="Visitor photo"><?php else: ?><div class="photo-thumb mb-3 d-flex align-items-center justify-content-center text-secondary">Photo file unavailable / deleted</div><?php endif; ?>
<div class="d-flex justify-content-between align-items-start gap-2"><strong>Photo #<?= (int)$p['photo_id'] ?></strong><?= status_badge($p['status']) ?></div>
<div class="small text-secondary text-break mt-2"><?= e($p['email']) ?><br><?= e($p['original_filename']) ?><br><?= e($p['uploaded_at']) ?></div>
<?php if ($p['status'] !== 'deleted'): ?><form method="post" class="d-flex flex-wrap gap-2 mt-3">
<input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>"><input type="hidden" name="photo_id" value="<?= (int)$p['photo_id'] ?>">
<?php if ($p['status'] !== 'approved'): ?><button name="action" value="approve" class="btn btn-success btn-sm">Approve</button><?php endif; ?>
<?php if ($p['status'] !== 'rejected'): ?><button name="action" value="reject" class="btn btn-warning btn-sm">Reject</button><?php endif; ?>
<button name="action" value="delete" class="btn btn-outline-danger btn-sm" onclick="return confirm('Permanently delete this photo?')">Delete</button>
</form><?php endif; ?>
</div></div>
<?php endforeach; ?>
<?php if (!$photos): ?><div class="col-12"><div class="empty-state">No photos found for this filter.</div></div><?php endif; ?>
</div></div>
<?php include __DIR__ . '/../includes/footer.php'; ?>
