<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/functions.php';
require_admin();
$message = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $requestId = (int)($_POST['request_id'] ?? 0);
    $action = $_POST['action'] ?? '';
    if ($requestId > 0 && in_array($action, ['approve','reject'], true)) {
        $status = $action === 'approve' ? 'approved' : 'rejected';
        $pdo->beginTransaction();
        $find = $pdo->prepare('SELECT photo_id FROM removal_requests WHERE request_id=? FOR UPDATE');
        $find->execute([$requestId]);
        $photoId = $find->fetchColumn();
        if ($photoId) {
            $up = $pdo->prepare('UPDATE removal_requests SET status=?, resolved_at=NOW() WHERE request_id=?');
            $up->execute([$status, $requestId]);
            if ($status === 'approved') {
                $p = $pdo->prepare("UPDATE photos SET status='deleted', reviewed_at=NOW() WHERE photo_id=?");
                $p->execute([$photoId]);
            }
        }
        $pdo->commit();
        $message = 'Removal request updated.';
    }
}
$rows = $pdo->query('SELECT r.*,v.email,p.original_filename,p.stored_filename FROM removal_requests r JOIN visitors v ON r.visitor_id=v.visitor_id JOIN photos p ON r.photo_id=p.photo_id ORDER BY r.requested_at DESC')->fetchAll();
$pageTitle = 'Removal Requests';
include __DIR__ . '/../includes/header.php';
?>
<div class="container py-5"><div class="d-flex justify-content-between align-items-center mb-4"><div><span class="eyebrow">ADMIN MANAGEMENT</span><h1 class="h2 fw-bold">Photo removal requests</h1></div><a href="../admin-dashboard.php" class="btn btn-outline-secondary">← Dashboard</a></div>
<?php if ($message): ?><div class="alert alert-success"><?= e($message) ?></div><?php endif; ?>
<div class="admin-content-card"><div class="table-responsive"><table class="table table-hover"><thead><tr><th>Request</th><th>Visitor</th><th>Photo</th><th>Reason</th><th>Status</th><th>Action</th></tr></thead><tbody>
<?php foreach ($rows as $r): ?><tr><td>#<?= (int)$r['request_id'] ?><br><small><?= e($r['requested_at']) ?></small></td><td><?= e($r['email']) ?></td><td>#<?= (int)$r['photo_id'] ?> · <?= e($r['original_filename']) ?></td><td><?= e($r['reason'] ?? '') ?></td><td><?= status_badge($r['status']) ?></td><td><?php if ($r['status']==='pending'): ?><form method="post" class="d-flex gap-1"><input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>"><input type="hidden" name="request_id" value="<?= (int)$r['request_id'] ?>"><button class="btn btn-success btn-sm" name="action" value="approve">Remove</button><button class="btn btn-outline-secondary btn-sm" name="action" value="reject">Reject</button></form><?php endif; ?></td></tr><?php endforeach; ?>
<?php if (!$rows): ?><tr><td colspan="6" class="text-center text-secondary py-4">No removal requests yet.</td></tr><?php endif; ?>
</tbody></table></div></div></div>
<?php include __DIR__ . '/../includes/footer.php'; ?>
