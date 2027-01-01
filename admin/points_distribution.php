<?php
declare(strict_types=1);

require_once __DIR__ . '/../includes/admin_layout.php';
require_once __DIR__ . '/../config/db.php';

require_admin();

$sql = "
    SELECT u.id AS user_id, u.full_name, 'Activity' AS source_type, a.activity_name AS item_name, a.points AS points_earned
    FROM users u
    INNER JOIN user_activities ua ON u.id = ua.user_id
    INNER JOIN activities a ON ua.activity_id = a.activity_id
    UNION ALL
    SELECT u.id AS user_id, u.full_name, 'Challenge' AS source_type, c.challenge_name AS item_name, c.points_required AS points_earned
    FROM users u
    INNER JOIN user_challenges uc ON u.id = uc.user_id
    INNER JOIN challenges c ON uc.challenge_id = c.challenge_id
    ORDER BY full_name ASC, points_earned DESC
";
$result = $conn->query($sql);

render_admin_header('Points Distribution', 'points_distribution');
?>

<div class="page-header">
    <div>
        <h1>Points Distribution</h1>
        <p>Itemized breakdown of eco-points earned across activities and sustainability challenges.</p>
    </div>
</div>

<div class="table-responsive">
    <table class="data-table">
        <thead>
            <tr>
                <th>Member</th>
                <th>Category</th>
                <th>Activity / Challenge</th>
                <th>Points Earned</th>
            </tr>
        </thead>
        <tbody>
            <?php if ($result->num_rows > 0): ?>
                <?php while ($row = $result->fetch_assoc()): ?>
                    <tr>
                        <td><strong><?= e($row['full_name']) ?></strong></td>
                        <td>
                            <span class="badge <?= $row['source_type'] === 'Activity' ? 'badge-green' : 'badge-blue' ?>">
                                <?= e($row['source_type']) ?>
                            </span>
                        </td>
                        <td><?= e($row['item_name']) ?></td>
                        <td><strong><?= (int) $row['points_earned'] ?> pts</strong></td>
                    </tr>
                <?php endwhile; ?>
            <?php else: ?>
                <tr><td colspan="4">No points recorded yet.</td></tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>

<?php render_admin_footer(); ?>
