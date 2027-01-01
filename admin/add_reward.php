<?php
declare(strict_types=1);

require_once __DIR__ . '/../includes/admin_layout.php';
require_once __DIR__ . '/../config/db.php';

require_admin();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();

    $name        = trim((string) ($_POST['reward_name'] ?? ''));
    $points      = (int) ($_POST['points_needed'] ?? 0);
    $description = trim((string) ($_POST['description'] ?? ''));

    if ($name === '' || $description === '' || $points <= 0) {
        set_flash('error', 'Please fill in all fields and enter a positive point threshold.');
        redirect('admin/add_reward.php');
    }

    $stmt = $conn->prepare('INSERT INTO rewards (reward_name, points_needed, description) VALUES (?, ?, ?)');
    $stmt->bind_param('sis', $name, $points, $description);
    $stmt->execute();
    $stmt->close();

    set_flash('success', 'Reward added successfully.');
    redirect('admin/rewards.php');
}

render_admin_header('Add Reward', 'rewards_add');
?>

<div class="page-header">
    <div>
        <h1>Add New Reward</h1>
        <p>Define a reward tier that members unlock with eco-points.</p>
    </div>
</div>

<div class="form-card">
    <form method="POST" action="<?= e(url('admin/add_reward.php')) ?>">
        <?= csrf_field() ?>

        <div class="form-group">
            <label for="reward_name">Reward Name</label>
            <input type="text" id="reward_name" name="reward_name" class="form-control" maxlength="120" required>
        </div>

        <div class="form-group">
            <label for="points_needed">Points Needed</label>
            <input type="number" id="points_needed" name="points_needed" class="form-control" min="1" max="50000" value="250" required>
        </div>

        <div class="form-group">
            <label for="description">Description</label>
            <textarea id="description" name="description" class="form-control" required></textarea>
        </div>

        <button type="submit" class="btn btn-primary">
            <i class="fas fa-plus-circle"></i> Create Reward
        </button>
    </form>
</div>

<?php render_admin_footer(); ?>
