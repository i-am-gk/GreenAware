<?php
declare(strict_types=1);

require_once __DIR__ . '/../includes/user_layout.php';
require_once __DIR__ . '/../config/db.php';

require_login();

$userId = current_user_id();

$stmt = $conn->prepare("
    SELECT e.event_id, e.event_name, e.event_description, e.event_date
    FROM user_events ue
    INNER JOIN events e ON ue.event_id = e.event_id
    WHERE ue.user_id = ?
    ORDER BY e.event_date ASC
");
$stmt->bind_param('i', $userId);
$stmt->execute();
$result = $stmt->get_result();

render_user_header('My Events', 'my_events');
?>

<div class="page-header">
    <div>
        <h1>My Registered Events</h1>
        <p>Community environmental events you have signed up to attend.</p>
    </div>
    <a href="<?= e(url('user/events.php')) ?>" class="btn btn-primary">
        <i class="fas fa-calendar-alt"></i> Browse Event Calendar
    </a>
</div>

<?php if ($result->num_rows > 0): ?>
    <div class="cards-grid">
        <?php while ($row = $result->fetch_assoc()): ?>
            <div class="item-card">
                <div>
                    <h3><?= e($row['event_name']) ?></h3>
                    <p><?= e($row['event_description']) ?></p>
                </div>
                <div class="item-card-footer">
                    <span class="badge badge-blue">
                        <i class="fas fa-calendar-day"></i>
                        <?= e(date('M d, Y', strtotime((string) $row['event_date']))) ?>
                    </span>
                    <span class="badge badge-green">Registered</span>
                </div>
            </div>
        <?php endwhile; ?>
    </div>
<?php else: ?>
    <div class="empty-state">
        <i class="fas fa-calendar-alt"></i>
        <h3>No Events Registered</h3>
        <p>Explore the calendar and RSVP to upcoming community sustainability events.</p>
        <a href="<?= e(url('user/events.php')) ?>" class="btn btn-primary">View Event Calendar</a>
    </div>
<?php endif; ?>

<?php
$stmt->close();
render_user_footer();
?>
