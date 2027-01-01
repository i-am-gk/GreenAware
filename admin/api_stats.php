<?php
declare(strict_types=1);

require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../config/db.php';

require_admin(true);

header('Content-Type: application/json; charset=utf-8');

$sql = "
    SELECT
        u.full_name AS label,
        COALESCE(act.activity_points, 0) + COALESCE(ch.challenge_points, 0) AS value
    FROM users u
    LEFT JOIN (
        SELECT ua.user_id, SUM(a.points) AS activity_points
        FROM user_activities ua
        INNER JOIN activities a ON a.activity_id = ua.activity_id
        GROUP BY ua.user_id
    ) act ON act.user_id = u.id
    LEFT JOIN (
        SELECT uc.user_id, SUM(c.points_required) AS challenge_points
        FROM user_challenges uc
        INNER JOIN challenges c ON c.challenge_id = uc.challenge_id
        GROUP BY uc.user_id
    ) ch ON ch.user_id = u.id
    WHERE u.role = 'user'
    HAVING value > 0
    ORDER BY value DESC, u.full_name ASC
    LIMIT 8
";

$result = $conn->query($sql);
$chart = [];
while ($row = $result->fetch_assoc()) {
    $chart[] = [
        'label' => (string) $row['label'],
        'value' => (int) $row['value'],
    ];
}

echo json_encode([
    'chartLabel' => 'Total Eco-Points',
    'chart'      => $chart,
], JSON_UNESCAPED_UNICODE);
