<?php
require_once __DIR__ . '/includes/bootstrap.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect('member');
}

validate_csrf();

$fullName       = trim($_POST['full_name'] ?? '');
$email          = trim($_POST['email'] ?? '');
$password       = $_POST['password'] ?? '';
$passwordConfirm = $_POST['password_confirm'] ?? '';
$memberClass    = $_POST['member_class'] ?? '';
$phone          = trim($_POST['phone'] ?? '');
$validTiers     = ['Explorer', 'Builder', 'Partner'];
$membershipTier = in_array($_POST['membership_tier'] ?? '', $validTiers, true)
                  ? $_POST['membership_tier']
                  : 'Explorer';

// Basic Validation
if (empty($fullName) || empty($email) || empty($password) || empty($passwordConfirm) || empty($memberClass)) {
    set_flash('error', 'All fields are required.');
    redirect('member');
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    set_flash('error', 'Invalid email address.');
    redirect('member');
}

if (strlen($password) < 8) {
    set_flash('error', 'Password must be at least 8 characters long.');
    redirect('member');
}

if ($password !== $passwordConfirm) {
    set_flash('error', 'Passwords do not match.');
    redirect('member');
}

try {
    $db = db();

    $stmt = $db->prepare("SELECT id FROM members WHERE email = ?");
    $stmt->execute([$email]);
    if ($stmt->fetch()) {
        set_flash('error', 'An account with this email already exists.');
        redirect('member');
    }

    $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
    $stmt = $db->prepare("INSERT INTO members (full_name, email, password, member_class, membership_tier, phone) VALUES (?, ?, ?, ?, ?, ?)");
    $stmt->execute([$fullName, $email, $hashedPassword, $memberClass, $membershipTier, $phone ?: null]);

    $newUserId = (int) $db->lastInsertId();
    ensure_wallet_row($newUserId);
    login($newUserId);

    set_flash('success', 'Welcome to the network! Your account has been created.');
    redirect('dashboard');

} catch (Exception $e) {
    set_flash('error', 'An error occurred during registration. Please try again.');
    redirect('member');
}
