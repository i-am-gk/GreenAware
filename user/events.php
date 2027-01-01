<?php
declare(strict_types=1);

require_once __DIR__ . '/../includes/user_layout.php';
require_once __DIR__ . '/../config/db.php';

require_login();

$userId = current_user_id();

$joinedIds = [];
$jStmt = $conn->prepare('SELECT event_id FROM user_events WHERE user_id = ?');
$jStmt->bind_param('i', $userId);
$jStmt->execute();
$jRes = $jStmt->get_result();
while ($r = $jRes->fetch_assoc()) {
    $joinedIds[(int) $r['event_id']] = true;
}
$jStmt->close();

$result = $conn->query('SELECT event_id, event_name, event_date, event_description FROM events ORDER BY event_date ASC');

render_user_header('Event Calendar', 'events_calendar');
?>

<div class="page-header">
    <div>
        <h1>Community Event Calendar</h1>
        <p>Upcoming tree plantations, clean-ups, workshops, and eco-expos.</p>
    </div>
    <a href="<?= e(url('user/my_events.php')) ?>" class="btn btn-secondary">
        <i class="fas fa-calendar-check"></i> My Events
    </a>
</div>

<div class="table-responsive">
    <table class="data-table">
        <thead>
            <tr>
                <th>Event Name</th>
                <th>Date</th>
                <th>Description</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            <?php if ($result->num_rows > 0): ?>
                <?php while ($row = $result->fetch_assoc()): ?>
                    <?php $eid = (int) $row['event_id']; ?>
                    <tr>
                        <td><strong><?= e($row['event_name']) ?></strong></td>
                        <td style="white-space:nowrap;">
                            <span class="badge badge-blue"><?= e(date('M d, Y', strtotime((string) $row['event_date']))) ?></span>
                        </td>
                        <td><?= e($row['event_description']) ?></td>
                        <td style="white-space:nowrap;">
                            <?php if (isset($joinedIds[$eid])): ?>
                                <span class="badge badge-green"><i class="fas fa-check"></i> Registered</span>
                            <?php else: ?>
                                <form method="POST" action="<?= e(url('user/join_event.php')) ?>" class="inline-form">
                                    <?= csrf_field() ?>
                                    <input type="hidden" name="event_id" value="<?= $eid ?>">
                                    <input type="hidden" name="redirect_to" value="user/events.php">
                                    <button type="submit" class="btn btn-primary btn-sm">Register</button>
                                </form>
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endwhile; ?>
            <?php else: ?>
                <tr><td colspan="4">No upcoming events scheduled.</td></tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>

<?php render_user_footer(); ?>
