<?php
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/includes/functions.php';
if (is_admin_logged_in()) { header('Location: admin-dashboard.php'); exit; }
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $email = strtolower(trim($_POST['email'] ?? ''));
    $password = $_POST['password'] ?? '';
    $stmt = $pdo->prepare('SELECT admin_id, email, password_hash FROM admins WHERE email = ? LIMIT 1');
    $stmt->execute([$email]);
    $admin = $stmt->fetch();
    if ($admin && password_verify($password, $admin['password_hash'])) {
        session_regenerate_id(true);
        $_SESSION['admin_id'] = (int)$admin['admin_id'];
        $_SESSION['admin_email'] = $admin['email'];
        header('Location: admin-dashboard.php');
        exit;
    }
    $error = 'Incorrect admin email or password.';
}
$pageTitle = 'Admin Login';
include __DIR__ . '/includes/header.php';
?>
<div class="container py-5">
    <div class="login-wrap form-card">
        <div class="text-center mb-4"><div class="display-5">🔐</div><h2 class="fw-bold mt-2">Administrator login</h2><p class="text-secondary">Sign in to manage the exhibition photo wall.</p></div>
        <?php if ($error): ?><div class="alert alert-danger"><?= e($error) ?></div><?php endif; ?>
        <form method="post">
            <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
            <div class="mb-3"><label class="form-label fw-semibold">Admin email</label><input type="email" name="email" class="form-control" required maxlength="190"></div>
            <div class="mb-4"><label class="form-label fw-semibold">Password</label><input type="password" name="password" class="form-control" required></div>
            <button class="btn btn-primary btn-lg w-100">Login to dashboard</button>
        </form>
        <p class="small text-secondary text-center mt-3 mb-0">First time? <a href="setup-admin.php">Create the single admin account</a>.</p>
    </div>
</div>
<?php include __DIR__ . '/includes/footer.php'; ?>
