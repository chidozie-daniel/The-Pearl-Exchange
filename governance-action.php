<?php
require_once __DIR__ . '/includes/bootstrap.php';

middleware_auth();
validate_csrf();

$user = auth();
$proposalId = (int) ($_POST['proposal_id'] ?? 0);
$weight = (float) ($_POST['weight'] ?? 0);

if ($proposalId > 0 && $weight > 0) {
    $db = db();
    
    // Check if proposal is open
    $stmt = $db->prepare("SELECT * FROM proposals WHERE id = ? AND status = 'open' AND (ends_at IS NULL OR ends_at > NOW())");
    $stmt->execute([$proposalId]);
    $proposal = $stmt->fetch();

    if ($proposal) {
        // Attempt to spend credits
        $desc = "Voted on proposal: " . $proposal['title'];
        if (adjust_balance($user['id'], $weight, $desc, 'spend')) {
            // Record Vote
            $voteStmt = $db->prepare("INSERT INTO votes (proposal_id, member_id, weight) VALUES (?, ?, ?)");
            $voteStmt->execute([$proposalId, $user['id'], $weight]);

            set_flash('success', "Vote cast successfully! You contributed " . number_format($weight, 0) . " credits to this initiative.");
        } else {
            set_flash('error', "Insufficient credits to cast this vote.");
        }
    } else {
        set_flash('error', "This proposal is no longer open for voting.");
    }
} else {
    set_flash('error', "Invalid voting parameters.");
}

redirect('dashboard?tab=governance');
