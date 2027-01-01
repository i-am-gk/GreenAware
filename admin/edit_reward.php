<?php
declare(strict_types=1);

require_once __DIR__ . '/../includes/admin_layout.php';
require_once __DIR__ . '/../config/db.php';

require_admin();

$rewardId = (int) ($_GET['id'] ?? $_POST['reward_id'] ?? 0);
if ($rewardId <= 0) {
    set_flash('error', 'No reward ID specified.');
    redirect('admin/manage_rewards.php');
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();

    $name        = trim((string) ($_POST['reward_name'] ?? ''));
    $points      = (int) ($_POST['points_needed'] ?? 0);
    $description = trim((string) ($_POST['description'] ?? ''));

    if ($name === '' || $description === '' || $points <= 0) {
        set_flash('error', 'All fields are required and points must be positive.');
        redirect('admin/edit_reward.php?id=' . $rewardId);
    }

    $stmt = $conn->prepare('UPDATE rewards SET reward_name = ?, points_needed = ?, description = ? WHERE reward_id = ?');
    $stmt->bind_param('sisi', $name, $points, $description, $rewardId);
    $stmt->execute();
    $stmt->close();

    set_flash('success', 'Reward updated successfully.');
    redirect('admin/manage_rewards.php');
}

$stmt = $conn->prepare('SELECT reward_id, reward_name, points_needed, description FROM rewards WHERE reward_id = ? LIMIT 1');
$stmt->bind_param('i', $rewardId);
$stmt->execute();
$reward = $stmt->get_result()->fetch_assoc();
$stmt->close();

if (!$reward) {
    set_flash('error', 'Reward not found.');
    redirect('admin/manage_rewards.php');
}

render_admin_header('Edit Reward', 'rewards_manage');
?>

<div class="page-header">
    <div>
        <h1>Edit Reward #<?= (int) $reward['reward_id'] ?></h1>
        <p>Update reward details and points threshold.</p>
    </div>
    <a href="<?= e(url('admin/manage_rewards.php')) ?>" class="btn btn-secondary">
        <i class="fas fa-arrow-left"></i> Back
    </a>
</div>

<div class="form-card">
    <form method="POST" action="<?= e(url('admin/edit_reward.php?id=' . (int) $reward['reward_id'])) ?>">
        <?= csrf_field() ?>
        <input type="hidden" name="reward_id" value="<?= (int) $reward['reward_id'] ?>">

        <div class="form-group">
            <label for="reward_name">Reward Name</label>
            <input type="text" id="reward_name" name="reward_name" class="form-control"
                   value="<?= e($reward['reward_name']) ?>" required>
        </div>

        <div class="form-group">
            <label for="points_needed">Points Needed</label>
            <input type="number" id="points_needed" name="points_needed" class="form-control" min="1" max="50000"
                   value="<?= (int) $reward['points_needed'] ?>" required>
        </div>

        <div class="form-group">
            <label for="description">Description</label>
            <textarea id="description" name="description" class="form-control" required><?= e($reward['description']) ?></textarea>
        </div>

        <button type="submit" class="btn btn-primary">
            <i class="fas fa-save"></i> Update Reward
        </button>
    </form>
</div>

<?php render_admin_footer(); ?>
