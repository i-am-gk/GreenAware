<?php
declare(strict_types=1);

require_once __DIR__ . '/../includes/admin_layout.php';
require_once __DIR__ . '/../config/db.php';

require_admin();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();

    $name        = trim((string) ($_POST['activity_name'] ?? ''));
    $description = trim((string) ($_POST['description'] ?? ''));
    $points      = (int) ($_POST['points'] ?? 0);

    if ($name === '' || $description === '' || $points <= 0) {
        set_flash('error', 'Please fill in all fields and enter a positive point value.');
        redirect('admin/add_activity.php');
    }

    $stmt = $conn->prepare('INSERT INTO activities (activity_name, description, points) VALUES (?, ?, ?)');
    $stmt->bind_param('ssi', $name, $description, $points);
    $stmt->execute();
    $stmt->close();

    set_flash('success', 'Activity added successfully.');
    redirect('admin/activities.php');
}

render_admin_header('Add Activity', 'activities_add');
?>

<div class="page-header">
    <div>
        <h1>Add Eco-Activity</h1>
        <p>Create a new sustainability activity for community participation.</p>
    </div>
</div>

<div class="form-card">
    <form method="POST" action="<?= e(url('admin/add_activity.php')) ?>">
        <?= csrf_field() ?>

        <div class="form-group">
            <label for="activity_name">Activity Name</label>
            <input type="text" id="activity_name" name="activity_name" class="form-control" maxlength="120" required>
        </div>

        <div class="form-group">
            <label for="description">Description</label>
            <textarea id="description" name="description" class="form-control" required></textarea>
        </div>

        <div class="form-group">
            <label for="points">Points Awarded</label>
            <input type="number" id="points" name="points" class="form-control" min="1" max="5000" value="50" required>
        </div>

        <button type="submit" class="btn btn-primary">
            <i class="fas fa-plus-circle"></i> Create Activity
        </button>
    </form>
</div>

<?php render_admin_footer(); ?>
