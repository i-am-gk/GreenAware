<?php
declare(strict_types=1);

require_once __DIR__ . '/../includes/admin_layout.php';
require_once __DIR__ . '/../config/db.php';

require_admin();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $notificationId = (int) ($_POST['notification_id'] ?? 0);

    if ($notificationId > 0) {
        $stmt = $conn->prepare('DELETE FROM notifications WHERE notification_id = ?');
        $stmt->bind_param('i', $notificationId);
        $stmt->execute();
        $deleted = $stmt->affected_rows > 0;
        $stmt->close();

        set_flash($deleted ? 'success' : 'error', $deleted ? 'Notification deleted successfully.' : 'Notification not found.');
    }
    redirect('admin/notifications.php');
}

$sql = "
    SELECT
        n.notification_id,
        n.message,
        n.is_read,
        n.created_at,
        u.full_name,
        u.email
    FROM notifications n
    INNER JOIN users u ON n.user_id = u.id
    ORDER BY n.created_at DESC, n.notification_id DESC
";
$result = $conn->query($sql);

render_admin_header('Notifications', 'notifications_view');
?>

<div class="page-header">
    <div>
        <h1>Sent Notifications</h1>
        <p>Manage announcements and alerts delivered to GreenAware members.</p>
    </div>
    <a href="<?= e(url('admin/make_announcement.php')) ?>" class="btn btn-primary">
        <i class="fas fa-bullhorn"></i> Make Announcement
    </a>
</div>

<div class="table-responsive">
    <table class="data-table">
        <thead>
            <tr>
                <th>ID</th>
                <th>Recipient</th>
                <th>Message</th>
                <th>Sent</th>
                <th>Status</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            <?php if ($result->num_rows > 0): ?>
                <?php while ($row = $result->fetch_assoc()): ?>
                    <tr>
                        <td>#<?= (int) $row['notification_id'] ?></td>
                        <td>
                            <strong><?= e($row['full_name']) ?></strong><br>
                            <small style="color:#607d8b;"><?= e($row['email']) ?></small>
                        </td>
                        <td><?= e($row['message']) ?></td>
                        <td style="white-space:nowrap;"><?= e(date('M d, Y', strtotime((string) $row['created_at']))) ?></td>
                        <td>
                            <span class="badge <?= (int) $row['is_read'] === 1 ? 'badge-gray' : 'badge-amber' ?>">
                                <?= (int) $row['is_read'] === 1 ? 'Read' : 'Unread' ?>
                            </span>
                        </td>
                        <td>
                            <form method="POST" action="<?= e(url('admin/notifications.php')) ?>"
                                  class="inline-form"
                                  data-confirm="Delete this notification?">
                                <?= csrf_field() ?>
                                <input type="hidden" name="notification_id" value="<?= (int) $row['notification_id'] ?>">
                                <button type="submit" class="btn btn-danger btn-sm">
                                    <i class="fas fa-trash-alt"></i> Delete
                                </button>
                            </form>
                        </td>
                    </tr>
                <?php endwhile; ?>
            <?php else: ?>
                <tr><td colspan="6">No notifications found.</td></tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>

<?php render_admin_footer(); ?>
