<?php
declare(strict_types=1);

require_once __DIR__ . '/../includes/user_layout.php';
require_once __DIR__ . '/../config/db.php';

require_login();

$userId = current_user_id();

$stmt = $conn->prepare('SELECT full_name, email, role, created_at FROM users WHERE id = ? LIMIT 1');
$stmt->bind_param('i', $userId);
$stmt->execute();
$profile = $stmt->get_result()->fetch_assoc();
$stmt->close();

$ptsStmt = $conn->prepare("
    SELECT
        COALESCE((SELECT SUM(a.points) FROM user_activities ua INNER JOIN activities a ON a.activity_id = ua.activity_id WHERE ua.user_id = ?), 0)
        + COALESCE((SELECT SUM(c.points_required) FROM user_challenges uc INNER JOIN challenges c ON c.challenge_id = uc.challenge_id WHERE uc.user_id = ?), 0)
        AS total_points
");
$ptsStmt->bind_param('ii', $userId, $userId);
$ptsStmt->execute();
$totalPoints = (int) ($ptsStmt->get_result()->fetch_assoc()['total_points'] ?? 0);
$ptsStmt->close();

render_user_header('My Profile', 'profile_view');
?>

<div class="page-header">
    <div>
        <h1>My Profile</h1>
        <p>Your GreenAware account information and impact summary.</p>
    </div>
    <a href="<?= e(url('user/edit_profile.php')) ?>" class="btn btn-primary">
        <i class="fas fa-user-edit"></i> Edit Profile
    </a>
</div>

<div class="form-card">
    <h2 style="margin-top:0; color:#1f2d3d;"><?= e($profile['full_name'] ?? current_user_name()) ?></h2>
    <p><strong>Email:</strong> <?= e($profile['email'] ?? current_user_email()) ?></p>
    <p><strong>Account Role:</strong> <span class="badge badge-green"><?= e(ucfirst((string) ($profile['role'] ?? 'user'))) ?></span></p>
    <p><strong>Member Since:</strong> <?= $profile ? e(date('F d, Y', strtotime((string) $profile['created_at']))) : '—' ?></p>
    <p><strong>Total Eco-Points:</strong> <span class="badge badge-amber"><?= number_format($totalPoints) ?> pts</span></p>
</div>

<?php render_user_footer(); ?>
