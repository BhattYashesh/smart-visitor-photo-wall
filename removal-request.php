<?php
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/includes/functions.php';
$message = ''; $error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $email = strtolower(trim($_POST['email'] ?? ''));
    $photoId = (int)($_POST['photo_id'] ?? 0);
    $reason = trim($_POST['reason'] ?? '');
    if (!filter_var($email, FILTER_VALIDATE_EMAIL) || $photoId < 1) {
        $error = 'Please provide a valid email and photo ID.';
    } else {
        $stmt = $pdo->prepare("SELECT p.photo_id,p.visitor_id FROM photos p JOIN visitors v ON p.visitor_id=v.visitor_id WHERE p.photo_id=? AND v.email=? AND p.status <> 'deleted'");
        $stmt->execute([$photoId, $email]);
        $photo = $stmt->fetch();
        if (!$photo) $error = 'We could not find that photo for the supplied email address. Check the photo ID and email.';
        else {
            $check = $pdo->prepare("SELECT COUNT(*) FROM removal_requests WHERE photo_id=? AND status='pending'");
            $check->execute([$photoId]);
            if ((int)$check->fetchColumn() > 0) $message = 'A removal request for this photo is already pending.';
            else {
                $insert = $pdo->prepare('INSERT INTO removal_requests (photo_id, visitor_id, reason) VALUES (?, ?, ?)');
                $insert->execute([$photoId, $photo['visitor_id'], $reason ?: null]);
                $message = 'Your removal request has been sent to the administrator.';
            }
        }
    }
}
$pageTitle = 'Request Photo Removal';
include __DIR__ . '/includes/header.php';
?>
<div class="container py-5"><div class="row justify-content-center"><div class="col-lg-7"><div class="form-card">
<h1 class="h2 fw-bold">Request photo removal</h1><p class="text-secondary">To help us locate your photo, enter the same email address used during upload and the photo ID shown by the administrator or event team.</p>
<?php if ($message): ?><div class="alert alert-success"><?= e($message) ?></div><?php endif; ?><?php if ($error): ?><div class="alert alert-danger"><?= e($error) ?></div><?php endif; ?>
<form method="post"><input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
<div class="mb-3"><label class="form-label">Email address</label><input type="email" name="email" class="form-control" required></div>
<div class="mb-3"><label class="form-label">Photo ID</label><input type="number" name="photo_id" class="form-control" min="1" required></div>
<div class="mb-4"><label class="form-label">Reason (optional)</label><textarea name="reason" class="form-control" rows="3" maxlength="1000"></textarea></div>
<button class="btn btn-primary">Submit removal request</button></form>
</div></div></div></div>
<?php include __DIR__ . '/includes/footer.php'; ?>
