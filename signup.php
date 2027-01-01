<?php
declare(strict_types=1);

require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/config/db.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect('index.php?auth=signup');
}

verify_csrf();

$fullName = trim((string) ($_POST['full_name'] ?? ''));
$email    = trim((string) ($_POST['email'] ?? ''));
$password = (string) ($_POST['password'] ?? '');

if ($fullName === '' || mb_strlen($fullName) < 2) {
    set_flash('error', 'Please enter your full name (at least 2 characters).');
    redirect('index.php?auth=signup');
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    set_flash('error', 'Please enter a valid email address.');
    redirect('index.php?auth=signup');
}

if (strlen($password) < 6) {
    set_flash('error', 'Password must be at least 6 characters long.');
    redirect('index.php?auth=signup');
}

$checkStmt = $conn->prepare('SELECT id FROM users WHERE email = ? LIMIT 1');
$checkStmt->bind_param('s', $email);
$checkStmt->execute();
$exists = $checkStmt->get_result()->num_rows > 0;
$checkStmt->close();

if ($exists) {
    set_flash('error', 'An account with this email already exists. Please log in.');
    redirect('index.php?auth=login');
}

$passwordHash = password_hash($password, PASSWORD_DEFAULT);
$role = 'user';

$insertStmt = $conn->prepare('INSERT INTO users (full_name, email, password_hash, role) VALUES (?, ?, ?, ?)');
$insertStmt->bind_param('ssss', $fullName, $email, $passwordHash, $role);
$insertStmt->execute();
$insertStmt->close();

set_flash('success', 'Account created successfully! Please log in with your credentials.');
redirect('index.php?auth=login');
