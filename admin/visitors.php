<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/functions.php';
require_admin();
$rows = $pdo->query("SELECT v.visitor_id,v.email,v.created_at,v.last_seen_at,COUNT(p.photo_id) AS photo_count FROM visitors v LEFT JOIN photos p ON p.visitor_id=v.visitor_id AND p.status <> 'deleted' GROUP BY v.visitor_id ORDER BY v.created_at DESC")->fetchAll();
$pageTitle = 'Registered Visitors';
include __DIR__ . '/../includes/header.php';
?>
<div class="container py-5"><div class="d-flex justify-content-between align-items-center mb-4"><div><span class="eyebrow">ADMIN MANAGEMENT</span><h1 class="h2 fw-bold">Registered visitors</h1></div><a href="../admin-dashboard.php" class="btn btn-outline-secondary">← Dashboard</a></div>
<div class="admin-content-card"><div class="table-responsive"><table class="table table-hover"><thead><tr><th>Visitor ID</th><th>Email</th><th>Registered</th><th>Last visit</th><th>Photos</th></tr></thead><tbody>
<?php foreach ($rows as $r): ?><tr><td>#<?= (int)$r['visitor_id'] ?></td><td><?= e($r['email']) ?></td><td><?= e($r['created_at']) ?></td><td><?= e($r['last_seen_at'] ?? '—') ?></td><td><?= (int)$r['photo_count'] ?></td></tr><?php endforeach; ?>
<?php if (!$rows): ?><tr><td colspan="5" class="text-center text-secondary py-4">No visitors registered yet.</td></tr><?php endif; ?>
</tbody></table></div></div></div>
<?php include __DIR__ . '/../includes/footer.php'; ?>
