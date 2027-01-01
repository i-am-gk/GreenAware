<?php
declare(strict_types=1);

require_once __DIR__ . '/../includes/admin_layout.php';
require_once __DIR__ . '/../config/db.php';

require_admin();

// Fetch live platform KPI metrics
$totalUsers      = (int) $conn->query("SELECT COUNT(*) AS c FROM users WHERE role = 'user'")->fetch_assoc()['c'];
$totalActivities = (int) $conn->query("SELECT COUNT(*) AS c FROM activities")->fetch_assoc()['c'];
$totalEvents     = (int) $conn->query("SELECT COUNT(*) AS c FROM events")->fetch_assoc()['c'];
$openReports     = (int) $conn->query("SELECT COUNT(*) AS c FROM reports WHERE status <> 'Resolved'")->fetch_assoc()['c'];

$pointsRow = $conn->query("
    SELECT
        COALESCE((SELECT SUM(a.points) FROM user_activities ua INNER JOIN activities a ON a.activity_id = ua.activity_id), 0)
        + COALESCE((SELECT SUM(c.points_required) FROM user_challenges uc INNER JOIN challenges c ON c.challenge_id = uc.challenge_id), 0)
        AS total_points
")->fetch_assoc();
$totalPointsAwarded = (int) ($pointsRow['total_points'] ?? 0);

render_admin_header('Dashboard', 'dashboard', true);
?>

<div class="page-header">
    <div>
        <h1>Welcome back, <?= e(current_user_name()) ?></h1>
        <p>Live overview of GreenAware community sustainability impact and operations.</p>
    </div>
    <a href="<?= e(url('admin/make_announcement.php')) ?>" class="btn btn-primary">
        <i class="fas fa-bullhorn"></i> New Announcement
    </a>
</div>

<section class="kpi-grid">
    <div class="kpi-card">
        <div class="kpi-meta">
            <span>Community Members</span>
            <h3><?= number_format($totalUsers) ?></h3>
        </div>
        <div class="kpi-icon green"><i class="fas fa-users"></i></div>
    </div>

    <div class="kpi-card">
        <div class="kpi-meta">
            <span>Eco-Activities</span>
            <h3><?= number_format($totalActivities) ?></h3>
        </div>
        <div class="kpi-icon blue"><i class="fas fa-leaf"></i></div>
    </div>

    <div class="kpi-card">
        <div class="kpi-meta">
            <span>Scheduled Events</span>
            <h3><?= number_format($totalEvents) ?></h3>
        </div>
        <div class="kpi-icon amber"><i class="fas fa-calendar-check"></i></div>
    </div>

    <div class="kpi-card">
        <div class="kpi-meta">
            <span>Eco-Points Awarded</span>
            <h3><?= number_format($totalPointsAwarded) ?></h3>
        </div>
        <div class="kpi-icon green"><i class="fas fa-award"></i></div>
    </div>

    <div class="kpi-card">
        <div class="kpi-meta">
            <span>Open Issue Reports</span>
            <h3><?= number_format($openReports) ?></h3>
        </div>
        <div class="kpi-icon red"><i class="fas fa-flag"></i></div>
    </div>
</section>

<section class="banner-cards">
    <div class="highlight-card">
        <img src="<?= e(asset('images/earth-globe.png')) ?>" alt="Planet Earth illustration">
        <div>
            <h3>Did You Know?</h3>
            <p>Urban trees can cool neighborhood temperatures by up to 5&deg;C and absorb over 20 kg of CO<sub>2</sub> per year.</p>
        </div>
    </div>

    <div class="highlight-card">
        <img src="<?= e(asset('images/save-earth.png')) ?>" alt="Hands protecting Earth illustration">
        <div>
            <h3>Join Hands, Save Earth</h3>
            <p>Coordinate local clean-ups, challenges, and recycling drives to turn awareness into measurable action.</p>
        </div>
    </div>
</section>

<div id="dashboardChartsRoot" data-stats-url="<?= e(url('admin/api_stats.php')) ?>">
    <section class="hero-mission-grid">
        <div class="panel-card">
            <h3>Global Reach</h3>
            <p class="panel-subtitle">Interactive 3D Earth view</p>
            <div id="globeChart"></div>
        </div>

        <div class="panel-card mission-box">
            <h2>Our Mission at GreenAware</h2>
            <p>
                Our planet faces unprecedented challenges, from plastic pollution to deforestation, and meaningful
                progress starts at the community level. GreenAware empowers individuals and local groups to organize
                eco-activities, complete sustainability challenges, report environmental concerns, and celebrate
                measurable green impact together.
            </p>
        </div>
    </section>

    <section class="charts-grid">
        <div class="panel-card">
            <h3>Top Eco-Contributors (Live Points)</h3>
            <p class="panel-subtitle">Real-time member rankings from activity &amp; challenge participation</p>
            <div id="barChart"></div>
        </div>

        <div class="panel-card">
            <h3>Global Sustainability Focus Regions</h3>
            <p class="panel-subtitle">Key international conservation and climate-action priority zones</p>
            <div id="mapChart"></div>
        </div>
    </section>
</div>

<?php render_admin_footer(); ?>
