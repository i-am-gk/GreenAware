<?php
declare(strict_types=1);

require_once __DIR__ . '/../includes/user_layout.php';
require_once __DIR__ . '/../config/db.php';

require_login();

$reportTypes = [
    'Illegal Waste Dumping',
    'Recycling Bin Overflow',
    'Water Pipeline Leak',
    'Air or Noise Pollution',
    'Tree / Green Space Damage',
    'Green Initiative Proposal',
    'Other Environmental Concern',
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();

    $userId      = current_user_id();
    $reportType  = trim((string) ($_POST['report_type'] ?? ''));
    $description = trim((string) ($_POST['description'] ?? ''));

    if ($reportType === '' || $description === '') {
        set_flash('error', 'Please select a report category and describe the environmental issue.');
        redirect('user/report_issue.php');
    }

    $stmt = $conn->prepare('INSERT INTO reports (user_id, report_type, description) VALUES (?, ?, ?)');
    $stmt->bind_param('iss', $userId, $reportType, $description);
    $stmt->execute();
    $stmt->close();

    set_flash('success', 'Your environmental report has been submitted. You can track its progress below.');
    redirect('user/report_status.php');
}

render_user_header('Report an Issue', 'report_issue');
?>

<div class="page-header">
    <div>
        <h1>Report an Environmental Issue</h1>
        <p>Alert community administrators to local waste, water, pollution, or conservation concerns.</p>
    </div>
    <a href="<?= e(url('user/report_status.php')) ?>" class="btn btn-secondary">
        <i class="fas fa-clipboard-list"></i> My Report Status
    </a>
</div>

<div class="form-card">
    <form method="POST" action="<?= e(url('user/report_issue.php')) ?>">
        <?= csrf_field() ?>

        <div class="form-group">
            <label for="report_type">Issue Category</label>
            <select id="report_type" name="report_type" class="form-control" required>
                <option value="">-- Select Category --</option>
                <?php foreach ($reportTypes as $type): ?>
                    <option value="<?= e($type) ?>"><?= e($type) ?></option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="form-group">
            <label for="description">Location &amp; Description</label>
            <textarea id="description" name="description" class="form-control"
                      placeholder="Describe the issue and location clearly so our team can respond promptly..." required></textarea>
        </div>

        <button type="submit" class="btn btn-primary">
            <i class="fas fa-paper-plane"></i> Submit Report
        </button>
    </form>
</div>

<?php render_user_footer(); ?>
