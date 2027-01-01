<?php
declare(strict_types=1);

require_once __DIR__ . '/../includes/admin_layout.php';
require_once __DIR__ . '/../config/db.php';

require_admin();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();

    $name        = trim((string) ($_POST['event_name'] ?? ''));
    $eventDate   = trim((string) ($_POST['event_date'] ?? ''));
    $description = trim((string) ($_POST['event_description'] ?? ''));

    if ($name === '' || $eventDate === '' || $description === '') {
        set_flash('error', 'Please fill in all event fields.');
        redirect('admin/add_event.php');
    }

    $stmt = $conn->prepare('INSERT INTO events (event_name, event_date, event_description) VALUES (?, ?, ?)');
    $stmt->bind_param('sss', $name, $eventDate, $description);
    $stmt->execute();
    $stmt->close();

    set_flash('success', 'Event created successfully.');
    redirect('admin/events.php');
}

render_admin_header('Add Event', 'events_add');
?>

<div class="page-header">
    <div>
        <h1>Add Community Event</h1>
        <p>Schedule an environmental event or awareness drive.</p>
    </div>
</div>

<div class="form-card">
    <form method="POST" action="<?= e(url('admin/add_event.php')) ?>">
        <?= csrf_field() ?>

        <div class="form-group">
            <label for="event_name">Event Name</label>
            <input type="text" id="event_name" name="event_name" class="form-control" maxlength="120" required>
        </div>

        <div class="form-group">
            <label for="event_date">Event Date</label>
            <input type="date" id="event_date" name="event_date" class="form-control" required>
        </div>

        <div class="form-group">
            <label for="event_description">Event Description</label>
            <textarea id="event_description" name="event_description" class="form-control" required></textarea>
        </div>

        <button type="submit" class="btn btn-primary">
            <i class="fas fa-calendar-plus"></i> Schedule Event
        </button>
    </form>
</div>

<?php render_admin_footer(); ?>
