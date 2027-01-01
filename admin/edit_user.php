<?php
declare(strict_types=1);

require_once __DIR__ . '/../includes/admin_layout.php';
require_once __DIR__ . '/../config/db.php';

require_admin();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();

    $userId   = (int) ($_POST['user_id'] ?? 0);
    $fullName = trim((string) ($_POST['full_name'] ?? ''));
    $email    = trim((string) ($_POST['email'] ?? ''));
    $role     = (string) ($_POST['role'] ?? 'user');
    $password = (string) ($_POST['password'] ?? '');

    if ($userId <= 0 || $fullName === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        set_flash('error', 'Please select a valid user and provide a valid name and email.');
        redirect('admin/edit_user.php?id=' . $userId);
    }

    if (!in_array($role, ['user', 'admin'], true)) {
        $role = 'user';
    }

    // Prevent an admin from accidentally demoting themselves out of the admin panel
    if ($userId === current_user_id() && $role !== 'admin') {
        set_flash('error', 'You cannot remove your own administrator role.');
        redirect('admin/edit_user.php?id=' . $userId);
    }

    // Ensure email uniqueness excluding current user
    $dupStmt = $conn->prepare('SELECT id FROM users WHERE email = ? AND id <> ? LIMIT 1');
    $dupStmt->bind_param('si', $email, $userId);
    $dupStmt->execute();
    $isDuplicate = $dupStmt->get_result()->num_rows > 0;
    $dupStmt->close();

    if ($isDuplicate) {
        set_flash('error', 'Another user is already registered with that email address.');
        redirect('admin/edit_user.php?id=' . $userId);
    }

    if ($password !== '') {
        if (strlen($password) < 6) {
            set_flash('error', 'New password must be at least 6 characters long.');
            redirect('admin/edit_user.php?id=' . $userId);
        }
        $hash = password_hash($password, PASSWORD_DEFAULT);
        $stmt = $conn->prepare('UPDATE users SET full_name = ?, email = ?, role = ?, password_hash = ? WHERE id = ?');
        $stmt->bind_param('ssssi', $fullName, $email, $role, $hash, $userId);
    } else {
        $stmt = $conn->prepare('UPDATE users SET full_name = ?, email = ?, role = ? WHERE id = ?');
        $stmt->bind_param('sssi', $fullName, $email, $role, $userId);
    }

    $stmt->execute();
    $stmt->close();

    if ($userId === current_user_id()) {
        $_SESSION['full_name'] = $fullName;
        $_SESSION['email']     = $email;
    }

    set_flash('success', 'User details updated successfully.');
    redirect('admin/users.php');
}

$users = [];
$res = $conn->query('SELECT id, full_name, email, role FROM users ORDER BY id ASC');
while ($row = $res->fetch_assoc()) {
    $users[] = $row;
}

$selectedId = isset($_GET['id']) ? (int) $_GET['id'] : (int) ($users[0]['id'] ?? 0);
$selectedUser = null;
foreach ($users as $u) {
    if ((int) $u['id'] === $selectedId) {
        $selectedUser = $u;
        break;
    }
}

render_admin_header('Update User', 'users_edit');
?>

<div class="page-header">
    <div>
        <h1>Update User Details</h1>
        <p>Edit member account information, role, or reset password securely.</p>
    </div>
    <a href="<?= e(url('admin/users.php')) ?>" class="btn btn-secondary">
        <i class="fas fa-arrow-left"></i> Back to Users
    </a>
</div>

<div class="form-card">
    <form method="GET" action="<?= e(url('admin/edit_user.php')) ?>" class="form-group">
        <label for="selectUser">Select User to Edit</label>
        <select name="id" id="selectUser" class="form-control" onchange="this.form.submit()">
            <?php foreach ($users as $u): ?>
                <option value="<?= (int) $u['id'] ?>" <?= (int) $u['id'] === $selectedId ? 'selected' : '' ?>>
                    #<?= (int) $u['id'] ?> — <?= e($u['full_name']) ?> (<?= e($u['email']) ?>)
                </option>
            <?php endforeach; ?>
        </select>
    </form>

    <?php if ($selectedUser): ?>
        <form method="POST" action="<?= e(url('admin/edit_user.php')) ?>">
            <?= csrf_field() ?>
            <input type="hidden" name="user_id" value="<?= (int) $selectedUser['id'] ?>">

            <div class="form-group">
                <label for="full_name">Full Name</label>
                <input type="text" id="full_name" name="full_name" class="form-control"
                       value="<?= e($selectedUser['full_name']) ?>" required>
            </div>

            <div class="form-group">
                <label for="email">Email Address</label>
                <input type="email" id="email" name="email" class="form-control"
                       value="<?= e($selectedUser['email']) ?>" required>
            </div>

            <div class="form-group">
                <label for="role">Role</label>
                <select id="role" name="role" class="form-control">
                    <option value="user" <?= $selectedUser['role'] === 'user' ? 'selected' : '' ?>>Member (User)</option>
                    <option value="admin" <?= $selectedUser['role'] === 'admin' ? 'selected' : '' ?>>Administrator</option>
                </select>
            </div>

            <div class="form-group">
                <label for="password">New Password (leave blank to keep unchanged)</label>
                <input type="password" id="password" name="password" class="form-control"
                       minlength="6" placeholder="Optional — minimum 6 characters">
            </div>

            <button type="submit" class="btn btn-primary">
                <i class="fas fa-save"></i> Save Changes
            </button>
        </form>
    <?php else: ?>
        <p>No users available to edit.</p>
    <?php endif; ?>
</div>

<?php render_admin_footer(); ?>
