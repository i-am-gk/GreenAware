<?php
declare(strict_types=1);

require_once __DIR__ . '/../includes/admin_layout.php';
require_once __DIR__ . '/../config/db.php';

require_admin();

$eventId = (int) ($_GET['id'] ?? $_POST['event_id'] ?? 0);
if ($eventId <= 0) {
    set_flash('error', 'No event ID specified.');
    redirect('admin/manage_events.php');
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();

    $name        = trim((string) ($_POST['event_name'] ?? ''));
    $eventDate   = trim((string) ($_POST['event_date'] ?? ''));
    $description = trim((string) ($_POST['event_description'] ?? ''));

    if ($name === '' || $eventDate === '' || $description === '') {
        set_flash('error', 'All event fields are required.');
        redirect('admin/edit_event.php?id=' . $eventId);
    }

    $stmt = $conn->prepare('UPDATE events SET event_name = ?, event_date = ?, event_description = ? WHERE event_id = ?');
    $stmt->bind_param('sssi', $name, $eventDate, $description, $eventId);
    $stmt->execute();
    $stmt->close();

    set_flash('success', 'Event updated successfully.');
    redirect('admin/manage_events.php');
}

$stmt = $conn->prepare('SELECT event_id, event_name, event_date, event_description FROM events WHERE event_id = ? LIMIT 1');
$stmt->bind_param('i', $eventId);
$stmt->execute();
$event = $stmt->get_result()->fetch_assoc();
$stmt->close();

if (!$event) {
    set_flash('error', 'Event not found.');
    redirect('admin/manage_events.php');
}

render_admin_header('Edit Event', 'events_manage');
?>

<div class="page-header">
    <div>
        <h1>Edit Event #<?= (int) $event['event_id'] ?></h1>
        <p>Update details for this community event.</p>
    </div>
    <a href="<?= e(url('admin/manage_events.php')) ?>" class="btn btn-secondary">
        <i class="fas fa-arrow-left"></i> Back
    </a>
</div>

<div class="form-card">
    <form method="POST" action="<?= e(url('admin/edit_event.php?id=' . (int) $event['event_id'])) ?>">
        <?= csrf_field() ?>
        <input type="hidden" name="event_id" value="<?= (int) $event['event_id'] ?>">

        <div class="form-group">
            <label for="event_name">Event Name</label>
            <input type="text" id="event_name" name="event_name" class="form-control"
                   value="<?= e($event['event_name']) ?>" required>
        </div>

        <div class="form-group">
            <label for="event_date">Event Date</label>
            <input type="date" id="event_date" name="event_date" class="form-control"
                   value="<?= e($event['event_date']) ?>" required>
        </div>

        <div class="form-group">
            <label for="event_description">Event Description</label>
            <textarea id="event_description" name="event_description" class="form-control" required><?= e($event['event_description']) ?></textarea>
        </div>

        <button type="submit" class="btn btn-primary">
            <i class="fas fa-save"></i> Update Event
        </button>
    </form>
</div>

<?php render_admin_footer(); ?>
