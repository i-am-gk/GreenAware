<?php
declare(strict_types=1);

require_once __DIR__ . '/../includes/user_layout.php';
require_once __DIR__ . '/../config/db.php';

require_login();

$userId = current_user_id();

$ptsStmt = $conn->prepare("
    SELECT
        COALESCE((SELECT SUM(a.points) FROM user_activities ua INNER JOIN activities a ON a.activity_id = ua.activity_id WHERE ua.user_id = ?), 0)
        + COALESCE((SELECT SUM(c.points_required) FROM user_challenges uc INNER JOIN challenges c ON c.challenge_id = uc.challenge_id WHERE uc.user_id = ?), 0)
        AS total_points
");
$ptsStmt->bind_param('ii', $userId, $userId);
$ptsStmt->execute();
$myPoints = (int) ($ptsStmt->get_result()->fetch_assoc()['total_points'] ?? 0);
$ptsStmt->close();

$result = $conn->query('SELECT reward_id, reward_name, points_needed, description FROM rewards ORDER BY points_needed ASC');

render_user_header('All Rewards', 'view_rewards');
?>

<div class="page-header">
    <div>
        <h1>Rewards Catalog</h1>
        <p>You currently have <strong><?= number_format($myPoints) ?> eco-points</strong>. Earn more to unlock higher tiers!</p>
    </div>
    <a href="<?= e(url('user/my_rewards.php')) ?>" class="btn btn-primary">
        <i class="fas fa-gift"></i> My Unlocked Rewards
    </a>
</div>

<div class="cards-grid">
    <?php while ($row = $result->fetch_assoc()): ?>
        <?php
        $needed   = (int) $row['points_needed'];
        $unlocked = $myPoints >= $needed;
        $remaining = max(0, $needed - $myPoints);
        ?>
        <div class="item-card">
            <div>
                <h3><?= e($row['reward_name']) ?></h3>
                <p><?= e($row['description']) ?></p>
            </div>
            <div class="item-card-footer">
                <span class="badge badge-amber"><?= number_format($needed) ?> pts</span>
                <?php if ($unlocked): ?>
                    <span class="badge badge-green"><i class="fas fa-unlock"></i> Unlocked</span>
                <?php else: ?>
                    <span class="badge badge-gray"><?= number_format($remaining) ?> pts to go</span>
                <?php endif; ?>
            </div>
        </div>
    <?php endwhile; ?>
</div>

<?php render_user_footer(); ?>
