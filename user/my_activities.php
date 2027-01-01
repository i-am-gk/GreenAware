<?php
declare(strict_types=1);

require_once __DIR__ . '/../includes/user_layout.php';
require_once __DIR__ . '/../config/db.php';

require_login();

$userId = current_user_id();

$stmt = $conn->prepare("
    SELECT a.activity_id, a.activity_name, a.description, a.points, ua.joined_at
    FROM user_activities ua
    INNER JOIN activities a ON ua.activity_id = a.activity_id
    WHERE ua.user_id = ?
    ORDER BY ua.joined_at DESC
");
$stmt->bind_param('i', $userId);
$stmt->execute();
$result = $stmt->get_result();

render_user_header('My Activities', 'my_activities');
?>

<div class="page-header">
    <div>
        <h1>My Eco-Activities</h1>
        <p>Activities you have registered for and earned eco-points from.</p>
    </div>
    <a href="<?= e(url('user/join_activity.php')) ?>" class="btn btn-primary">
        <i class="fas fa-plus"></i> Join Another Activity
    </a>
</div>

<?php if ($result->num_rows > 0): ?>
    <div class="cards-grid">
        <?php while ($row = $result->fetch_assoc()): ?>
            <div class="item-card">
                <div>
                    <h3><?= e($row['activity_name']) ?></h3>
                    <p><?= e($row['description']) ?></p>
                </div>
                <div class="item-card-footer">
                    <span class="badge badge-green"><?= (int) $row['points'] ?> pts earned</span>
                    <small style="color:#607d8b;">Joined <?= e(date('M d, Y', strtotime((string) $row['joined_at']))) ?></small>
                </div>
            </div>
        <?php endwhile; ?>
    </div>
<?php else: ?>
    <div class="empty-state">
        <i class="fas fa-seedling"></i>
        <h3>No Activities Yet</h3>
        <p>You haven&rsquo;t joined any eco-activities yet. Take part in your first one today!</p>
        <a href="<?= e(url('user/activities.php')) ?>" class="btn btn-primary">Browse Activities</a>
    </div>
<?php endif; ?>

<?php
$stmt->close();
render_user_footer();
?>
