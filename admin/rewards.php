<?php
declare(strict_types=1);

require_once __DIR__ . '/../includes/admin_layout.php';
require_once __DIR__ . '/../config/db.php';

require_admin();

$result = $conn->query('SELECT reward_id, reward_name, points_needed, description FROM rewards ORDER BY points_needed ASC');

render_admin_header('Rewards', 'rewards_view');
?>

<div class="page-header">
    <div>
        <h1>Rewards Catalog</h1>
        <p>Incentives members unlock as they accumulate eco-points.</p>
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
                    </tr>
                <?php endwhile; ?>
            <?php else: ?>
                <tr><td colspan="4">No rewards found.</td></tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>

<?php render_admin_footer(); ?>
