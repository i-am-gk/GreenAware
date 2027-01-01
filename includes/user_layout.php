<?php
declare(strict_types=1);

/**
 * GreenAware — Shared User Portal Layout
 */

require_once __DIR__ . '/auth.php';

function render_user_header(string $pageTitle, string $activePage = '', bool $includeCharts = false): void
{
    $flash = get_flash();

    $sections = [
        [
            'id'    => 'overview',
            'icon'  => 'fas fa-home',
            'label' => 'Home',
            'items' => [
                ['key' => 'dashboard', 'label' => 'My Dashboard',     'href' => url('user/dashboard.php')],
                ['key' => 'about',     'label' => 'About GreenAware', 'href' => url('user/about.php')],
            ],
        ],
        [
            'id'    => 'profile',
            'icon'  => 'fas fa-user',
            'label' => 'My Profile',
            'items' => [
                ['key' => 'profile_view', 'label' => 'View Profile', 'href' => url('user/profile.php')],
                ['key' => 'profile_edit', 'label' => 'Edit Profile', 'href' => url('user/edit_profile.php')],
            ],
        ],
        [
            'id'    => 'activities',
            'icon'  => 'fas fa-tasks',
            'label' => 'Activities',
            'items' => [
                ['key' => 'my_activities',     'label' => 'My Activities',     'href' => url('user/my_activities.php')],
                ['key' => 'browse_activities', 'label' => 'Browse Activities', 'href' => url('user/activities.php')],
                ['key' => 'join_activity',     'label' => 'Take Part',         'href' => url('user/join_activity.php')],
            ],
        ],
        [
            'id'    => 'rewards',
            'icon'  => 'fas fa-gift',
            'label' => 'Rewards',
            'items' => [
                ['key' => 'my_rewards',   'label' => 'My Rewards',   'href' => url('user/my_rewards.php')],
                ['key' => 'view_rewards', 'label' => 'All Rewards',  'href' => url('user/rewards.php')],
            ],
        ],
        [
            'id'    => 'challenges',
            'icon'  => 'fas fa-trophy',
            'label' => 'Challenges',
            'items' => [
                ['key' => 'join_challenge', 'label' => 'Join Challenge',  'href' => url('user/join_challenge.php')],
                ['key' => 'my_challenges',  'label' => 'My Challenges',   'href' => url('user/my_challenges.php')],
                ['key' => 'challenges',     'label' => 'View Challenges', 'href' => url('user/challenges.php')],
            ],
        ],
        [
            'id'    => 'events',
            'icon'  => 'fas fa-calendar-alt',
            'label' => 'Events',
            'items' => [
                ['key' => 'events_calendar', 'label' => 'Event Calendar', 'href' => url('user/events.php')],
                ['key' => 'my_events',       'label' => 'My Events',      'href' => url('user/my_events.php')],
                ['key' => 'join_event',      'label' => 'Join Events',    'href' => url('user/join_event.php')],
            ],
        ],
        [
            'id'    => 'services',
            'icon'  => 'fas fa-file-alt',
            'label' => 'Community Reports',
            'items' => [
                ['key' => 'report_issue',  'label' => 'Report an Issue', 'href' => url('user/report_issue.php')],
                ['key' => 'report_status', 'label' => 'Report Status',   'href' => url('user/report_status.php')],
            ],
        ],
        [
            'id'    => 'notifications',
            'icon'  => 'fas fa-bell',
            'label' => 'Notifications',
            'items' => [
                ['key' => 'notifications', 'label' => 'View Notifications', 'href' => url('user/notifications.php')],
            ],
        ],
    ];
    ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($pageTitle) ?> | GreenAware</title>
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
            <h4>GreenAware<small>Member Portal</small></h4>
        </div>

        <a href="<?= e(url('user/dashboard.php')) ?>" class="brand-card">
            <i class="fas fa-globe-americas"></i>
            <div>
                <h4>GreenAware Community</h4>
                <span>Act Local, Impact Global</span>
            </div>
        </a>

        <nav class="sidebar-nav" aria-label="User navigation">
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
                    <i class="fas fa-user-circle"></i>
                    <span><?= e(current_user_name()) ?></span>
                    <span class="role-badge">Member</span>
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

function render_user_footer(): void
{
    ?>
    </main>
</div>
</body>
</html>
    <?php
}
