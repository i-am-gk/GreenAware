<?php
declare(strict_types=1);

require_once __DIR__ . '/../includes/user_layout.php';
require_once __DIR__ . '/../config/db.php';

require_login();

$userId = current_user_id();

$joinedIds = [];
$jStmt = $conn->prepare('SELECT challenge_id FROM user_challenges WHERE user_id = ?');
$jStmt->bind_param('i', $userId);
$jStmt->execute();
$jRes = $jStmt->get_result();
while ($r = $jRes->fetch_assoc()) {
    $joinedIds[(int) $r['challenge_id']] = true;
}
$jStmt->close();

$result = $conn->query('SELECT challenge_id, challenge_name, description, start_date, end_date, points_required FROM challenges ORDER BY start_date ASC');

render_user_header('View Challenges', 'challenges');
?>

<div class="page-header">
    <div>
        <h1>Environmental Challenges</h1>
        <p>Join time-bound sustainability challenges to earn bonus eco-points.</p>
    </div>
    <a href="<?= e(url('user/my_challenges.php')) ?>" class="btn btn-secondary">
        <i class="fas fa-trophy"></i> My Challenges
    </a>
</div>

<div class="cards-grid">
    <?php while ($row = $result->fetch_assoc()): ?>
        <?php $cid = (int) $row['challenge_id']; ?>
        <div class="item-card">
            <div>
                <h3><?= e($row['challenge_name']) ?></h3>
                <p><?= e($row['description']) ?></p>
                <p style="margin-top:10px; font-size:0.8rem; color:#455a64;">
                    <i class="fas fa-calendar-alt"></i>
                    <?= e(date('M d, Y', strtotime((string) $row['start_date']))) ?> &ndash;
                    <?= e(date('M d, Y', strtotime((string) $row['end_date']))) ?>
                </p>
            </div>
            <div class="item-card-footer">
                <span class="badge badge-green">+<?= (int) $row['points_required'] ?> pts</span>
                <?php if (isset($joinedIds[$cid])): ?>
                    <span class="badge badge-blue"><i class="fas fa-check"></i> Joined</span>
                <?php else: ?>
                    <form method="POST" action="<?= e(url('user/join_challenge.php')) ?>" class="inline-form">
                        <?= csrf_field() ?>
                        <input type="hidden" name="challenge_id" value="<?= $cid ?>">
                        <input type="hidden" name="redirect_to" value="user/challenges.php">
                        <button type="submit" class="btn btn-primary btn-sm">Join</button>
                    </form>
                <?php endif; ?>
            </div>
        </div>
    <?php endwhile; ?>
</div>

<?php render_user_footer(); ?>
