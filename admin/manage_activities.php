<?php
declare(strict_types=1);

require_once __DIR__ . '/../includes/admin_layout.php';
require_once __DIR__ . '/../config/db.php';

require_admin();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $activityId = (int) ($_POST['activity_id'] ?? 0);

    if ($activityId > 0) {
        $stmt = $conn->prepare('DELETE FROM activities WHERE activity_id = ?');
        $stmt->bind_param('i', $activityId);
        $stmt->execute();
        $deleted = $stmt->affected_rows > 0;
        $stmt->close();

        set_flash($deleted ? 'success' : 'error', $deleted ? 'Activity deleted successfully.' : 'Activity not found.');
    }
    redirect('admin/manage_activities.php');
}

$result = $conn->query('SELECT activity_id, activity_name, description, points FROM activities ORDER BY activity_id ASC');

render_admin_header('Manage Activities', 'activities_manage');
?>

<div class="page-header">
    <div>
        <h1>Manage Activities</h1>
        <p>Edit existing activities or remove outdated ones.</p>
    </div>
    <a href="<?= e(url('admin/add_activity.php')) ?>" class="btn btn-primary">
        <i class="fas fa-plus"></i> Add Activity
    </a>
</div>

<div class="table-responsive">
    <table class="data-table">
        <thead>
            <tr>
                <th>ID</th>
                <th>Activity Name</th>
                <th>Description</th>
                <th>Points</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php if ($result->num_rows > 0): ?>
                <?php while ($row = $result->fetch_assoc()): ?>
                    <tr>
                        <td>#<?= (int) $row['activity_id'] ?></td>
                        <td><strong><?= e($row['activity_name']) ?></strong></td>
                        <td><?= e($row['description']) ?></td>
                        <td><span class="badge badge-green"><?= (int) $row['points'] ?> pts</span></td>
                        <td style="white-space:nowrap;">
                            <a href="<?= e(url('admin/edit_activity.php?id=' . (int) $row['activity_id'])) ?>" class="btn btn-secondary btn-sm">
                                <i class="fas fa-edit"></i> Edit
                            </a>
                            <form method="POST" action="<?= e(url('admin/manage_activities.php')) ?>"
                                  class="inline-form"
                                  data-confirm="Delete activity '<?= e($row['activity_name']) ?>'?">
                                <?= csrf_field() ?>
                                <input type="hidden" name="activity_id" value="<?= (int) $row['activity_id'] ?>">
                                <button type="submit" class="btn btn-danger btn-sm">
                                    <i class="fas fa-trash-alt"></i> Delete
                                </button>
                            </form>
                        </td>
                    </tr>
                <?php endwhile; ?>
            <?php else: ?>
                <tr><td colspan="5">No activities found.</td></tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>

<?php render_admin_footer(); ?>
