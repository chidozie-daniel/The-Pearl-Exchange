<?php

/**
 * Economy Helper Functions
 */

function get_wallet(int $memberId): array
{
    $db = db();
    $stmt = $db->prepare("SELECT * FROM member_wallets WHERE member_id = ?");
    $stmt->execute([$memberId]);
    return $stmt->fetch() ?: ['balance' => 0.00];
}

function adjust_balance(int $memberId, float $amount, string $description, string $type = 'earn'): bool
{
    $db = db();
    try {
        if (function_exists('ensure_wallet_row')) {
            ensure_wallet_row($memberId);
        }

        $db->beginTransaction();

        // Update Wallet
        if ($type === 'earn') {
            $stmt = $db->prepare("UPDATE member_wallets SET balance = balance + ?, last_transaction_at = CURRENT_TIMESTAMP WHERE member_id = ?");
        } else {
            $stmt = $db->prepare("UPDATE member_wallets SET balance = balance - ?, last_transaction_at = CURRENT_TIMESTAMP WHERE member_id = ? AND balance >= ?");
            if (!$stmt->execute([$amount, $memberId, $amount]) || $stmt->rowCount() === 0) {
                $db->rollBack();
                return false;
            }
        }
        
        if ($type === 'earn') {
            $stmt->execute([$amount, $memberId]);
        }

        // Record Transaction
        $tStmt = $db->prepare("INSERT INTO transactions (member_id, amount, type, description) VALUES (?, ?, ?, ?)");
        $tStmt->execute([$memberId, $amount, $type, $description]);

        $db->commit();
        return true;
    } catch (Exception $e) {
        $db->rollBack();
        return false;
    }
}

/**
 * Recommendation Engine Helper
 */

function generate_recommendations(int $memberId): void
{
    $db = db();
    
    // Clear old non-dismissed recommendations
    $db->prepare("DELETE FROM recommendations WHERE member_id = ? AND is_dismissed = FALSE")->execute([$memberId]);

    // 1. Peer Match (Based on "Learn" skills matching others "Teach" skills)
    $stmt = $db->prepare("
        SELECT DISTINCT ms1.member_id as peer_id, s.name as skill_name
        FROM member_skills ms1
        JOIN member_skills ms2 ON ms1.skill_id = ms2.skill_id
        JOIN skills s ON ms1.skill_id = s.id
        WHERE ms2.member_id = ? AND ms2.type = 'learn' AND ms1.type = 'teach' AND ms1.member_id != ?
        LIMIT 2
    ");
    $stmt->execute([$memberId, $memberId]);
    $peers = $stmt->fetchAll();
    
    foreach ($peers as $p) {
        $rec = $db->prepare("INSERT INTO recommendations (member_id, type, target_id, reason) VALUES (?, 'peer', ?, ?)");
        $rec->execute([$memberId, $p['peer_id'], "Matches your interest in " . $p['skill_name']]);
    }

    // 2. Division Recommendation (Generic for now)
    $rec = $db->prepare("INSERT INTO recommendations (member_id, type, target_id, reason) VALUES (?, 'deal', (SELECT id FROM deals WHERE status = 'active' LIMIT 1), 'Trending opportunity in your region')");
    // Only if a deal exists
    $deal = $db->query("SELECT id FROM deals WHERE status = 'active' LIMIT 1")->fetch();
    if ($deal) {
        $rec->execute([$memberId]);
    }
}
