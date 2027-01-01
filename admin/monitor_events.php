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
        COALESCE(e.event_name, 'Not Registered') AS event_name,
        e.event_date
    FROM users u
    LEFT JOIN user_events ue ON u.id = ue.user_id
    LEFT JOIN events e ON ue.event_id = e.event_id
    WHERE u.role = 'user'
    ORDER BY u.full_name ASC, e.event_date ASC
";
$result = $conn->query($sql);

render_admin_header('Monitor Events', 'monitor_events');
?>

<div class="page-header">
    <div>
        <h1>Monitor Event Participation</h1>
        <p>View member registrations across upcoming and scheduled environmental events.</p>
    </div>
</div>

<div class="table-responsive">
    <table class="data-table">
        <thead>
            <tr>
                <th>Member Name</th>
                <th>Email</th>
                <th>Event</th>
                <th>Event Date</th>
            </tr>
        </thead>
        <tbody>
            <?php if ($result->num_rows > 0): ?>
                <?php while ($row = $result->fetch_assoc()): ?>
                    <tr>
                        <td><?= e($row['full_name']) ?></td>
                        <td><?= e($row['email']) ?></td>
                        <td>
                            <?php if ($row['event_name'] === 'Not Registered'): ?>
                                <span class="badge badge-red">Not Registered</span>
                            <?php else: ?>
                                <span class="badge badge-green"><?= e($row['event_name']) ?></span>
                            <?php endif; ?>
                        </td>
                        <td><?= $row['event_date'] ? e(date('M d, Y', strtotime((string) $row['event_date']))) : '—' ?></td>
                    </tr>
                <?php endwhile; ?>
            <?php else: ?>
                <tr><td colspan="4">No member records found.</td></tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>

<?php render_admin_footer(); ?>
