<?php
declare(strict_types=1);

require_once __DIR__ . '/../includes/admin_layout.php';
require_once __DIR__ . '/../config/db.php';

require_admin();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $rewardId = (int) ($_POST['reward_id'] ?? 0);

    if ($rewardId > 0) {
        $stmt = $conn->prepare('DELETE FROM rewards WHERE reward_id = ?');
        $stmt->bind_param('i', $rewardId);
        $stmt->execute();
        $deleted = $stmt->affected_rows > 0;
        $stmt->close();

        set_flash($deleted ? 'success' : 'error', $deleted ? 'Reward deleted successfully.' : 'Reward not found.');
    }
    redirect('admin/manage_rewards.php');
}

$result = $conn->query('SELECT reward_id, reward_name, points_needed, description FROM rewards ORDER BY points_needed ASC');

render_admin_header('Manage Rewards', 'rewards_manage');
?>

<div class="page-header">
    <div>
        <h1>Manage Rewards</h1>
        <p>Edit reward details or remove retired rewards.</p>
    </div>
    <a href="<?= e(url('admin/add_reward.php')) ?>" class="btn btn-primary">
        <i class="fas fa-plus"></i> Add Reward
    </a>
</div>

<div class="table-responsive">
    <table class="data-table">
        <thead>
            <tr>
                <th>ID</th>
                <th>Reward Name</th>
                <th>Description</th>
                <th>Points Needed</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php if ($result->num_rows > 0): ?>
                <?php while ($row = $result->fetch_assoc()): ?>
                    <tr>
                        <td>#<?= (int) $row['reward_id'] ?></td>
                        <td><strong><?= e($row['reward_name']) ?></strong></td>
                        <td><?= e($row['description']) ?></td>
                        <td><span class="badge badge-amber"><?= (int) $row['points_needed'] ?> pts</span></td>
                        <td style="white-space:nowrap;">
                            <a href="<?= e(url('admin/edit_reward.php?id=' . (int) $row['reward_id'])) ?>" class="btn btn-secondary btn-sm">
                                <i class="fas fa-edit"></i> Edit
                            </a>
                            <form method="POST" action="<?= e(url('admin/manage_rewards.php')) ?>"
                                  class="inline-form"
                                  data-confirm="Delete reward '<?= e($row['reward_name']) ?>'?">
                                <?= csrf_field() ?>
                                <input type="hidden" name="reward_id" value="<?= (int) $row['reward_id'] ?>">
                                <button type="submit" class="btn btn-danger btn-sm">
                                    <i class="fas fa-trash-alt"></i> Delete
                                </button>
                            </form>
                        </td>
                    </tr>
                <?php endwhile; ?>
            <?php else: ?>
                <tr><td colspan="5">No rewards found.</td></tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>

<?php render_admin_footer(); ?>
