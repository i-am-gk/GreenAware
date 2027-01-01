<?php
declare(strict_types=1);

require_once __DIR__ . '/../includes/admin_layout.php';
require_once __DIR__ . '/../config/db.php';

require_admin();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();

    $target  = (string) ($_POST['target_user'] ?? '');
    $message = trim((string) ($_POST['message'] ?? ''));

    if ($message === '') {
        set_flash('error', 'Please write an announcement message before sending.');
        redirect('admin/make_announcement.php');
    }

    if ($target === 'all') {
        $usersRes = $conn->query("SELECT id FROM users WHERE role = 'user'");
        $stmt = $conn->prepare('INSERT INTO notifications (user_id, message, is_read) VALUES (?, ?, 0)');
        $sentCount = 0;
        while ($u = $usersRes->fetch_assoc()) {
            $uid = (int) $u['id'];
            $stmt->bind_param('is', $uid, $message);
            $stmt->execute();
            $sentCount++;
        }
        $stmt->close();
        set_flash('success', "Announcement broadcast to {$sentCount} community members.");
        redirect('admin/notifications.php');
    }

    $userId = (int) $target;
    if ($userId <= 0) {
        set_flash('error', 'Please choose a valid recipient.');
        redirect('admin/make_announcement.php');
    }

    $stmt = $conn->prepare('INSERT INTO notifications (user_id, message, is_read) VALUES (?, ?, 0)');
    $stmt->bind_param('is', $userId, $message);
    $stmt->execute();
    $stmt->close();

    set_flash('success', 'Announcement sent successfully.');
    redirect('admin/notifications.php');
}

$usersRes = $conn->query("SELECT id, full_name, email FROM users WHERE role = 'user' ORDER BY full_name ASC");

render_admin_header('Make Announcement', 'announcements_new');
?>

<div class="page-header">
    <div>
        <h1>Make an Announcement</h1>
        <p>Send a notification to a specific community member or broadcast to all members.</p>
    </div>
</div>

<div class="form-card">
    <form method="POST" action="<?= e(url('admin/make_announcement.php')) ?>">
        <?= csrf_field() ?>

        <div class="form-group">
            <label for="target_user">Recipient</label>
            <select name="target_user" id="target_user" class="form-control" required>
                <option value="all">All Community Members (Broadcast)</option>
                <?php while ($u = $usersRes->fetch_assoc()): ?>
                    <option value="<?= (int) $u['id'] ?>">
                        <?= e($u['full_name']) ?> (<?= e($u['email']) ?>)
                    </option>
                <?php endwhile; ?>
            </select>
        </div>

        <div class="form-group">
            <label for="message">Announcement Message</label>
            <textarea id="message" name="message" class="form-control" placeholder="Share updates on upcoming drives, new rewards, or platform news..." required></textarea>
        </div>

        <button type="submit" class="btn btn-primary">
            <i class="fas fa-paper-plane"></i> Send Announcement
        </button>
    </form>
</div>

<?php render_admin_footer(); ?>
