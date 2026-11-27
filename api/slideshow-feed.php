<?php
require_once __DIR__ . '/../config/database.php';
header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store, no-cache, must-revalidate, max-age=0');
$stmt = $pdo->query("SELECT photo_id, stored_filename FROM photos WHERE status = 'approved' ORDER BY uploaded_at ASC, photo_id ASC");
$photos = [];
while ($row = $stmt->fetch()) {
    $photos[] = [
        'id' => (int)$row['photo_id'],
        // 'src' => '/uploads/' . rawurlencode($row['stored_filename'])
        'src' => '/smart-visitor-photo-wall/uploads/' . rawurlencode($row['stored_filename'])
    ];
}
$settings = $pdo->query('SELECT photo_duration_seconds, slideshow_enabled FROM slideshow_settings WHERE setting_id = 1')->fetch();
echo json_encode([
    'photos' => $photos,
    'duration' => max(1, min(60, (int)($settings['photo_duration_seconds'] ?? 5))) * 1000,
    'enabled' => (bool)($settings['slideshow_enabled'] ?? true)
]);
