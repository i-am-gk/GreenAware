<?php
declare(strict_types=1);

require_once __DIR__ . '/../includes/admin_layout.php';
require_once __DIR__ . '/../config/db.php';

require_admin();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();

    $name           = trim((string) ($_POST['challenge_name'] ?? ''));
    $description    = trim((string) ($_POST['description'] ?? ''));
    $startDate      = trim((string) ($_POST['start_date'] ?? ''));
    $endDate        = trim((string) ($_POST['end_date'] ?? ''));
    $pointsRequired = (int) ($_POST['points_required'] ?? 0);

    if ($name === '' || $description === '' || $startDate === '' || $endDate === '' || $pointsRequired <= 0) {
        set_flash('error', 'Please fill in all fields with valid values.');
        redirect('admin/add_challenge.php');
    }

    if ($endDate < $startDate) {
        set_flash('error', 'End date must be on or after the start date.');
        redirect('admin/add_challenge.php');
    }

    $stmt = $conn->prepare('INSERT INTO challenges (challenge_name, description, start_date, end_date, points_required) VALUES (?, ?, ?, ?, ?)');
    $stmt->bind_param('ssssi', $name, $description, $startDate, $endDate, $pointsRequired);
    $stmt->execute();
    $stmt->close();

    set_flash('success', 'Challenge created successfully.');
    redirect('admin/challenges.php');
}

render_admin_header('Add Challenge', 'challenges_add');
?>

<div class="page-header">
    <div>
        <h1>Add New Challenge</h1>
        <p>Launch a new environmental sustainability challenge.</p>
    </div>
</div>

<div class="form-card">
    <form method="POST" action="<?= e(url('admin/add_challenge.php')) ?>">
        <?= csrf_field() ?>

        <div class="form-group">
            <label for="challenge_name">Challenge Name</label>
            <input type="text" id="challenge_name" name="challenge_name" class="form-control" maxlength="120" required>
        </div>

        <div class="form-group">
            <label for="description">Description</label>
            <textarea id="description" name="description" class="form-control" required></textarea>
        </div>

        <div class="form-group">
            <label for="start_date">Start Date</label>
            <input type="date" id="start_date" name="start_date" class="form-control" required>
        </div>

        <div class="form-group">
            <label for="end_date">End Date</label>
            <input type="date" id="end_date" name="end_date" class="form-control" required>
        </div>

        <div class="form-group">
            <label for="points_required">Challenge Points</label>
            <input type="number" id="points_required" name="points_required" class="form-control" min="1" max="5000" value="100" required>
        </div>

        <button type="submit" class="btn btn-primary">
            <i class="fas fa-plus-circle"></i> Create Challenge
        </button>
    </form>
</div>

<?php render_admin_footer(); ?>
