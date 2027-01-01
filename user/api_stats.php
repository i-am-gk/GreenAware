<?php
declare(strict_types=1);

require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../config/db.php';

require_login(true);

header('Content-Type: application/json; charset=utf-8');

$userId = current_user_id();

// Top community contributors (highlighting the logged-in member)
$sql = "
    SELECT
        u.id,
        u.full_name,
        COALESCE(act.pts, 0) + COALESCE(ch.pts, 0) AS value
    FROM users u
    LEFT JOIN (
        SELECT ua.user_id, SUM(a.points) AS pts
        FROM user_activities ua
        INNER JOIN activities a ON a.activity_id = ua.activity_id
        GROUP BY ua.user_id
    ) act ON act.user_id = u.id
    LEFT JOIN (
        SELECT uc.user_id, SUM(c.points_required) AS pts
        FROM user_challenges uc
        INNER JOIN challenges c ON c.challenge_id = uc.challenge_id
        GROUP BY uc.user_id
    ) ch ON ch.user_id = u.id
    WHERE u.role = 'user'
    HAVING value > 0
    ORDER BY value DESC, u.full_name ASC
    LIMIT 8
";

$res = $conn->query($sql);
$chart = [];
while ($row = $res->fetch_assoc()) {
    $label = (string) $row['full_name'];
    if ((int) $row['id'] === $userId) {
        $label .= ' (You)';
    }
    $chart[] = [
        'label' => $label,
        'value' => (int) $row['value'],
    ];
}

echo json_encode([
    'chartLabel' => 'Community Eco-Points',
    'chart'      => $chart,
], JSON_UNESCAPED_UNICODE);
