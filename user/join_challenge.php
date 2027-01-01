<?php
declare(strict_types=1);

require_once __DIR__ . '/../includes/user_layout.php';
require_once __DIR__ . '/../config/db.php';

require_login();

$userId = current_user_id();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();

    $challengeId = (int) ($_POST['challenge_id'] ?? 0);
    $returnTo    = (string) ($_POST['redirect_to'] ?? 'user/join_challenge.php');
    if (!in_array($returnTo, ['user/join_challenge.php', 'user/challenges.php'], true)) {
        $returnTo = 'user/join_challenge.php';
    }

    if ($challengeId <= 0) {
        set_flash('error', 'Please select a valid challenge.');
        redirect($returnTo);
    }

    $checkStmt = $conn->prepare('SELECT 1 FROM user_challenges WHERE user_id = ? AND challenge_id = ? LIMIT 1');
    $checkStmt->bind_param('ii', $userId, $challengeId);
    $checkStmt->execute();
    $alreadyJoined = $checkStmt->get_result()->num_rows > 0;
    $checkStmt->close();

    if ($alreadyJoined) {
        set_flash('info', 'You are already participating in this challenge.');
    } else {
        $insStmt = $conn->prepare('INSERT INTO user_challenges (user_id, challenge_id) VALUES (?, ?)');
        $insStmt->bind_param('ii', $userId, $challengeId);
        $insStmt->execute();
        $insStmt->close();
        set_flash('success', 'Successfully joined the challenge! Keep up the great eco-work.');
    }

    redirect($returnTo);
}

$challenges = [];
$res = $conn->query('SELECT challenge_id, challenge_name, points_required FROM challenges ORDER BY start_date ASC');
while ($row = $res->fetch_assoc()) {
    $challenges[] = $row;
}

render_user_header('Join Challenge', 'join_challenge');
?>

<div class="page-header">
    <div>
        <h1>Join an Environmental Challenge</h1>
        <p>Choose an active sustainability challenge and start earning bonus points.</p>
    </div>
</div>

<div class="form-card">
    <form method="POST" action="<?= e(url('user/join_challenge.php')) ?>">
        <?= csrf_field() ?>

        <div class="form-group">
            <label for="challenge_id">Select Challenge</label>
            <select name="challenge_id" id="challenge_id" class="form-control" required>
                <option value="">-- Choose a Challenge --</option>
                <?php foreach ($challenges as $ch): ?>
                    <option value="<?= (int) $ch['challenge_id'] ?>">
                        <?= e($ch['challenge_name']) ?> (+<?= (int) $ch['points_required'] ?> pts)
                    </option>
                <?php endforeach; ?>
            </select>
        </div>

        <button type="submit" class="btn btn-primary">
            <i class="fas fa-trophy"></i> Join Challenge
        </button>
    </form>
</div>

<?php render_user_footer(); ?>
