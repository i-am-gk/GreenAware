<?php
declare(strict_types=1);

require_once __DIR__ . '/../includes/user_layout.php';
require_once __DIR__ . '/../config/db.php';

require_login();

$userId = current_user_id();

$joinedIds = [];
$jStmt = $conn->prepare('SELECT activity_id FROM user_activities WHERE user_id = ?');
$jStmt->bind_param('i', $userId);
$jStmt->execute();
$jRes = $jStmt->get_result();
while ($r = $jRes->fetch_assoc()) {
    $joinedIds[(int) $r['activity_id']] = true;
}
$jStmt->close();

$result = $conn->query('SELECT activity_id, activity_name, description, points FROM activities ORDER BY points DESC');

render_user_header('Browse Activities', 'browse_activities');
?>

<div class="page-header">
    <div>
        <h1>Browse Eco-Activities</h1>
        <p>Join sustainability activities to make an impact and earn eco-points.</p>
    </div>
    <a href="<?= e(url('user/my_activities.php')) ?>" class="btn btn-secondary">
        <i class="fas fa-check-circle"></i> My Activities
    </a>
</div>

<div class="cards-grid">
    <?php while ($row = $result->fetch_assoc()): ?>
        <?php $aid = (int) $row['activity_id']; ?>
        <div class="item-card">
            <div>
                <h3><?= e($row['activity_name']) ?></h3>
                <p><?= e($row['description']) ?></p>
            </div>
            <div class="item-card-footer">
                <span class="badge badge-green">+<?= (int) $row['points'] ?> pts</span>
                <?php if (isset($joinedIds[$aid])): ?>
                    <span class="badge badge-blue"><i class="fas fa-check"></i> Joined</span>
                <?php else: ?>
                    <form method="POST" action="<?= e(url('user/join_activity.php')) ?>" class="inline-form">
                        <?= csrf_field() ?>
                        <input type="hidden" name="activity_id" value="<?= $aid ?>">
                        <input type="hidden" name="redirect_to" value="user/activities.php">
                        <button type="submit" class="btn btn-primary btn-sm">Take Part</button>
                    </form>
                <?php endif; ?>
            </div>
        </div>
    <?php endwhile; ?>
</div>

<?php render_user_footer(); ?>
