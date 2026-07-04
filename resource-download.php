<?php
require_once __DIR__ . '/includes/bootstrap.php';

middleware_auth();

$user = auth();
$id = (int) ($_GET['id'] ?? 0);

if ($id <= 0) {
    redirect('dashboard?tab=knowledge');
}

$db = db();
$stmt = $db->prepare("SELECT * FROM resources WHERE id = ?");
$stmt->execute([$id]);
$res = $stmt->fetch();

if (!$res) {
    set_flash('error', 'Resource not found.');
    redirect('dashboard?tab=knowledge');
}

// Allow download if unlocked OR free
$isFree = ((float) ($res['credit_cost'] ?? 0)) <= 0;
$unlocked = false;

if ($isFree) {
    $unlocked = true;
} else {
    $check = $db->prepare("SELECT 1 FROM resource_unlocks WHERE resource_id = ? AND member_id = ? LIMIT 1");
    $check->execute([$id, $user['id']]);
    $unlocked = (bool) $check->fetchColumn();
}

if (!$unlocked) {
    set_flash('error', 'Please unlock this resource to access it.');
    redirect('dashboard?tab=knowledge');
}

$path = trim((string) ($res['file_path'] ?? ''));
if ($path === '') {
    set_flash('error', 'This resource has no file attached yet. Please contact support.');
    redirect('dashboard?tab=knowledge');
}

// Support either a URL or a local file under /asset/
if (preg_match('~^https?://~i', $path)) {
    header('Location: ' . $path);
    exit;
}

$path = ltrim($path, '/\\');
$full = realpath(__DIR__ . DIRECTORY_SEPARATOR . $path);
$assetRoot = realpath(__DIR__ . DIRECTORY_SEPARATOR . 'asset');

if (!$full || !$assetRoot || !str_starts_with($full, $assetRoot) || !is_file($full)) {
    set_flash('error', 'Resource file is missing or misconfigured.');
    redirect('dashboard?tab=knowledge');
}

$filename = basename($full);
header('Content-Type: application/octet-stream');
header('Content-Disposition: attachment; filename="' . $filename . '"');
header('Content-Length: ' . filesize($full));
readfile($full);
exit;

