<?php
declare(strict_types=1);

require_once __DIR__ . '/../includes/user_layout.php';
require_once __DIR__ . '/../config/db.php';

require_login();

$userId = current_user_id();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();

    $activityId = (int) ($_POST['activity_id'] ?? 0);
    $returnTo   = (string) ($_POST['redirect_to'] ?? 'user/join_activity.php');
    if (!in_array($returnTo, ['user/join_activity.php', 'user/activities.php'], true)) {
        $returnTo = 'user/join_activity.php';
    }

    if ($activityId <= 0) {
        set_flash('error', 'Please select a valid eco-activity.');
        redirect($returnTo);
    }

    $checkStmt = $conn->prepare('SELECT 1 FROM user_activities WHERE user_id = ? AND activity_id = ? LIMIT 1');
    $checkStmt->bind_param('ii', $userId, $activityId);
    $checkStmt->execute();
    $alreadyJoined = $checkStmt->get_result()->num_rows > 0;
    $checkStmt->close();

    if ($alreadyJoined) {
        set_flash('info', 'You have already joined this eco-activity.');
    } else {
        $insStmt = $conn->prepare('INSERT INTO user_activities (user_id, activity_id) VALUES (?, ?)');
        $insStmt->bind_param('ii', $userId, $activityId);
        $insStmt->execute();
        $insStmt->close();
        set_flash('success', 'Successfully registered for the eco-activity! Your points have been updated.');
    }

    redirect($returnTo);
}

$activities = [];
$res = $conn->query('SELECT activity_id, activity_name, points FROM activities ORDER BY activity_name ASC');
while ($row = $res->fetch_assoc()) {
    $activities[] = $row;
}

render_user_header('Take Part in Activity', 'join_activity');
?>

<div class="page-header">
    <div>
        <h1>Take Part in an Eco-Activity</h1>
        <p>Select an environmental activity below to register your participation and earn points.</p>
    </div>
</div>

<div class="form-card">
    <form method="POST" action="<?= e(url('user/join_activity.php')) ?>">
        <?= csrf_field() ?>

        <div class="form-group">
            <label for="activity_id">Choose Eco-Activity</label>
            <select name="activity_id" id="activity_id" class="form-control" required>
                <option value="">-- Select an Activity --</option>
                <?php foreach ($activities as $act): ?>
                    <option value="<?= (int) $act['activity_id'] ?>">
                        <?= e($act['activity_name']) ?> (+<?= (int) $act['points'] ?> pts)
                    </option>
                <?php endforeach; ?>
            </select>
        </div>

        <button type="submit" class="btn btn-primary">
            <i class="fas fa-check-circle"></i> Register Participation
        </button>
    </form>
</div>

<?php render_user_footer(); ?>
