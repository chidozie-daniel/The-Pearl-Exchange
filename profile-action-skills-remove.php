<?php
require_once __DIR__ . '/includes/bootstrap.php';

middleware_auth();
validate_csrf();

$user = auth();
$id = (int) ($_POST['id'] ?? 0);

if ($id > 0) {
    try {
        $stmt = db()->prepare("DELETE FROM member_skills WHERE id = ? AND member_id = ?");
        $stmt->execute([$id, $user['id']]);
        set_flash('success', 'Skill removed.');
    } catch (Exception $e) {
        set_flash('error', 'Could not remove skill.');
    }
}

redirect('profile');
