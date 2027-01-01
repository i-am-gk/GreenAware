<?php
declare(strict_types=1);

require_once __DIR__ . '/../includes/admin_layout.php';
require_once __DIR__ . '/../config/db.php';

require_admin();

$result = $conn->query('SELECT id, full_name, email, role, created_at FROM users ORDER BY id ASC');

render_admin_header('All Users', 'users_list');
?>

<div class="page-header">
    <div>
        <h1>Registered Users</h1>
        <p>View all GreenAware members and administrators. Passwords are securely hashed and never exposed.</p>
    </div>
    <a href="<?= e(url('admin/edit_user.php')) ?>" class="btn btn-primary">
        <i class="fas fa-user-edit"></i> Update User
    </a>
</div>

<div class="table-responsive">
    <table class="data-table">
        <thead>
            <tr>
                <th>ID</th>
                <th>Full Name</th>
                <th>Email</th>
                <th>Role</th>
                <th>Joined</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            <?php if ($result->num_rows > 0): ?>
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
                        <td><?= e(date('M d, Y', strtotime((string) $row['created_at']))) ?></td>
                        <td>
                            <a href="<?= e(url('admin/edit_user.php?id=' . (int) $row['id'])) ?>" class="btn btn-secondary btn-sm">
                                <i class="fas fa-edit"></i> Edit
                            </a>
                        </td>
                    </tr>
                <?php endwhile; ?>
            <?php else: ?>
                <tr><td colspan="6">No users found.</td></tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>

<?php render_admin_footer(); ?>
