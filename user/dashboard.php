<?php
declare(strict_types=1);

require_once __DIR__ . '/../includes/user_layout.php';
require_once __DIR__ . '/../config/db.php';

require_login();

$userId = current_user_id();

// Personal activity points & count
$actStmt = $conn->prepare("
    SELECT COUNT(*) AS cnt, COALESCE(SUM(a.points), 0) AS pts
    FROM user_activities ua
    INNER JOIN activities a ON a.activity_id = ua.activity_id
    WHERE ua.user_id = ?
");
$actStmt->bind_param('i', $userId);
$actStmt->execute();
$actRow = $actStmt->get_result()->fetch_assoc();
$actStmt->close();

// Personal challenge points & count
$chStmt = $conn->prepare("
    SELECT COUNT(*) AS cnt, COALESCE(SUM(c.points_required), 0) AS pts
    FROM user_challenges uc
    INNER JOIN challenges c ON c.challenge_id = uc.challenge_id
    WHERE uc.user_id = ?
");
$chStmt->bind_param('i', $userId);
$chStmt->execute();
$chRow = $chStmt->get_result()->fetch_assoc();
$chStmt->close();

$activitiesJoined = (int) ($actRow['cnt'] ?? 0);
$challengesJoined = (int) ($chRow['cnt'] ?? 0);
$myPoints         = (int) ($actRow['pts'] ?? 0) + (int) ($chRow['pts'] ?? 0);

// Unlocked rewards count
$rewStmt = $conn->prepare('SELECT COUNT(*) AS cnt FROM rewards WHERE points_needed <= ?');
$rewStmt->bind_param('i', $myPoints);
$rewStmt->execute();
$rewardsUnlocked = (int) ($rewStmt->get_result()->fetch_assoc()['cnt'] ?? 0);
$rewStmt->close();

// Unread notifications count
$notStmt = $conn->prepare('SELECT COUNT(*) AS cnt FROM notifications WHERE user_id = ? AND is_read = 0');
$notStmt->bind_param('i', $userId);
$notStmt->execute();
$unreadNotifications = (int) ($notStmt->get_result()->fetch_assoc()['cnt'] ?? 0);
$notStmt->close();

render_user_header('My Dashboard', 'dashboard', true);
?>

<div class="page-header">
    <div>
        <h1>Welcome, <?= e(current_user_name()) ?>!</h1>
        <p>Track your personal eco-impact, unlock green rewards, and join community initiatives.</p>
    </div>
    <a href="<?= e(url('user/join_activity.php')) ?>" class="btn btn-primary">
        <i class="fas fa-plus-circle"></i> Take Part in Activity
    </a>
</div>

<section class="kpi-grid">
    <div class="kpi-card">
        <div class="kpi-meta">
            <span>My Eco-Points</span>
            <h3><?= number_format($myPoints) ?></h3>
        </div>
        <div class="kpi-icon green"><i class="fas fa-star"></i></div>
    </div>

    <div class="kpi-card">
        <div class="kpi-meta">
            <span>Activities Joined</span>
            <h3><?= number_format($activitiesJoined) ?></h3>
        </div>
        <div class="kpi-icon blue"><i class="fas fa-leaf"></i></div>
    </div>

    <div class="kpi-card">
        <div class="kpi-meta">
            <span>Challenges Joined</span>
            <h3><?= number_format($challengesJoined) ?></h3>
        </div>
        <div class="kpi-icon amber"><i class="fas fa-trophy"></i></div>
    </div>

    <div class="kpi-card">
        <div class="kpi-meta">
            <span>Rewards Unlocked</span>
            <h3><?= number_format($rewardsUnlocked) ?></h3>
        </div>
        <div class="kpi-icon green"><i class="fas fa-gift"></i></div>
    </div>

    <div class="kpi-card">
        <div class="kpi-meta">
            <span>Unread Alerts</span>
            <h3><?= number_format($unreadNotifications) ?></h3>
        </div>
        <div class="kpi-icon red"><i class="fas fa-bell"></i></div>
    </div>
</section>

<section class="banner-cards">
    <div class="highlight-card">
        <img src="<?= e(asset('images/earth-globe.png')) ?>" alt="Planet Earth illustration">
        <div>
            <h3>Did You Know?</h3>
            <p>Recycling a single aluminum can saves enough energy to power a laptop for over three hours.</p>
        </div>
    </div>

    <div class="highlight-card">
        <img src="<?= e(asset('images/save-earth.png')) ?>" alt="Hands protecting Earth illustration">
        <div>
            <h3>Join Hands, Save Earth</h3>
            <p>Every eco-activity and challenge brings you closer to your next sustainability reward tier.</p>
        </div>
    </div>
</section>

<div id="dashboardChartsRoot" data-stats-url="<?= e(url('user/api_stats.php')) ?>">
    <section class="hero-mission-grid">
        <div class="panel-card">
            <h3>Our Shared Planet</h3>
            <p class="panel-subtitle">Interactive 3D Earth view</p>
            <div id="globeChart"></div>
        </div>

        <div class="panel-card mission-box">
            <h2>Make Every Eco-Action Count</h2>
            <p>
                Whether you&rsquo;re planting trees, joining a riverbank clean-up, cutting single-use plastics, or
                reporting local environmental hazards, your actions inspire those around you. Explore upcoming
                community events and challenges to keep growing your GreenAware impact!
            </p>
        </div>
    </section>

    <section class="charts-grid">
        <div class="panel-card">
            <h3>Community Eco-Leaderboard (Live)</h3>
            <p class="panel-subtitle">See how your eco-points rank across active GreenAware members</p>
            <div id="barChart"></div>
        </div>

        <div class="panel-card">
            <h3>Global Sustainability Focus Regions</h3>
            <p class="panel-subtitle">Environmental priority areas inspiring GreenAware initiatives</p>
            <div id="mapChart"></div>
        </div>
    </section>
</div>

<?php render_user_footer(); ?>
