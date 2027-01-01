<?php
declare(strict_types=1);

require_once __DIR__ . '/../includes/admin_layout.php';
require_once __DIR__ . '/../config/db.php';

require_admin();

$sql = "
    SELECT
        u.id,
        u.full_name,
        u.email,
        COALESCE(a.activity_name, 'Not Involved') AS activity_name,
        a.points
    FROM users u
    LEFT JOIN user_activities ua ON u.id = ua.user_id
    LEFT JOIN activities a ON ua.activity_id = a.activity_id
    WHERE u.role = 'user'
    ORDER BY u.full_name ASC, a.activity_name ASC
";
$result = $conn->query($sql);

render_admin_header('Monitor Activities', 'monitor_activities');
?>

<div class="page-header">
    <div>
        <h1>Monitor User Activities</h1>
        <p>Track which community members are participating in eco-friendly activities.</p>
    </div>
</div>

<div class="table-responsive">
    <table class="data-table">
        <thead>
            <tr>
                <th>Member Name</th>
                <th>Email</th>
                <th>Activity</th>
                <th>Points</th>
            </tr>
        </thead>
        <tbody>
            <?php if ($result->num_rows > 0): ?>
                <?php while ($row = $result->fetch_assoc()): ?>
                    <tr>
                        <td><?= e($row['full_name']) ?></td>
                        <td><?= e($row['email']) ?></td>
                        <td>
                            <?php if ($row['activity_name'] === 'Not Involved'): ?>
                                <span class="badge badge-red">Not Involved</span>
                            <?php else: ?>
                                <span class="badge badge-green"><?= e($row['activity_name']) ?></span>
                            <?php endif; ?>
                        </td>
                        <td><?= $row['points'] !== null ? (int) $row['points'] . ' pts' : '—' ?></td>
                    </tr>
                <?php endwhile; ?>
            <?php else: ?>
                <tr><td colspan="4">No member records found.</td></tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>

<?php render_admin_footer(); ?>
