<?php
declare(strict_types=1);

require_once __DIR__ . '/../includes/admin_layout.php';
require_once __DIR__ . '/../config/db.php';

require_admin();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $deleteId = (int) ($_POST['user_id'] ?? 0);

    if ($deleteId <= 0) {
        set_flash('error', 'Invalid user selection.');
    } elseif ($deleteId === current_user_id()) {
        set_flash('error', 'You cannot delete your own active administrator account.');
    } else {
        $stmt = $conn->prepare('DELETE FROM users WHERE id = ?');
        $stmt->bind_param('i', $deleteId);
        $stmt->execute();
        $deleted = $stmt->affected_rows > 0;
        $stmt->close();

        if ($deleted) {
            set_flash('success', 'User and associated participation records removed.');
        } else {
            set_flash('error', 'User not found.');
        }
    }
    redirect('admin/delete_users.php');
}

$result = $conn->query('SELECT id, full_name, email, role FROM users ORDER BY id ASC');

render_admin_header('Remove User', 'users_delete');
?>

<div class="page-header">
    <div>
        <h1>Remove Users</h1>
        <p>Deleting a user cascades cleanly to their participation logs, reports, and notifications.</p>
    </div>
</div>

<div class="table-responsive">
    <table class="data-table">
        <thead>
            <tr>
                <th>ID</th>
                <th>Full Name</th>
                <th>Email</th>
                <th>Role</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            <?php while ($row = $result->fetch_assoc()): ?>
                <tr>
                    <td>#<?= (int) $row['id'] ?></td>
                    <td><?= e($row['full_name']) ?></td>
                    <td><?= e($row['email']) ?></td>
                    <td>
                        <span class="badge <?= $row['role'] === 'admin' ? 'badge-blue' : 'badge-green' ?>">
                            <?= e(ucfirst((string) $row['role'])) ?>
                        </span>
                    </td>
                    <td>
                        <?php if ((int) $row['id'] === current_user_id()): ?>
                            <span class="badge badge-gray">Current Admin</span>
                        <?php else: ?>
                            <form method="POST" action="<?= e(url('admin/delete_users.php')) ?>"
                                  class="inline-form"
                                  data-confirm="Permanently delete user <?= e($row['full_name']) ?>?">
                                <?= csrf_field() ?>
                                <input type="hidden" name="user_id" value="<?= (int) $row['id'] ?>">
                                <button type="submit" class="btn btn-danger btn-sm">
                                    <i class="fas fa-trash-alt"></i> Delete
                                </button>
                            </form>
                        <?php endif; ?>
                    </td>
                </tr>
            <?php endwhile; ?>
        </tbody>
    </table>
</div>

<?php render_admin_footer(); ?>
