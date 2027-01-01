<?php
declare(strict_types=1);

require_once __DIR__ . '/../includes/user_layout.php';
require_once __DIR__ . '/../config/db.php';

require_login();

$userId = current_user_id();

$actStmt = $conn->prepare("
    SELECT COALESCE(SUM(a.points), 0) AS pts
    FROM user_activities ua
    INNER JOIN activities a ON a.activity_id = ua.activity_id
    WHERE ua.user_id = ?
");
$actStmt->bind_param('i', $userId);
$actStmt->execute();
$activityPoints = (int) ($actStmt->get_result()->fetch_assoc()['pts'] ?? 0);
$actStmt->close();

$chStmt = $conn->prepare("
    SELECT COALESCE(SUM(c.points_required), 0) AS pts
    FROM user_challenges uc
    INNER JOIN challenges c ON c.challenge_id = uc.challenge_id
    WHERE uc.user_id = ?
");
$chStmt->bind_param('i', $userId);
$chStmt->execute();
$challengePoints = (int) ($chStmt->get_result()->fetch_assoc()['pts'] ?? 0);
$chStmt->close();

$totalPoints = $activityPoints + $challengePoints;

$rewStmt = $conn->prepare('SELECT reward_name, description, points_needed FROM rewards WHERE points_needed <= ? ORDER BY points_needed ASC');
$rewStmt->bind_param('i', $totalPoints);
$rewStmt->execute();
$rewResult = $rewStmt->get_result();

render_user_header('My Rewards', 'my_rewards');
?>

<div class="page-header">
    <div>
        <h1>My Unlocked Rewards</h1>
        <p>Rewards earned from your combined activity and challenge eco-points.</p>
    </div>
    <a href="<?= e(url('user/rewards.php')) ?>" class="btn btn-secondary">
        <i class="fas fa-list"></i> View Full Catalog
    </a>
</div>

<section class="kpi-grid">
    <div class="kpi-card">
        <div class="kpi-meta">
            <span>Activity Points</span>
            <h3><?= number_format($activityPoints) ?></h3>
        </div>
        <div class="kpi-icon green"><i class="fas fa-leaf"></i></div>
    </div>

    <div class="kpi-card">
        <div class="kpi-meta">
            <span>Challenge Points</span>
            <h3><?= number_format($challengePoints) ?></h3>
        </div>
        <div class="kpi-icon blue"><i class="fas fa-trophy"></i></div>
    </div>

    <div class="kpi-card">
        <div class="kpi-meta">
            <span>Total Eco-Points</span>
            <h3><?= number_format($totalPoints) ?></h3>
        </div>
        <div class="kpi-icon amber"><i class="fas fa-star"></i></div>
    </div>
</section>

<?php if ($rewResult->num_rows > 0): ?>
    <div class="cards-grid">
        <?php while ($row = $rewResult->fetch_assoc()): ?>
            <div class="item-card">
                <div>
                    <h3><?= e($row['reward_name']) ?></h3>
                    <p><?= e($row['description']) ?></p>
                </div>
                <div class="item-card-footer">
                    <span class="badge badge-green"><i class="fas fa-check-circle"></i> Unlocked</span>
                    <span class="badge badge-amber"><?= number_format((int) $row['points_needed']) ?> pts</span>
                </div>
            </div>
        <?php endwhile; ?>
    </div>
<?php else: ?>
    <div class="empty-state">
        <i class="fas fa-gift"></i>
        <h3>No Rewards Unlocked Yet</h3>
        <p>Participate in eco-activities and challenges to reach your first reward milestone!</p>
        <a href="<?= e(url('user/activities.php')) ?>" class="btn btn-primary">Start Earning Points</a>
    </div>
<?php endif; ?>

<?php
$rewStmt->close();
render_user_footer();
?>
