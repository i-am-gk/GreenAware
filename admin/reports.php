<?php
declare(strict_types=1);

require_once __DIR__ . '/../includes/admin_layout.php';
require_once __DIR__ . '/../config/db.php';

require_admin();

$allowedStatuses = ['Pending', 'In Progress', 'Resolved'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();

    $reportId = (int) ($_POST['report_id'] ?? 0);
    $status   = (string) ($_POST['status'] ?? '');

    if ($reportId > 0 && in_array($status, $allowedStatuses, true)) {
        $stmt = $conn->prepare('UPDATE reports SET status = ? WHERE report_id = ?');
        $stmt->bind_param('si', $status, $reportId);
        $stmt->execute();
        $stmt->close();
        set_flash('success', "Report #{$reportId} updated to '{$status}'.");
    } else {
        set_flash('error', 'Invalid report status update request.');
    }
    redirect('admin/reports.php');
}

$sql = "
    SELECT
        r.report_id,
        r.report_type,
        r.description,
        r.report_date,
        r.status,
        u.full_name,
        u.email
    FROM reports r
    INNER JOIN users u ON r.user_id = u.id
    ORDER BY r.report_date DESC, r.report_id DESC
";
$result = $conn->query($sql);

render_admin_header('Issue Reports', 'reports_list');
?>

<div class="page-header">
    <div>
        <h1>Community Issue Reports</h1>
        <p>Review environmental concerns submitted by members and update resolution status.</p>
    </div>
</div>

<div class="table-responsive">
    <table class="data-table">
        <thead>
            <tr>
                <th>ID</th>
                <th>Submitted By</th>
                <th>Type</th>
                <th>Description</th>
                <th>Date</th>
                <th>Status</th>
                <th>Update Status</th>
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
                        <td>
                            <strong><?= e($row['full_name']) ?></strong><br>
                            <small style="color:#607d8b;"><?= e($row['email']) ?></small>
                        </td>
                        <td><?= e($row['report_type']) ?></td>
                        <td><?= e($row['description']) ?></td>
                        <td style="white-space:nowrap;"><?= e(date('M d, Y', strtotime((string) $row['report_date']))) ?></td>
                        <td><span class="badge <?= e($badgeClass) ?>"><?= e($row['status']) ?></span></td>
                        <td>
                            <form method="POST" action="<?= e(url('admin/reports.php')) ?>" class="inline-form">
                                <?= csrf_field() ?>
                                <input type="hidden" name="report_id" value="<?= (int) $row['report_id'] ?>">
                                <select name="status" class="form-control" style="padding:6px 10px; font-size:0.82rem; width:auto;">
                                    <?php foreach ($allowedStatuses as $st): ?>
                                        <option value="<?= e($st) ?>" <?= $row['status'] === $st ? 'selected' : '' ?>>
                                            <?= e($st) ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                                <button type="submit" class="btn btn-primary btn-sm">Save</button>
                            </form>
                        </td>
                    </tr>
                <?php endwhile; ?>
            <?php else: ?>
                <tr><td colspan="7">No community issue reports submitted yet.</td></tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>

<?php render_admin_footer(); ?>
