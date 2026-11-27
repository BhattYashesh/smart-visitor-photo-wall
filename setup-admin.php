<?php
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/includes/functions.php';
$count = (int)$pdo->query('SELECT COUNT(*) FROM admins')->fetchColumn();
$message = '';
$error = '';
if ($count > 0) {
    $message = 'An administrator account already exists. For security, this setup page is now locked.';
} elseif ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $email = strtolower(trim($_POST['email'] ?? ''));
    $password = $_POST['password'] ?? '';
    $confirm = $_POST['confirm_password'] ?? '';
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $error = 'Enter a valid email address.';
    elseif (strlen($password) < 8) $error = 'Password must contain at least 8 characters.';
    elseif ($password !== $confirm) $error = 'Passwords do not match.';
    else {
        $stmt = $pdo->prepare('INSERT INTO admins (email, password_hash) VALUES (?, ?)');
        $stmt->execute([$email, password_hash($password, PASSWORD_DEFAULT)]);
        $message = 'Admin account created successfully. You can now log in.';
    }
}
$pageTitle = 'Initial Admin Setup';
include __DIR__ . '/includes/header.php';
?>
<div class="container py-5">
    <div class="login-wrap form-card">
        <h2 class="fw-bold">Create admin account</h2>
        <p class="text-secondary">Create your one administrator account. This page locks automatically after the first account is created.</p>
        <?php if ($message): ?><div class="alert alert-info"><?= e($message) ?></div><?php endif; ?>
        <?php if ($error): ?><div class="alert alert-danger"><?= e($error) ?></div><?php endif; ?>
        <?php if ($count === 0 && !$message): ?>
        <form method="post">
            <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
            <div class="mb-3"><label class="form-label">Admin email</label><input type="email" name="email" class="form-control" required maxlength="190"></div>
            <div class="mb-3"><label class="form-label">Password (minimum 8 characters)</label><input type="password" name="password" class="form-control" minlength="8" required></div>
            <div class="mb-4"><label class="form-label">Confirm password</label><input type="password" name="confirm_password" class="form-control" minlength="8" required></div>
            <button class="btn btn-primary w-100">Create admin account</button>
        </form>
        <?php endif; ?>
        <a href="admin-login.php" class="btn btn-outline-secondary w-100 mt-3">Go to admin login</a>
    </div>
</div>
<?php include __DIR__ . '/includes/footer.php'; ?>
