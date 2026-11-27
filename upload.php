<?php
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/includes/functions.php';

function upload_fail(string $message): void {
    $_SESSION['upload_error'] = $message;
    header('Location: register.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: register.php');
    exit;
}
verify_csrf();

$email = strtolower(trim($_POST['email'] ?? ''));
if (!filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($email) > 190) {
    upload_fail('Please enter a valid email address.');
}
if (empty($_POST['consent'])) {
    upload_fail('Consent is required before uploading photos.');
}
if (!isset($_FILES['photos']) || !is_array($_FILES['photos']['name'])) {
    upload_fail('Please select at least one photo.');
}

$names = $_FILES['photos']['name'];
$count = count($names);
if ($count < 1 || $count > 20) {
    upload_fail('Please select between 1 and 20 photos per upload.');
}

$uploadDir = __DIR__ . '/uploads/';
if (!is_dir($uploadDir) && !mkdir($uploadDir, 0755, true)) {
    upload_fail('The upload folder could not be created. Please contact the administrator.');
}
if (!is_writable($uploadDir)) {
    upload_fail('The upload folder is not writable. Please check its permissions.');
}

$allowed = [
    'jpg' => 'image/jpeg',
    'jpeg' => 'image/jpeg',
    'png' => 'image/png',
    'webp' => 'image/webp'
];
$finfo = new finfo(FILEINFO_MIME_TYPE);
$validFiles = [];
$errors = [];

for ($i = 0; $i < $count; $i++) {
    $err = $_FILES['photos']['error'][$i] ?? UPLOAD_ERR_NO_FILE;
    $original = basename((string)$names[$i]);
    if ($err !== UPLOAD_ERR_OK) {
        $errors[] = $original . ': upload failed (code ' . (int)$err . ').';
        continue;
    }
    $tmp = $_FILES['photos']['tmp_name'][$i];
    $size = (int)$_FILES['photos']['size'][$i];
    $ext = strtolower(pathinfo($original, PATHINFO_EXTENSION));
    $mime = $finfo->file($tmp);
    if (!isset($allowed[$ext]) || $allowed[$ext] !== $mime || !getimagesize($tmp)) {
        $errors[] = $original . ': unsupported or invalid image. Use JPG, JPEG, PNG or WEBP.';
        continue;
    }
    if ($size <= 0 || $size > 5 * 1024 * 1024) {
        $errors[] = $original . ': file must be smaller than or equal to 5 MB.';
        continue;
    }
    $validFiles[] = ['tmp' => $tmp, 'original' => $original, 'size' => $size, 'mime' => $mime, 'ext' => $ext];
}

if (!$validFiles) {
    upload_fail($errors ? implode(' ', $errors) : 'No valid photos were selected.');
}

try {
    $pdo->beginTransaction();
    $find = $pdo->prepare('SELECT visitor_id FROM visitors WHERE email = ? LIMIT 1');
    $find->execute([$email]);
    $visitorId = $find->fetchColumn();

    if (!$visitorId) {
        $insertVisitor = $pdo->prepare('INSERT INTO visitors (email, last_seen_at) VALUES (?, NOW())');
        $insertVisitor->execute([$email]);
        $visitorId = (int)$pdo->lastInsertId();
    } else {
        $updateVisitor = $pdo->prepare('UPDATE visitors SET last_seen_at = NOW() WHERE visitor_id = ?');
        $updateVisitor->execute([$visitorId]);
    }

    $insertPhoto = $pdo->prepare(
        "INSERT INTO photos (visitor_id, original_filename, stored_filename, file_path, mime_type, file_size, status)
         VALUES (?, ?, ?, ?, ?, ?, 'pending')"
    );
    $storedPaths = [];
    foreach ($validFiles as $file) {
        $stored = bin2hex(random_bytes(18)) . '.' . $file['ext'];
        $destination = $uploadDir . $stored;
        if (!move_uploaded_file($file['tmp'], $destination)) {
            throw new RuntimeException('Could not save one of the uploaded photos.');
        }
        $storedPaths[] = $destination;
        $insertPhoto->execute([
            $visitorId,
            $file['original'],
            $stored,
            'uploads/' . $stored,
            $file['mime'],
            $file['size']
        ]);
    }
    $pdo->commit();

    $_SESSION['upload_success'] = [
        'message' => count($validFiles) . ' photo(s) uploaded successfully. ' .
            (count($errors) ? count($errors) . ' file(s) were skipped: ' . implode(' ', $errors) : '')
    ];
    header('Location: register.php');
    exit;
} catch (Throwable $e) {
    if ($pdo->inTransaction()) $pdo->rollBack();
    foreach (($storedPaths ?? []) as $saved) {
        if (is_file($saved)) @unlink($saved);
    }
    upload_fail('We could not complete the upload. Please try again. ' . $e->getMessage());
}
