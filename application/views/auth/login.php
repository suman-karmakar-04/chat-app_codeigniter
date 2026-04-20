<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $title; ?></title>
    <meta name="description" content="Sign in to ChatApp – fast, real-time messaging built with CodeIgniter.">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?= base_url('assets/css/style.css'); ?>">
    <link rel="stylesheet" href="<?= base_url('assets/css/auth.css'); ?>">
</head>
<body class="auth-body">

<div class="auth-wrapper">
    <!-- Animated Background -->
    <div class="auth-bg">
        <div class="blob blob-1"></div>
        <div class="blob blob-2"></div>
        <div class="blob blob-3"></div>
    </div>

    <div class="auth-card">
        <!-- Logo -->
        <div class="auth-logo">
            <div class="logo-icon">
                <svg width="34" height="34" viewBox="0 0 34 34" fill="none">
                    <path d="M17 2C8.716 2 2 8.164 2 15.75c0 3.86 1.7 7.34 4.44 9.81L5 30.5l5.56-1.64A15.58 15.58 0 0017 29.5c8.284 0 15-6.164 15-13.75S25.284 2 17 2z" fill="url(#grad)" />
                    <defs>
                        <linearGradient id="grad" x1="2" y1="2" x2="32" y2="32" gradientUnits="userSpaceOnUse">
                            <stop stop-color="#818cf8"/>
                            <stop offset="1" stop-color="#06b6d4"/>
                        </linearGradient>
                    </defs>
                </svg>
            </div>
            <span class="logo-text">ChatApp</span>
        </div>

        <h1 class="auth-title">Welcome back</h1>
        <p class="auth-subtitle">Sign in to continue your conversations</p>

        <?php if ($error): ?>
            <div class="alert alert-error">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none"><circle cx="12" cy="12" r="10" stroke="currentColor" stroke-width="2"/><line x1="12" y1="8" x2="12" y2="12" stroke="currentColor" stroke-width="2" stroke-linecap="round"/><circle cx="12" cy="16" r="1" fill="currentColor"/></svg>
                <?= $error; ?>
            </div>
        <?php endif; ?>

        <form method="POST" action="<?= base_url('auth/login'); ?>" class="auth-form" id="loginForm">
            <div class="form-group">
                <label for="login">Username or Email</label>
                <div class="input-wrap">
                    <svg class="input-icon" width="18" height="18" viewBox="0 0 24 24" fill="none"><path d="M20 21v-2a4 4 0 00-4-4H8a4 4 0 00-4 4v2" stroke="currentColor" stroke-width="2" stroke-linecap="round"/><circle cx="12" cy="7" r="4" stroke="currentColor" stroke-width="2"/></svg>
                    <input type="text" id="login" name="login" placeholder="Enter your username or email" required autocomplete="username"
                           value="<?= set_value('login'); ?>">
                </div>
            </div>

            <div class="form-group">
                <label for="password">Password</label>
                <div class="input-wrap">
                    <svg class="input-icon" width="18" height="18" viewBox="0 0 24 24" fill="none"><rect x="3" y="11" width="18" height="11" rx="2" stroke="currentColor" stroke-width="2"/><path d="M7 11V7a5 5 0 0110 0v4" stroke="currentColor" stroke-width="2" stroke-linecap="round"/></svg>
                    <input type="password" id="password" name="password" placeholder="Enter your password" required autocomplete="current-password">
                    <button type="button" class="toggle-pwd" onclick="togglePwd('password')" aria-label="Toggle password">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z" stroke="currentColor" stroke-width="2"/><circle cx="12" cy="12" r="3" stroke="currentColor" stroke-width="2"/></svg>
                    </button>
                </div>
            </div>

            <button type="submit" class="btn-primary" id="loginBtn">
                <span>Sign In</span>
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none"><path d="M5 12h14M12 5l7 7-7 7" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>
            </button>
        </form>

        <p class="auth-switch">
            Don't have an account?
            <a href="<?= base_url('auth/register'); ?>">Create one →</a>
        </p>

        <!-- Demo credentials -->
        <div class="demo-hint">
            <strong>Demo:</strong> alice / password (or bob, carol)
        </div>
    </div>
</div>

<script>
function togglePwd(id) {
    const el = document.getElementById(id);
    el.type = el.type === 'password' ? 'text' : 'password';
}
document.getElementById('loginForm').addEventListener('submit', function() {
    const btn = document.getElementById('loginBtn');
    btn.innerHTML = '<span class="spinner"></span> Signing in…';
    btn.disabled = true;
});
</script>
</body>
</html>
