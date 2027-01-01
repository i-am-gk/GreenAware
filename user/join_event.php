<?php
declare(strict_types=1);

require_once __DIR__ . '/../includes/user_layout.php';
require_once __DIR__ . '/../config/db.php';

require_login();

$userId = current_user_id();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();

    $eventId  = (int) ($_POST['event_id'] ?? 0);
    $returnTo = (string) ($_POST['redirect_to'] ?? 'user/join_event.php');
    if (!in_array($returnTo, ['user/join_event.php', 'user/events.php'], true)) {
        $returnTo = 'user/join_event.php';
    }

    if ($eventId <= 0) {
        set_flash('error', 'Please select a valid event.');
        redirect($returnTo);
    }

    $checkStmt = $conn->prepare('SELECT 1 FROM user_events WHERE user_id = ? AND event_id = ? LIMIT 1');
    $checkStmt->bind_param('ii', $userId, $eventId);
    $checkStmt->execute();
    $alreadyJoined = $checkStmt->get_result()->num_rows > 0;
    $checkStmt->close();

    if ($alreadyJoined) {
        set_flash('info', 'You are already registered for this event.');
    } else {
        $insStmt = $conn->prepare('INSERT INTO user_events (user_id, event_id) VALUES (?, ?)');
        $insStmt->bind_param('ii', $userId, $eventId);
        $insStmt->execute();
        $insStmt->close();
        set_flash('success', 'Successfully registered for the event! See you there.');
    }

    redirect($returnTo);
}

$events = [];
$res = $conn->query('SELECT event_id, event_name, event_date FROM events ORDER BY event_date ASC');
while ($row = $res->fetch_assoc()) {
    $events[] = $row;
}

render_user_header('Join Event', 'join_event');
?>

<div class="page-header">
    <div>
        <h1>Register for a Community Event</h1>
        <p>Select an upcoming GreenAware event to confirm your participation.</p>
    </div>
</div>

<div class="form-card">
    <form method="POST" action="<?= e(url('user/join_event.php')) ?>">
        <?= csrf_field() ?>

        <div class="form-group">
            <label for="event_id">Select Event</label>
            <select name="event_id" id="event_id" class="form-control" required>
                <option value="">-- Choose an Event --</option>
                <?php foreach ($events as $ev): ?>
                    <option value="<?= (int) $ev['event_id'] ?>">
                        <?= e($ev['event_name']) ?> (<?= e(date('M d, Y', strtotime((string) $ev['event_date']))) ?>)
                    </option>
                <?php endforeach; ?>
            </select>
        </div>

        <button type="submit" class="btn btn-primary">
            <i class="fas fa-calendar-check"></i> Confirm Registration
        </button>
    </form>
</div>

<?php render_user_footer(); ?>
