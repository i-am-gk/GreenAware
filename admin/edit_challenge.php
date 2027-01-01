<?php
declare(strict_types=1);

require_once __DIR__ . '/../includes/admin_layout.php';
require_once __DIR__ . '/../config/db.php';

require_admin();

$challengeId = (int) ($_GET['id'] ?? $_POST['challenge_id'] ?? 0);
if ($challengeId <= 0) {
    set_flash('error', 'No challenge ID specified.');
    redirect('admin/manage_challenges.php');
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();

    $name           = trim((string) ($_POST['challenge_name'] ?? ''));
    $description    = trim((string) ($_POST['description'] ?? ''));
    $startDate      = trim((string) ($_POST['start_date'] ?? ''));
    $endDate        = trim((string) ($_POST['end_date'] ?? ''));
    $pointsRequired = (int) ($_POST['points_required'] ?? 0);

    if ($name === '' || $description === '' || $startDate === '' || $endDate === '' || $pointsRequired <= 0) {
        set_flash('error', 'All fields are required and points must be positive.');
        redirect('admin/edit_challenge.php?id=' . $challengeId);
    }

    if ($endDate < $startDate) {
        set_flash('error', 'End date must be on or after the start date.');
        redirect('admin/edit_challenge.php?id=' . $challengeId);
    }

    $stmt = $conn->prepare('UPDATE challenges SET challenge_name = ?, description = ?, start_date = ?, end_date = ?, points_required = ? WHERE challenge_id = ?');
    $stmt->bind_param('ssssii', $name, $description, $startDate, $endDate, $pointsRequired, $challengeId);
    $stmt->execute();
    $stmt->close();

    set_flash('success', 'Challenge updated successfully.');
    redirect('admin/manage_challenges.php');
}

$stmt = $conn->prepare('SELECT challenge_id, challenge_name, description, start_date, end_date, points_required FROM challenges WHERE challenge_id = ? LIMIT 1');
$stmt->bind_param('i', $challengeId);
$stmt->execute();
$challenge = $stmt->get_result()->fetch_assoc();
$stmt->close();

if (!$challenge) {
    set_flash('error', 'Challenge not found.');
    redirect('admin/manage_challenges.php');
}

render_admin_header('Edit Challenge', 'challenges_manage');
?>

<div class="page-header">
    <div>
        <h1>Edit Challenge #<?= (int) $challenge['challenge_id'] ?></h1>
        <p>Modify schedule, description, or points for this challenge.</p>
    </div>
    <a href="<?= e(url('admin/manage_challenges.php')) ?>" class="btn btn-secondary">
        <i class="fas fa-arrow-left"></i> Back
    </a>
</div>

<div class="form-card">
    <form method="POST" action="<?= e(url('admin/edit_challenge.php?id=' . (int) $challenge['challenge_id'])) ?>">
        <?= csrf_field() ?>
        <input type="hidden" name="challenge_id" value="<?= (int) $challenge['challenge_id'] ?>">

        <div class="form-group">
            <label for="challenge_name">Challenge Name</label>
            <input type="text" id="challenge_name" name="challenge_name" class="form-control"
                   value="<?= e($challenge['challenge_name']) ?>" required>
        </div>

        <div class="form-group">
            <label for="description">Description</label>
            <textarea id="description" name="description" class="form-control" required><?= e($challenge['description']) ?></textarea>
        </div>

        <div class="form-group">
            <label for="start_date">Start Date</label>
            <input type="date" id="start_date" name="start_date" class="form-control"
                   value="<?= e($challenge['start_date']) ?>" required>
        </div>

        <div class="form-group">
            <label for="end_date">End Date</label>
            <input type="date" id="end_date" name="end_date" class="form-control"
                   value="<?= e($challenge['end_date']) ?>" required>
        </div>

        <div class="form-group">
            <label for="points_required">Challenge Points</label>
            <input type="number" id="points_required" name="points_required" class="form-control" min="1" max="5000"
                   value="<?= (int) $challenge['points_required'] ?>" required>
        </div>

        <button type="submit" class="btn btn-primary">
            <i class="fas fa-save"></i> Update Challenge
        </button>
    </form>
</div>

<?php render_admin_footer(); ?>
