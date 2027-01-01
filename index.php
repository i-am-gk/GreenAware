<?php
declare(strict_types=1);

require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/config/db.php';

$errorMessage = '';
$openModal = '';

if (isset($_GET['auth']) && in_array($_GET['auth'], ['login', 'signup'], true)) {
    $openModal = (string) $_GET['auth'];
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();

    $email    = trim((string) ($_POST['email'] ?? ''));
    $password = (string) ($_POST['password'] ?? '');

    if ($email === '' || $password === '') {
        $errorMessage = 'Please enter both your email address and password.';
        $openModal = 'login';
    } else {
        $stmt = $conn->prepare('SELECT id, full_name, email, password_hash, role FROM users WHERE email = ? LIMIT 1');
        $stmt->bind_param('s', $email);
        $stmt->execute();
        $result = $stmt->get_result();
        $user = $result->fetch_assoc();
        $stmt->close();

        if ($user && password_verify($password, (string) $user['password_hash'])) {
            session_regenerate_id(true);
            $_SESSION['user_id']   = (int) $user['id'];
            $_SESSION['full_name'] = (string) $user['full_name'];
            $_SESSION['email']     = (string) $user['email'];
            $_SESSION['role']      = (string) $user['role'];

            if ($user['role'] === 'admin') {
                redirect('admin/dashboard.php');
            }
            redirect('user/dashboard.php');
        }

        $errorMessage = 'Invalid email or password. Please try again.';
        $openModal = 'login';
    }
}

$flash = get_flash();
if ($flash && $openModal === '') {
    $openModal = 'login';
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>GreenAware — Community Environmental Engagement Platform</title>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Material+Symbols+Rounded:opsz,wght,FILL,GRAD@48,400,0,0">
    <link rel="stylesheet" href="<?= e(asset('css/landing.css')) ?>">
    <script src="<?= e(asset('js/landing.js')) ?>" defer></script>
</head>
<body data-open-modal="<?= e($openModal) ?>">
    <header>
        <nav class="navbar">
            <a href="<?= e(url('index.php')) ?>" class="logo">
                <img src="<?= e(asset('images/logo.png')) ?>" alt="GreenAware logo">
                <h2>GreenAware</h2>
            </a>
            <span class="nav-tagline">A Community Environmental Engagement Platform</span>
            <?php if (is_logged_in()): ?>
                <a class="login-btn" href="<?= e(url(is_admin() ? 'admin/dashboard.php' : 'user/dashboard.php')) ?>" style="text-decoration:none;">
                    Open Dashboard
                </a>
            <?php else: ?>
                <button type="button" class="login-btn" data-open-auth="login">LOG IN / SIGN UP</button>
            <?php endif; ?>
        </nav>
    </header>

    <main class="hero">
        <div class="hero-badge">
            <span>Community Sustainability Network</span>
        </div>
        <h1>Welcome to <span>GreenAware</span></h1>
        <p class="subtitle">Empowering Communities to Act, Track Impact &amp; Earn Eco-Rewards</p>
        <p class="quote">&ldquo;Nature is priceless, let&rsquo;s not lose it.&rdquo;</p>

        <div class="hero-actions">
            <?php if (is_logged_in()): ?>
                <a class="btn-hero-primary" href="<?= e(url(is_admin() ? 'admin/dashboard.php' : 'user/dashboard.php')) ?>" style="text-decoration:none;">
                    Go to My Dashboard
                </a>
            <?php else: ?>
                <button type="button" class="btn-hero-primary" data-open-auth="signup">Join the Movement</button>
                <button type="button" class="btn-hero-secondary" data-open-auth="login">Member / Admin Login</button>
            <?php endif; ?>
        </div>
    </main>

    <div class="blur-bg-overlay"></div>

    <div class="form-popup">
        <span class="close-btn material-symbols-rounded" role="button" aria-label="Close modal">close</span>

        <!-- Login Form -->
        <div class="form-box login">
            <div class="form-details">
                <div>
                    <h2>Welcome Back</h2>
                    <p>Log in to track your eco-activities, join challenges, and unlock green rewards.</p>
                </div>
                <p>Together, small sustainable actions create lasting planetary impact.</p>
            </div>
            <div class="form-content">
                <h2>LOGIN</h2>

                <?php if ($flash): ?>
                    <div class="alert alert-<?= $flash['type'] === 'success' ? 'success' : 'error' ?>">
                        <?= e($flash['message']) ?>
                    </div>
                <?php endif; ?>

                <?php if ($errorMessage !== ''): ?>
                    <div class="alert alert-error"><?= e($errorMessage) ?></div>
                <?php endif; ?>

                <form action="<?= e(url('index.php')) ?>" method="POST" autocomplete="on">
                    <?= csrf_field() ?>
                    <div class="input-field">
                        <input type="email" name="email" placeholder=" " required>
                        <label>Email Address</label>
                    </div>
                    <div class="input-field">
                        <input type="password" name="password" placeholder=" " required>
                        <label>Password</label>
                    </div>
                    <button type="submit">Log In</button>
                </form>

                <div class="bottom-link">
                    Don&rsquo;t have an account?
                    <a href="#" id="signup-link">Sign Up</a>
                </div>

                <div class="demo-hint">
                    <strong>Demo Accounts:</strong><br>
                    Admin: <code>admin@greenaware.local</code> / <code>Admin@123</code><br>
                    User: <code>user@greenaware.local</code> / <code>User@123</code>
                </div>
            </div>
        </div>

        <!-- Signup Form -->
        <div class="form-box signup">
            <div class="form-details">
                <div>
                    <h2>Create Account</h2>
                    <p>Become part of a growing community dedicated to a cleaner, greener planet.</p>
                </div>
                <p>Earn eco-points for planting trees, recycling drives, and environmental challenges.</p>
            </div>
            <div class="form-content">
                <h2>SIGN UP</h2>

                <?php if ($flash && $openModal === 'signup'): ?>
                    <div class="alert alert-<?= $flash['type'] === 'success' ? 'success' : 'error' ?>">
                        <?= e($flash['message']) ?>
                    </div>
                <?php endif; ?>

                <form action="<?= e(url('signup.php')) ?>" method="POST" autocomplete="off">
                    <?= csrf_field() ?>
                    <div class="input-field">
                        <input type="text" name="full_name" placeholder=" " minlength="2" maxlength="120" required>
                        <label>Full Name</label>
                    </div>
                    <div class="input-field">
                        <input type="email" name="email" placeholder=" " maxlength="190" required>
                        <label>Email Address</label>
                    </div>
                    <div class="input-field">
                        <input type="password" name="password" placeholder=" " minlength="6" required>
                        <label>Create Password (min 6 chars)</label>
                    </div>
                    <div class="policy-text">
                        <input type="checkbox" id="policy" name="terms" required>
                        <label for="policy">I agree to the GreenAware Community Guidelines</label>
                    </div>
                    <button type="submit">Create Account</button>
                </form>

                <div class="bottom-link">
                    Already have an account?
                    <a href="#" id="login-link">Log In</a>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
