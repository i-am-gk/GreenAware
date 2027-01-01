<?php
declare(strict_types=1);

require_once __DIR__ . '/../includes/admin_layout.php';
require_once __DIR__ . '/../config/db.php';

require_admin();

$result = $conn->query('SELECT activity_id, activity_name, description, points FROM activities ORDER BY activity_id ASC');

render_admin_header('Activities', 'activities_view');
?>

<div class="page-header">
    <div>
        <h1>Eco-Activities Catalog</h1>
        <p>Explore sustainability activities available for community members to earn points.</p>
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
                    </tr>
                <?php endwhile; ?>
            <?php else: ?>
                <tr><td colspan="4">No activities found.</td></tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>

<?php render_admin_footer(); ?>
