<?php
declare(strict_types=1);

require_once __DIR__ . '/../includes/admin_layout.php';
require_once __DIR__ . '/../config/db.php';

require_admin();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $challengeId = (int) ($_POST['challenge_id'] ?? 0);

    if ($challengeId > 0) {
        $stmt = $conn->prepare('DELETE FROM challenges WHERE challenge_id = ?');
        $stmt->bind_param('i', $challengeId);
        $stmt->execute();
        $deleted = $stmt->affected_rows > 0;
        $stmt->close();

        set_flash($deleted ? 'success' : 'error', $deleted ? 'Challenge deleted successfully.' : 'Challenge not found.');
    }
    redirect('admin/manage_challenges.php');
}

$result = $conn->query('SELECT challenge_id, challenge_name, description, start_date, end_date, points_required FROM challenges ORDER BY start_date ASC');

render_admin_header('Manage Challenges', 'challenges_manage');
?>

<div class="page-header">
    <div>
        <h1>Manage Challenges</h1>
        <p>Edit or remove community challenges.</p>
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
                <th>Schedule</th>
                <th>Points</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php if ($result->num_rows > 0): ?>
                <?php while ($row = $result->fetch_assoc()): ?>
                    <tr>
                        <td>#<?= (int) $row['challenge_id'] ?></td>
                        <td>
                            <strong><?= e($row['challenge_name']) ?></strong><br>
                            <small style="color:#607d8b;"><?= e($row['description']) ?></small>
                        </td>
                        <td style="white-space:nowrap;">
                            <?= e(date('M d, Y', strtotime((string) $row['start_date']))) ?> &ndash;
                            <?= e(date('M d, Y', strtotime((string) $row['end_date']))) ?>
                        </td>
                        <td><span class="badge badge-green"><?= (int) $row['points_required'] ?> pts</span></td>
                        <td style="white-space:nowrap;">
                            <a href="<?= e(url('admin/edit_challenge.php?id=' . (int) $row['challenge_id'])) ?>" class="btn btn-secondary btn-sm">
                                <i class="fas fa-edit"></i> Edit
                            </a>
                            <form method="POST" action="<?= e(url('admin/manage_challenges.php')) ?>"
                                  class="inline-form"
                                  data-confirm="Delete challenge '<?= e($row['challenge_name']) ?>'?">
                                <?= csrf_field() ?>
                                <input type="hidden" name="challenge_id" value="<?= (int) $row['challenge_id'] ?>">
                                <button type="submit" class="btn btn-danger btn-sm">
                                    <i class="fas fa-trash-alt"></i> Delete
                                </button>
                            </form>
                        </td>
                    </tr>
                <?php endwhile; ?>
            <?php else: ?>
                <tr><td colspan="5">No challenges found.</td></tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>

<?php render_admin_footer(); ?>
