<?php
require_once __DIR__ . '/includes/bootstrap.php';

middleware_auth();
validate_csrf();

$user = auth();
$action = $_POST['action'] ?? '';

if ($action === 'request') {
    $receiverId = (int) ($_POST['receiver_id'] ?? 0);
    $skillWantedId = (int) ($_POST['skill_wanted_id'] ?? 0);
    $skillOfferedId = (int) ($_POST['skill_offered_id'] ?? 0);
    $message = trim($_POST['message'] ?? '');

    if ($receiverId && $skillWantedId && $skillOfferedId && $receiverId != $user['id']) {
        try {
            $stmt = db()->prepare("INSERT INTO swap_requests (requester_id, receiver_id, skill_offered_id, skill_wanted_id, message) VALUES (?, ?, ?, ?, ?)");
            $stmt->execute([$user['id'], $receiverId, $skillOfferedId, $skillWantedId, $message]);

            // Create Notification for receiver
            $notif = db()->prepare("INSERT INTO notifications (member_id, title, message, type) VALUES (?, ?, ?, 'submission')");
            $notif->execute([
                $receiverId, 
                "New Swap Request", 
                "{$user['full_name']} wants to trade skills with you. Check 'My Swaps' to respond."
            ]);

            set_flash('success', 'Swap request sent successfully.');
        } catch (Exception $e) {
            set_flash('error', 'Could not send swap request.');
        }
    } else {
        set_flash('error', 'Invalid request parameters.');
    }
    redirect('dashboard?tab=network');
}

if ($action === 'accept' || $action === 'reject' || $action === 'complete') {
    $id = (int) ($_POST['id'] ?? 0);
    
    if ($id) {
        $db = db();
        try {
            if ($action === 'complete') {
                $status = 'completed';
                // Verify ownership (either party can mark as complete, but let's say receiver for now)
                $check = $db->prepare("SELECT * FROM swap_requests WHERE id = ? AND (receiver_id = ? OR requester_id = ?)");
                $check->execute([$id, $user['id'], $user['id']]);
                $request = $check->fetch();
                
                if ($request && $request['status'] === 'accepted') {
                    $stmt = $db->prepare("UPDATE swap_requests SET status = ? WHERE id = ?");
                    $stmt->execute([$status, $id]);
                    
                    // Award credits to both parties for a successful value exchange
                    adjust_balance($request['requester_id'], 20.00, "Completed skill swap with peer", 'earn');
                    adjust_balance($request['receiver_id'], 20.00, "Completed skill swap with peer", 'earn');
                    
                    set_flash('success', "Swap marked as completed. 20 credits awarded to both parties!");
                }
            } else {
                $status = ($action === 'accept') ? 'accepted' : 'rejected';
                // Verify ownership (receiver must be current user)
                $check = $db->prepare("SELECT * FROM swap_requests WHERE id = ? AND receiver_id = ?");
                $check->execute([$id, $user['id']]);
                $request = $check->fetch();

                if ($request) {
                    $stmt = $db->prepare("UPDATE swap_requests SET status = ? WHERE id = ?");
                    $stmt->execute([$status, $id]);

                    // Notify requester
                    $notif = $db->prepare("INSERT INTO notifications (member_id, title, message, type) VALUES (?, ?, ?, 'info')");
                    $notif->execute([
                        $request['requester_id'], 
                        "Swap Request " . ucfirst($status), 
                        "{$user['full_name']} has {$status} your swap request."
                    ]);

                    set_flash('success', "Request " . $status . " successfully.");
                }
            }
        } catch (Exception $e) {
            set_flash('error', 'Action failed.');
        }
    }
    redirect('dashboard?tab=swaps');
}

redirect('dashboard');
