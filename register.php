<?php
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/includes/functions.php';
$pageTitle = 'Visitor Registration & Photo Upload';
$success = $_SESSION['upload_success'] ?? null;
unset($_SESSION['upload_success']);
$error = $_SESSION['upload_error'] ?? null;
unset($_SESSION['upload_error']);
include __DIR__ . '/includes/header.php';
?>
<section class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="section-heading text-center mb-4">
                <span class="eyebrow">BE PART OF THE EXHIBITION</span>
                <h1 class="fw-bold mt-2">Share your moments</h1>
                <p class="text-secondary">Enter your email and upload your exhibition photos.</p>
            </div>
            <?php if ($success): ?>
                <div class="alert alert-success">
                    <h5 class="alert-heading">Your upload has been received!</h5>
                    <p class="mb-2"><?= e($success['message']) ?></p>
                    <p class="mb-3">Your photos will appear on the public photo wall after admin approval.</p>
                    <a class="btn btn-success" href="index.php">Go to exhibition welcome page</a>
                    <a class="btn btn-outline-success ms-2" href="register.php">Upload more photos</a>
                </div>
            <?php endif; ?>
            <?php if ($error): ?><div class="alert alert-danger"><?= e($error) ?></div><?php endif; ?>
            <div class="form-card">
                <form action="upload.php" method="post" enctype="multipart/form-data" id="uploadForm">
                    <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
                    <div class="mb-4">
                        <label for="email" class="form-label fw-semibold">Email address</label>
                        <input type="email" class="form-control form-control-lg" id="email" name="email" placeholder="you@example.com" maxlength="190" required>
                        <div class="form-text">Returning visitors: use the same email address to add photos to your existing profile.</div>
                    </div>
                    <div class="mb-4">
                        <label for="photos" class="form-label fw-semibold">Choose your photos</label>
                        <input class="form-control" type="file" id="photos" name="photos[]" accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp" multiple required>
                        <div class="form-text">JPG, JPEG, PNG or WEBP · Maximum 5 MB per photo. You can select multiple photos.</div>
                        <div id="fileSummary" class="small text-secondary mt-2"></div>
                    </div>
                    <div class="form-check consent-box mb-4">
                        <input class="form-check-input" type="checkbox" value="1" id="consent" name="consent" required>
                        <label class="form-check-label" for="consent">
                            I agree that the photos I upload may be displayed on the public exhibition screen after they are reviewed and approved. I understand that I can request removal of my photos.
                        </label>
                    </div>
                    <button type="submit" class="btn btn-primary btn-lg w-100" id="uploadButton">Upload photos</button>
                    <p class="text-center small text-secondary mt-3 mb-0">Please do not upload private, sensitive or inappropriate images.</p>
                </form>
            </div>
            <div class="text-center mt-4 small text-secondary">
                Administrator? <a href="admin-login.php">Go to admin login</a>
            </div>
        </div>
    </div>
</section>
<?php include __DIR__ . '/includes/footer.php'; ?>
