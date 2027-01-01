<?php
declare(strict_types=1);

require_once __DIR__ . '/../includes/admin_layout.php';
require_admin();

render_admin_header('About GreenAware', 'about');
?>

<div class="page-header">
    <div>
        <h1>About GreenAware</h1>
        <p>Community-driven environmental awareness, action tracking, and gamified rewards.</p>
    </div>
</div>

<div class="panel-card">
    <div class="about-grid">
        <div>
            <h2>Empowering Everyday Climate Action</h2>
            <p style="line-height:1.75; color:#455a64;">
                GreenAware is an interactive community engagement platform designed to raise awareness about
                environmental challenges and promote practical sustainability. By bringing together citizens,
                organizers, and administrators, GreenAware makes it simple to launch local initiatives and
                measure collective impact.
            </p>
            <ul style="line-height:1.9; color:#37474f; padding-left:20px;">
                <li><strong>Eco-Activities &amp; Challenges:</strong> Participate in tree plantation drives, recycling campaigns, and monthly sustainability sprints.</li>
                <li><strong>Gamified Reward Tiers:</strong> Earn points for verified participation and unlock eco-friendly rewards.</li>
                <li><strong>Community Events Calendar:</strong> Discover and register for upcoming workshops, clean-ups, and green expos.</li>
                <li><strong>Environmental Issue Reporting:</strong> Report local waste, recycling, or water concerns and track resolution status in real time.</li>
                <li><strong>Direct Announcements:</strong> Keep community members informed with timely admin notifications.</li>
            </ul>
        </div>
        <div>
            <img src="<?= e(asset('images/about-greenaware.png')) ?>" alt="GreenAware community logo">
        </div>
    </div>
</div>

<?php render_admin_footer(); ?>
