<?php
require_once __DIR__ . '/includes/bootstrap.php';

middleware_admin();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect('admin');
}

validate_csrf();

$id     = (int) ($_POST['id'] ?? 0);
$status = $_POST['status'] ?? '';
$action = $_POST['action'] ?? '';

if ($action === 'create_deal') {
    $div = $_POST['division_slug'] ?? '';
    $title = trim($_POST['title'] ?? '');
    $region = trim($_POST['region'] ?? '');
    $raise = trim($_POST['target_raise'] ?? '');
    $summary = trim($_POST['summary'] ?? '');

    $stmt = db()->prepare("INSERT INTO deals (division_slug, title, region, target_raise, summary, status) VALUES (?, ?, ?, ?, ?, 'active')");
    $stmt->execute([$div, $title, $region, $raise, $summary]);

    set_flash('success', 'New deal opportunity published.');
    redirect('admin?view=deals');
}

if ($action === 'create_resource') {
    $div = $_POST['division_slug'] ?? '';
    $title = trim($_POST['title'] ?? '');
    $cost = (float) ($_POST['credit_cost'] ?? 0);
    $class = $_POST['min_member_class'] ?? 'Professional';
    $summary = trim($_POST['summary'] ?? '');

    $stmt = db()->prepare("INSERT INTO resources (division_slug, title, credit_cost, min_member_class, summary) VALUES (?, ?, ?, ?, ?)");
    $stmt->execute([$div, $title, $cost, $class, $summary]);

    set_flash('success', 'Research resource added to repository.');
    redirect('admin?view=resources');
}

if ($action === 'update_division') {
    $slug = $_POST['slug'] ?? '';
    $title = trim($_POST['title'] ?? '');
    $icon = trim($_POST['icon'] ?? 'layers');
    $hero_tagline = trim($_POST['hero_tagline'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $content_json = $_POST['content_json'] ?? '';

    $stmt = db()->prepare("UPDATE divisions SET title = ?, icon = ?, hero_tagline = ?, description = ?, content_json = ? WHERE slug = ?");
    $stmt->execute([$title, $icon, $hero_tagline, $description, $content_json, $slug]);

    set_flash('success', 'Division updated successfully.');
    redirect('admin?view=divisions');
}

if (!$id || !in_array($status, ['approved', 'rejected'])) {
    redirect('admin?view=submissions');
}

$db = db();
$db->prepare("UPDATE submissions SET status = ? WHERE id = ?")->execute([$status, $id]);

// Notify the submitting member
$sub = $db->prepare("SELECT s.project_name, s.member_id FROM submissions s WHERE s.id = ?");
$sub->execute([$id]);
$sub = $sub->fetch();
if ($sub) {
    $title = "Submission " . ucfirst($status);
    $msg = "Your project '" . $sub['project_name'] . "' has been " . $status . " by the review committee.";
    $db->prepare("INSERT INTO notifications (member_id, title, message, type) VALUES (?, ?, ?, 'submission')")
        ->execute([(int) $sub['member_id'], $title, $msg]);
}

set_flash('success', 'Submission ' . $status . '.');
redirect('admin?view=submissions');
