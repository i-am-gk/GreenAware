<?php
declare(strict_types=1);

require_once __DIR__ . '/../includes/admin_layout.php';
require_once __DIR__ . '/../config/db.php';

require_admin();

$activityId = (int) ($_GET['id'] ?? $_POST['activity_id'] ?? 0);
if ($activityId <= 0) {
    set_flash('error', 'No activity ID specified.');
    redirect('admin/manage_activities.php');
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();

    $name        = trim((string) ($_POST['activity_name'] ?? ''));
    $description = trim((string) ($_POST['description'] ?? ''));
    $points      = (int) ($_POST['points'] ?? 0);

    if ($name === '' || $description === '' || $points <= 0) {
        set_flash('error', 'All fields are required and points must be positive.');
        redirect('admin/edit_activity.php?id=' . $activityId);
    }

    $stmt = $conn->prepare('UPDATE activities SET activity_name = ?, description = ?, points = ? WHERE activity_id = ?');
    $stmt->bind_param('ssii', $name, $description, $points, $activityId);
    $stmt->execute();
    $stmt->close();

    set_flash('success', 'Activity updated successfully.');
    redirect('admin/manage_activities.php');
}

$stmt = $conn->prepare('SELECT activity_id, activity_name, description, points FROM activities WHERE activity_id = ? LIMIT 1');
$stmt->bind_param('i', $activityId);
$stmt->execute();
$activity = $stmt->get_result()->fetch_assoc();
$stmt->close();

if (!$activity) {
    set_flash('error', 'Activity not found.');
    redirect('admin/manage_activities.php');
}

render_admin_header('Edit Activity', 'activities_manage');
?>

<div class="page-header">
    <div>
        <h1>Edit Activity #<?= (int) $activity['activity_id'] ?></h1>
        <p>Update details for this eco-activity.</p>
    </div>
    <a href="<?= e(url('admin/manage_activities.php')) ?>" class="btn btn-secondary">
        <i class="fas fa-arrow-left"></i> Back
    </a>
</div>

<div class="form-card">
    <form method="POST" action="<?= e(url('admin/edit_activity.php?id=' . (int) $activity['activity_id'])) ?>">
        <?= csrf_field() ?>
        <input type="hidden" name="activity_id" value="<?= (int) $activity['activity_id'] ?>">

        <div class="form-group">
            <label for="activity_name">Activity Name</label>
            <input type="text" id="activity_name" name="activity_name" class="form-control"
                   value="<?= e($activity['activity_name']) ?>" required>
        </div>

        <div class="form-group">
            <label for="description">Description</label>
            <textarea id="description" name="description" class="form-control" required><?= e($activity['description']) ?></textarea>
        </div>

        <div class="form-group">
            <label for="points">Points</label>
            <input type="number" id="points" name="points" class="form-control" min="1" max="5000"
                   value="<?= (int) $activity['points'] ?>" required>
        </div>

        <button type="submit" class="btn btn-primary">
            <i class="fas fa-save"></i> Update Activity
        </button>
    </form>
</div>

<?php render_admin_footer(); ?>
