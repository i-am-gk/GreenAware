<?php
declare(strict_types=1);

require_once __DIR__ . '/../includes/admin_layout.php';
require_once __DIR__ . '/../config/db.php';

require_admin();

$result = $conn->query('SELECT event_id, event_name, event_date, event_description FROM events ORDER BY event_date ASC');

render_admin_header('Events', 'events_view');
?>

<div class="page-header">
    <div>
        <h1>Community Events</h1>
        <p>Upcoming workshops, tree plantation drives, and environmental expos.</p>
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
                    </tr>
                <?php endwhile; ?>
            <?php else: ?>
                <tr><td colspan="4">No events scheduled.</td></tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>

<?php render_admin_footer(); ?>
