<?php
declare(strict_types=1);

require_once __DIR__ . '/../includes/user_layout.php';
require_login();

render_user_header('About GreenAware', 'about');
?>

<div class="page-header">
    <div>
        <h1>About GreenAware</h1>
        <p>Community-driven environmental awareness, action tracking, and eco-rewards.</p>
    </div>
</div>

<div class="panel-card">
    <div class="about-grid">
        <div>
            <h2>Protecting Our Planet Together</h2>
            <p style="line-height:1.75; color:#455a64;">
                GreenAware brings environmentally conscious citizens together to take real, measurable action
                toward a cleaner, greener future. Participate in community-led eco-activities, take on monthly
                sustainability challenges, and unlock rewards as your positive footprint grows.
            </p>
            <ul style="line-height:1.9; color:#37474f; padding-left:20px;">
                <li><strong>Eco-Activities:</strong> Plant trees, run recycling drives, and join clean-up campaigns.</li>
                <li><strong>Monthly Challenges:</strong> Build lasting sustainable habits and earn bonus points.</li>
                <li><strong>Rewards System:</strong> Automatically unlock eco-friendly rewards based on your points.</li>
                <li><strong>Issue Reporting:</strong> Flag local environmental issues and track admin updates.</li>
            </ul>
            <p style="margin-top:18px;">
                <a href="<?= e(url('user/activities.php')) ?>" class="btn btn-primary">
                    <i class="fas fa-leaf"></i> Explore Eco-Activities
                </a>
            </p>
        </div>
        <div>
            <img src="<?= e(asset('images/about-greenaware.png')) ?>" alt="GreenAware logo illustration">
        </div>
    </div>
</div>

<?php render_user_footer(); ?>
