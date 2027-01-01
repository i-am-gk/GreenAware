<?php
declare(strict_types=1);

require_once __DIR__ . '/../includes/admin_layout.php';
require_once __DIR__ . '/../config/db.php';

require_admin();

$result = $conn->query('SELECT challenge_id, challenge_name, description, start_date, end_date, points_required FROM challenges ORDER BY start_date ASC');

render_admin_header('Challenges', 'challenges_view');
?>

<div class="page-header">
    <div>
        <h1>Environmental Challenges</h1>
        <p>Time-bound sustainability challenges that award bonus eco-points.</p>
    </div>
    <a href="<?= e(url('admin/add_challenge.php')) ?>" class="btn btn-primary">
        <i class="fas fa-plus"></i> Add Challenge
    </a>
</div>

<div class="table-responsive">
    <table class="data-table">
        <thead>
            <tr>
                <th>ID</th>
                <th>Challenge Name</th>
                <th>Description</th>
                <th>Dates</th>
                <th>Points</th>
            </tr>
        </thead>
        <tbody>
            <?php if ($result->num_rows > 0): ?>
                <?php while ($row = $result->fetch_assoc()): ?>
                    <tr>
                        <td>#<?= (int) $row['challenge_id'] ?></td>
                        <td><strong><?= e($row['challenge_name']) ?></strong></td>
                        <td><?= e($row['description']) ?></td>
                        <td style="white-space:nowrap;">
                            <?= e(date('M d, Y', strtotime((string) $row['start_date']))) ?> &ndash;
                            <?= e(date('M d, Y', strtotime((string) $row['end_date']))) ?>
                        </td>
                        <td><span class="badge badge-green"><?= (int) $row['points_required'] ?> pts</span></td>
                    </tr>
                <?php endwhile; ?>
            <?php else: ?>
                <tr><td colspan="5">No challenges found.</td></tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>

<?php render_admin_footer(); ?>
