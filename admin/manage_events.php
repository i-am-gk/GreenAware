<?php
declare(strict_types=1);

require_once __DIR__ . '/../includes/admin_layout.php';
require_once __DIR__ . '/../config/db.php';

require_admin();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $eventId = (int) ($_POST['event_id'] ?? 0);

    if ($eventId > 0) {
        $stmt = $conn->prepare('DELETE FROM events WHERE event_id = ?');
        $stmt->bind_param('i', $eventId);
        $stmt->execute();
        $deleted = $stmt->affected_rows > 0;
        $stmt->close();

        set_flash($deleted ? 'success' : 'error', $deleted ? 'Event deleted successfully.' : 'Event not found.');
    }
    redirect('admin/manage_events.php');
}

$result = $conn->query('SELECT event_id, event_name, event_date, event_description FROM events ORDER BY event_date ASC');

render_admin_header('Manage Events', 'events_manage');
?>

<div class="page-header">
    <div>
        <h1>Manage Events</h1>
        <p>Update schedules or remove cancelled events.</p>
    </div>
    <a href="<?= e(url('admin/add_event.php')) ?>" class="btn btn-primary">
        <i class="fas fa-plus"></i> Add Event
    </a>
</div>

<div class="table-responsive">
    <table class="data-table">
        <thead>
            <tr>
                <th>ID</th>
                <th>Event Name</th>
                <th>Date</th>
                <th>Description</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php if ($result->num_rows > 0): ?>
                <?php while ($row = $result->fetch_assoc()): ?>
                    <tr>
                        <td>#<?= (int) $row['event_id'] ?></td>
                        <td><strong><?= e($row['event_name']) ?></strong></td>
                        <td style="white-space:nowrap;">
                            <span class="badge badge-blue"><?= e(date('M d, Y', strtotime((string) $row['event_date']))) ?></span>
                        </td>
                        <td><?= e($row['event_description']) ?></td>
                        <td style="white-space:nowrap;">
                            <a href="<?= e(url('admin/edit_event.php?id=' . (int) $row['event_id'])) ?>" class="btn btn-secondary btn-sm">
                                <i class="fas fa-edit"></i> Edit
                            </a>
                            <form method="POST" action="<?= e(url('admin/manage_events.php')) ?>"
                                  class="inline-form"
                                  data-confirm="Delete event '<?= e($row['event_name']) ?>'?">
                                <?= csrf_field() ?>
                                <input type="hidden" name="event_id" value="<?= (int) $row['event_id'] ?>">
                                <button type="submit" class="btn btn-danger btn-sm">
                                    <i class="fas fa-trash-alt"></i> Delete
                                </button>
                            </form>
                        </td>
                    </tr>
                <?php endwhile; ?>
            <?php else: ?>
                <tr><td colspan="5">No events scheduled.</td></tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>

<?php render_admin_footer(); ?>
