<?php
require_once __DIR__ . '/includes/bootstrap.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect('prospectus');
}

validate_csrf();

$fullName = trim($_POST['full_name'] ?? '');
$email = trim($_POST['email'] ?? '');
$organization = trim($_POST['organization'] ?? '');
$interest = $_POST['interest'] ?? '';

if (empty($fullName) || empty($email)) {
    set_flash('error', 'Please provide at least your name and email.');
    redirect('prospectus');
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    set_flash('error', 'Invalid email address.');
    redirect('prospectus');
}

try {
    $stmt = db()->prepare("INSERT INTO leads (full_name, email, organization, interest) VALUES (?, ?, ?, ?)");
    $stmt->execute([$fullName, $email, $organization, $interest]);

    set_flash('success', 'Thank you! Your request for the prospectus has been received. We will contact you shortly.');
    redirect('prospectus');
} catch (Exception $e) {
    set_flash('error', 'An error occurred. Please try again later.');
    redirect('prospectus');
}
