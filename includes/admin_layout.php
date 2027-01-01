<?php
declare(strict_types=1);

/**
 * GreenAware — Shared Admin Portal Layout
 */

require_once __DIR__ . '/auth.php';

function render_admin_header(string $pageTitle, string $activePage = '', bool $includeCharts = false): void
{
    $flash = get_flash();

    $sections = [
        [
            'id'    => 'overview',
            'icon'  => 'fas fa-tachometer-alt',
            'label' => 'Overview',
            'items' => [
                ['key' => 'dashboard', 'label' => 'Dashboard', 'href' => url('admin/dashboard.php')],
                ['key' => 'about',     'label' => 'About GreenAware', 'href' => url('admin/about.php')],
            ],
        ],
        [
            'id'    => 'users',
            'icon'  => 'fas fa-users',
            'label' => 'Users',
            'items' => [
                ['key' => 'users_list',   'label' => 'View All Users', 'href' => url('admin/users.php')],
                ['key' => 'users_edit',   'label' => 'Update User',    'href' => url('admin/edit_user.php')],
                ['key' => 'users_delete', 'label' => 'Remove User',    'href' => url('admin/delete_users.php')],
            ],
        ],
        [
            'id'    => 'monitor',
            'icon'  => 'fas fa-user-check',
            'label' => 'Monitor',
            'items' => [
                ['key' => 'monitor_activities', 'label' => 'Monitor Activities', 'href' => url('admin/monitor_activities.php')],
                ['key' => 'monitor_events',     'label' => 'Monitor Events',     'href' => url('admin/monitor_events.php')],
            ],
        ],
        [
            'id'    => 'activities',
            'icon'  => 'fas fa-tasks',
            'label' => 'Activities',
            'items' => [
                ['key' => 'activities_view',   'label' => 'View Activities',   'href' => url('admin/activities.php')],
                ['key' => 'activities_add',    'label' => 'Add Activity',      'href' => url('admin/add_activity.php')],
                ['key' => 'activities_manage', 'label' => 'Manage Activities', 'href' => url('admin/manage_activities.php')],
            ],
        ],
        [
            'id'    => 'rewards',
            'icon'  => 'fas fa-gift',
            'label' => 'Rewards',
            'items' => [
                ['key' => 'rewards_view',   'label' => 'View Rewards',   'href' => url('admin/rewards.php')],
                ['key' => 'rewards_add',    'label' => 'Add Reward',     'href' => url('admin/add_reward.php')],
                ['key' => 'rewards_manage', 'label' => 'Manage Rewards', 'href' => url('admin/manage_rewards.php')],
            ],
        ],
        [
            'id'    => 'challenges',
            'icon'  => 'fas fa-trophy',
            'label' => 'Challenges',
            'items' => [
                ['key' => 'challenges_view',   'label' => 'View Challenges',   'href' => url('admin/challenges.php')],
                ['key' => 'challenges_add',    'label' => 'Add Challenge',     'href' => url('admin/add_challenge.php')],
                ['key' => 'challenges_manage', 'label' => 'Manage Challenges', 'href' => url('admin/manage_challenges.php')],
            ],
        ],
        [
            'id'    => 'events',
            'icon'  => 'fas fa-calendar-alt',
            'label' => 'Events',
            'items' => [
                ['key' => 'events_view',   'label' => 'View Events',   'href' => url('admin/events.php')],
                ['key' => 'events_add',    'label' => 'Add Event',     'href' => url('admin/add_event.php')],
                ['key' => 'events_manage', 'label' => 'Manage Events', 'href' => url('admin/manage_events.php')],
            ],
        ],
        [
            'id'    => 'reports',
            'icon'  => 'fas fa-chart-line',
            'label' => 'Reports & Analytics',
            'items' => [
                ['key' => 'reports_list',        'label' => 'Issue Reports',       'href' => url('admin/reports.php')],
                ['key' => 'points_distribution', 'label' => 'Points Distribution', 'href' => url('admin/points_distribution.php')],
                ['key' => 'active_users',        'label' => 'Active Users',        'href' => url('admin/active_users.php')],
            ],
        ],
        [
            'id'    => 'notifications',
            'icon'  => 'fas fa-bell',
            'label' => 'Notifications',
            'items' => [
                ['key' => 'notifications_view', 'label' => 'View Notifications', 'href' => url('admin/notifications.php')],
                ['key' => 'announcements_new',  'label' => 'Make Announcement',  'href' => url('admin/make_announcement.php')],
            ],
        ],
    ];
    ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($pageTitle) ?> | GreenAware Admin</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <link rel="stylesheet" href="<?= e(asset('css/dashboard.css')) ?>">
    <?php if ($includeCharts): ?>
        <script src="https://cdn.amcharts.com/lib/5/index.js"></script>
        <script src="https://cdn.amcharts.com/lib/5/themes/Animated.js"></script>
        <script src="https://cdn.amcharts.com/lib/5/map.js"></script>
        <script src="https://cdn.amcharts.com/lib/5/geodata/worldLow.js"></script>
        <script src="https://cdn.amcharts.com/lib/5/xy.js"></script>
    <?php endif; ?>
    <script src="<?= e(asset('js/dashboard.js')) ?>" defer></script>
</head>
<body>
<div class="layout-wrapper">
    <aside class="sidebar">
        <div class="sidebar-header">
            <i class="fas fa-leaf"></i>
            <h4>GreenAware<small>Admin Control Panel</small></h4>
        </div>

        <a href="<?= e(url('admin/dashboard.php')) ?>" class="brand-card">
            <i class="fas fa-seedling"></i>
            <div>
                <h4>GreenAware Hub</h4>
                <span>Sustainability Admin</span>
            </div>
        </a>

        <nav class="sidebar-nav" aria-label="Admin navigation">
            <?php foreach ($sections as $section): ?>
                <?php
                $isSectionActive = false;
                foreach ($section['items'] as $item) {
                    if ($item['key'] === $activePage) {
                        $isSectionActive = true;
                        break;
                    }
                }
                ?>
                <div class="sidebar-item<?= $isSectionActive ? ' open' : '' ?>">
                    <button type="button" class="sidebar-btn">
                        <span class="btn-label">
                            <i class="<?= e($section['icon']) ?>"></i>
                            <span><?= e($section['label']) ?></span>
                        </span>
                        <i class="fas fa-chevron-down"></i>
                    </button>
                    <div class="dropdown">
                        <?php foreach ($section['items'] as $item): ?>
                            <a href="<?= e($item['href']) ?>" class="<?= $item['key'] === $activePage ? 'active' : '' ?>">
                                <?= e($item['label']) ?>
                            </a>
                        <?php endforeach; ?>
                    </div>
                </div>
            <?php endforeach; ?>
        </nav>
    </aside>

    <main class="main-content">
        <header class="topbar">
            <div class="search-container">
                <i class="fas fa-search"></i>
                <input type="search" id="globalSearchInput" placeholder="Filter records on this page..." aria-label="Filter records">
            </div>

            <div class="topbar-user">
                <div class="user-pill">
                    <i class="fas fa-user-shield"></i>
                    <span><?= e(current_user_name()) ?></span>
                    <span class="role-badge">Admin</span>
                </div>
                <form method="POST" action="<?= e(url('logout.php')) ?>" class="inline-form">
                    <?= csrf_field() ?>
                    <button type="submit" class="btn-logout-top">
                        <i class="fas fa-sign-out-alt"></i> Logout
                    </button>
                </form>
            </div>
        </header>

        <?php if ($flash): ?>
            <?php
            $flashType = in_array($flash['type'], ['success', 'error', 'info'], true) ? $flash['type'] : 'info';
            $flashIcon = $flashType === 'success' ? 'fa-check-circle' : ($flashType === 'error' ? 'fa-exclamation-triangle' : 'fa-info-circle');
            ?>
            <div class="flash-alert flash-<?= e($flashType) ?>" role="alert">
                <i class="fas <?= e($flashIcon) ?>"></i>
                <span><?= e($flash['message']) ?></span>
            </div>
        <?php endif; ?>
    <?php
}

function render_admin_footer(): void
{
    ?>
    </main>
</div>
</body>
</html>
    <?php
}
