<?php
declare(strict_types=1);

require_once __DIR__ . '/../includes/user_layout.php';
require_once __DIR__ . '/../config/db.php';

require_login();

$userId = current_user_id();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $notificationId = (int) ($_POST['notification_id'] ?? 0);

    if ($notificationId > 0) {
        $upd = $conn->prepare('UPDATE notifications SET is_read = 1 WHERE notification_id = ? AND user_id = ?');
        $upd->bind_param('ii', $notificationId, $userId);
        $upd->execute();
        $upd->close();
        set_flash('success', 'Notification marked as read.');
    }
    redirect('user/notifications.php');
}

$stmt = $conn->prepare('SELECT notification_id, message, is_read, created_at FROM notifications WHERE user_id = ? ORDER BY is_read ASC, created_at DESC, notification_id DESC');
$stmt->bind_param('i', $userId);
$stmt->execute();
$result = $stmt->get_result();

render_user_header('Notifications', 'notifications');
?>

<div class="page-header">
    <div>
        <h1>My Notifications</h1>
        <p>Announcements, status updates, and community alerts from GreenAware administrators.</p>
    </div>
</div>

<?php if ($result->num_rows > 0): ?>
    <div class="cards-grid">
        <?php while ($row = $result->fetch_assoc()): ?>
            <div class="item-card" style="<?= (int) $row['is_read'] === 1 ? 'border-top-color:#b0bec5; opacity:0.88;' : '' ?>">
                <div>
                    <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:8px;">
                        <span class="badge <?= (int) $row['is_read'] === 1 ? 'badge-gray' : 'badge-amber' ?>">
                            <?= (int) $row['is_read'] === 1 ? 'Read' : 'New' ?>
                        </span>
                        <small style="color:#607d8b;"><?= e(date('M d, Y', strtotime((string) $row['created_at']))) ?></small>
                    </div>
                    <p style="color:#263238; font-size:0.93rem;"><?= e($row['message']) ?></p>
                </div>
                <?php if ((int) $row['is_read'] === 0): ?>
                    <div class="item-card-footer">
                        <form method="POST" action="<?= e(url('user/notifications.php')) ?>" class="inline-form">
                            <?= csrf_field() ?>
                            <input type="hidden" name="notification_id" value="<?= (int) $row['notification_id'] ?>">
                            <button type="submit" class="btn btn-secondary btn-sm">
                                <i class="fas fa-check"></i> Mark as Read
                            </button>
                        </form>
                    </div>
                <?php endif; ?>
            </div>
        <?php endwhile; ?>
    </div>
<?php else: ?>
    <div class="empty-state">
        <i class="fas fa-bell-slash"></i>
        <h3>All Caught Up</h3>
        <p>You have no notifications at the moment.</p>
    </div>
<?php endif; ?>

<?php
$stmt->close();
render_user_footer();
?>
