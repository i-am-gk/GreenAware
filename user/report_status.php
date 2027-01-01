<?php
declare(strict_types=1);

require_once __DIR__ . '/../includes/user_layout.php';
require_once __DIR__ . '/../config/db.php';

require_login();

$userId = current_user_id();

$stmt = $conn->prepare('SELECT report_id, report_type, description, report_date, status FROM reports WHERE user_id = ? ORDER BY report_date DESC, report_id DESC');
$stmt->bind_param('i', $userId);
$stmt->execute();
$result = $stmt->get_result();

render_user_header('Report Status', 'report_status');
?>

<div class="page-header">
    <div>
        <h1>My Submitted Reports</h1>
        <p>Track the review and resolution status of environmental issues you have reported.</p>
    </div>
    <a href="<?= e(url('user/report_issue.php')) ?>" class="btn btn-primary">
        <i class="fas fa-plus"></i> New Report
    </a>
</div>

<div class="table-responsive">
    <table class="data-table">
        <thead>
            <tr>
                <th>Report ID</th>
                <th>Category</th>
                <th>Description</th>
                <th>Submitted</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            <?php if ($result->num_rows > 0): ?>
                <?php while ($row = $result->fetch_assoc()): ?>
                    <?php
                    $badgeClass = $row['status'] === 'Resolved'
                        ? 'badge-green'
                        : ($row['status'] === 'In Progress' ? 'badge-blue' : 'badge-amber');
                    ?>
                    <tr>
                        <td>#<?= (int) $row['report_id'] ?></td>
                        <td><strong><?= e($row['report_type']) ?></strong></td>
                        <td><?= e($row['description']) ?></td>
                        <td style="white-space:nowrap;"><?= e(date('M d, Y', strtotime((string) $row['report_date']))) ?></td>
                        <td><span class="badge <?= e($badgeClass) ?>"><?= e($row['status']) ?></span></td>
                    </tr>
                <?php endwhile; ?>
            <?php else: ?>
                <tr><td colspan="5">You haven&rsquo;t submitted any environmental reports yet.</td></tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>

<?php
$stmt->close();
render_user_footer();
?>
