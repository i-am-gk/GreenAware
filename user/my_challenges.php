<?php
declare(strict_types=1);

require_once __DIR__ . '/../includes/user_layout.php';
require_once __DIR__ . '/../config/db.php';

require_login();

$userId = current_user_id();

$stmt = $conn->prepare("
    SELECT c.challenge_id, c.challenge_name, c.description, c.start_date, c.end_date, c.points_required
    FROM user_challenges uc
    INNER JOIN challenges c ON uc.challenge_id = c.challenge_id
    WHERE uc.user_id = ?
    ORDER BY c.start_date ASC
");
$stmt->bind_param('i', $userId);
$stmt->execute();
$result = $stmt->get_result();

render_user_header('My Challenges', 'my_challenges');
?>

<div class="page-header">
    <div>
        <h1>My Challenges</h1>
        <p>Environmental challenges you are actively participating in.</p>
    </div>
    <a href="<?= e(url('user/join_challenge.php')) ?>" class="btn btn-primary">
        <i class="fas fa-plus"></i> Join Challenge
    </a>
</div>

<?php if ($result->num_rows > 0): ?>
    <div class="cards-grid">
        <?php while ($row = $result->fetch_assoc()): ?>
            <div class="item-card">
                <div>
                    <h3><?= e($row['challenge_name']) ?></h3>
                    <p><?= e($row['description']) ?></p>
                </div>
                <div class="item-card-footer">
                    <span class="badge badge-green"><?= (int) $row['points_required'] ?> pts</span>
                    <small style="color:#607d8b;">
                        <?= e(date('M d', strtotime((string) $row['start_date']))) ?> &ndash;
                        <?= e(date('M d, Y', strtotime((string) $row['end_date']))) ?>
                    </small>
                </div>
            </div>
        <?php endwhile; ?>
    </div>
<?php else: ?>
    <div class="empty-state">
        <i class="fas fa-trophy"></i>
        <h3>No Challenges Joined Yet</h3>
        <p>Take on a sustainability challenge to boost your eco-points!</p>
        <a href="<?= e(url('user/challenges.php')) ?>" class="btn btn-primary">View Challenges</a>
    </div>
<?php endif; ?>

<?php
$stmt->close();
render_user_footer();
?>
