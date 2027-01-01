<?php
declare(strict_types=1);

require_once __DIR__ . '/../includes/admin_layout.php';
require_once __DIR__ . '/../config/db.php';

require_admin();

$sql = "
    SELECT
        u.id AS user_id,
        u.full_name,
        u.email,
        COALESCE(act.cnt, 0) AS num_activities,
        COALESCE(ch.cnt, 0) AS num_challenges,
        COALESCE(act.pts, 0) + COALESCE(ch.pts, 0) AS total_points
    FROM users u
    LEFT JOIN (
        SELECT ua.user_id, COUNT(*) AS cnt, SUM(a.points) AS pts
        FROM user_activities ua
        INNER JOIN activities a ON a.activity_id = ua.activity_id
        GROUP BY ua.user_id
    ) act ON act.user_id = u.id
    LEFT JOIN (
        SELECT uc.user_id, COUNT(*) AS cnt, SUM(c.points_required) AS pts
        FROM user_challenges uc
        INNER JOIN challenges c ON c.challenge_id = uc.challenge_id
        GROUP BY uc.user_id
    ) ch ON ch.user_id = u.id
    WHERE u.role = 'user'
    HAVING total_points > 0
    ORDER BY total_points DESC, u.full_name ASC
";
$result = $conn->query($sql);

render_admin_header('Active Users Leaderboard', 'active_users');
?>

<div class="page-header">
    <div>
        <h1>Active Users Leaderboard</h1>
        <p>Community members leading environmental engagement across activities and challenges.</p>
    </div>
</div>

<div class="table-responsive">
    <table class="data-table">
        <thead>
            <tr>
                <th>Rank</th>
                <th>Member</th>
                <th>Email</th>
                <th>Activities</th>
                <th>Challenges</th>
                <th>Total Eco-Points</th>
            </tr>
        </thead>
        <tbody>
            <?php if ($result->num_rows > 0): ?>
                <?php $rank = 1; ?>
                <?php while ($row = $result->fetch_assoc()): ?>
                    <tr>
                        <td><strong>#<?= $rank++ ?></strong></td>
                        <td><strong><?= e($row['full_name']) ?></strong></td>
                        <td><?= e($row['email']) ?></td>
                        <td><?= (int) $row['num_activities'] ?></td>
                        <td><?= (int) $row['num_challenges'] ?></td>
                        <td><span class="badge badge-green"><?= number_format((int) $row['total_points']) ?> pts</span></td>
                    </tr>
                <?php endwhile; ?>
            <?php else: ?>
                <tr><td colspan="6">No active users found yet.</td></tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>

<?php render_admin_footer(); ?>
