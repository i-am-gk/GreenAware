<?php
declare(strict_types=1);

require_once __DIR__ . '/../includes/user_layout.php';
require_once __DIR__ . '/../config/db.php';

require_login();

$userId = current_user_id();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();

    $newName     = trim((string) ($_POST['full_name'] ?? ''));
    $newEmail    = trim((string) ($_POST['email'] ?? ''));
    $newPassword = (string) ($_POST['password'] ?? '');

    if ($newName === '' || mb_strlen($newName) < 2 || !filter_var($newEmail, FILTER_VALIDATE_EMAIL)) {
        set_flash('error', 'Please enter a valid name and email address.');
        redirect('user/edit_profile.php');
    }

    // Check email uniqueness excluding self
    $dupStmt = $conn->prepare('SELECT id FROM users WHERE email = ? AND id <> ? LIMIT 1');
    $dupStmt->bind_param('si', $newEmail, $userId);
    $dupStmt->execute();
    $exists = $dupStmt->get_result()->num_rows > 0;
    $dupStmt->close();

    if ($exists) {
        set_flash('error', 'That email address is already in use by another account.');
        redirect('user/edit_profile.php');
    }

    if ($newPassword !== '') {
        if (strlen($newPassword) < 6) {
            set_flash('error', 'New password must be at least 6 characters long.');
            redirect('user/edit_profile.php');
        }
        $hash = password_hash($newPassword, PASSWORD_DEFAULT);
        $stmt = $conn->prepare('UPDATE users SET full_name = ?, email = ?, password_hash = ? WHERE id = ?');
        $stmt->bind_param('sssi', $newName, $newEmail, $hash, $userId);
    } else {
        $stmt = $conn->prepare('UPDATE users SET full_name = ?, email = ? WHERE id = ?');
        $stmt->bind_param('ssi', $newName, $newEmail, $userId);
    }

    $stmt->execute();
    $stmt->close();

    $_SESSION['full_name'] = $newName;
    $_SESSION['email']     = $newEmail;

    set_flash('success', 'Your profile has been updated.');
    redirect('user/profile.php');
}

render_user_header('Edit Profile', 'profile_edit');
?>

<div class="page-header">
    <div>
        <h1>Edit Profile</h1>
        <p>Update your display name, email address, or account password.</p>
    </div>
    <a href="<?= e(url('user/profile.php')) ?>" class="btn btn-secondary">
        <i class="fas fa-arrow-left"></i> Back to Profile
    </a>
</div>

<div class="form-card">
    <form method="POST" action="<?= e(url('user/edit_profile.php')) ?>">
        <?= csrf_field() ?>

        <div class="form-group">
            <label for="full_name">Full Name</label>
            <input type="text" id="full_name" name="full_name" class="form-control"
                   value="<?= e(current_user_name()) ?>" minlength="2" maxlength="120" required>
        </div>

        <div class="form-group">
            <label for="email">Email Address</label>
            <input type="email" id="email" name="email" class="form-control"
                   value="<?= e(current_user_email()) ?>" maxlength="190" required>
        </div>

        <div class="form-group">
            <label for="password">New Password (leave blank to keep current password)</label>
            <input type="password" id="password" name="password" class="form-control"
                   minlength="6" placeholder="Optional — minimum 6 characters">
        </div>

        <button type="submit" class="btn btn-primary">
            <i class="fas fa-save"></i> Save Profile
        </button>
    </form>
</div>

<?php render_user_footer(); ?>
