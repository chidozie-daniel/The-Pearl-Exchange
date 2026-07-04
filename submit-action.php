<?php
require_once __DIR__ . '/includes/bootstrap.php';

middleware_auth();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect('index');
}

validate_csrf();

$slug = $_POST['slug'] ?? '';
$projectName = trim($_POST['project_name'] ?? '');
$summary = trim($_POST['summary'] ?? '');
$region = trim($_POST['region'] ?? '');
$link = trim($_POST['link'] ?? '');

if (empty($projectName) || empty($summary) || empty($region)) {
    set_flash('error', 'Please fill in all required fields.');
    redirect("submit?slug=$slug");
}

try {
    $db = db();
    $user = auth();

    $stmt = $db->prepare("INSERT INTO submissions (member_id, division_slug, project_name, summary, region, link) VALUES (?, ?, ?, ?, ?, ?)");
    $stmt->execute([$user['id'], $slug, $projectName, $summary, $region, $link]);

    // Create a notification for the admin (global)
    $stmt = $db->prepare("INSERT INTO notifications (title, message, type) VALUES (?, ?, 'submission')");
    $stmt->execute(["New Project Submission", "A new project '$projectName' has been submitted for the $slug division."]);

    set_flash('success', 'Project submitted successfully.');
    redirect("submit?slug=$slug");

} catch (Exception $e) {
    set_flash('error', 'An error occurred during submission.');
    redirect("submit?slug=$slug");
}
