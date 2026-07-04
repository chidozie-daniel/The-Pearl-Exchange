<?php
require_once __DIR__ . '/includes/bootstrap.php';

middleware_auth();
validate_csrf();

$user = auth();
$skillId = (int) ($_POST['skill_id'] ?? 0);
$type = $_POST['type'] ?? '';

if ($skillId > 0 && ($type === 'teach' || $type === 'learn')) {
    try {
        $stmt = db()->prepare("INSERT IGNORE INTO member_skills (member_id, skill_id, type) VALUES (?, ?, ?)");
        $stmt->execute([$user['id'], $skillId, $type]);
        set_flash('success', 'Skill added to your identity.');
    } catch (Exception $e) {
        set_flash('error', 'Could not add skill.');
    }
} else {
    set_flash('error', 'Invalid skill selection.');
}

redirect('profile');
