<?php
require_once __DIR__ . '/includes/bootstrap.php';

middleware_auth();
validate_csrf();

$user = auth();
$id = (int) ($_POST['id'] ?? 0);

if ($id) {
    $db = db();
    $stmt = $db->prepare("SELECT * FROM resources WHERE id = ?");
    $stmt->execute([$id]);
    $res = $stmt->fetch();

    if ($res) {
        $alreadyUnlocked = $db->prepare("SELECT 1 FROM resource_unlocks WHERE resource_id = ? AND member_id = ? LIMIT 1");
        $alreadyUnlocked->execute([$id, $user['id']]);
        $alreadyUnlocked = (bool) $alreadyUnlocked->fetchColumn();

        if (!$alreadyUnlocked && (float) $res['credit_cost'] > 0) {
            $desc = "Unlocked resource: " . $res['title'];
            if (!adjust_balance($user['id'], (float) $res['credit_cost'], $desc, 'spend')) {
                set_flash('error', 'Insufficient balance to unlock this resource.');
                redirect('dashboard?tab=knowledge');
            }
        }

        // Record entitlement (also for free resources for auditability)
        $unlock = $db->prepare("INSERT IGNORE INTO resource_unlocks (resource_id, member_id) VALUES (?, ?)");
        $unlock->execute([$id, $user['id']]);

        set_flash('success', $alreadyUnlocked ? 'Resource already unlocked.' : 'Resource unlocked! You can now access the full report.');
    } else {
        set_flash('error', 'Resource not found.');
    }
}

redirect('dashboard?tab=knowledge');
