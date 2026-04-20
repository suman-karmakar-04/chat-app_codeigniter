<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $title; ?></title>
    <meta name="description" content="Create a free ChatApp account and start messaging instantly.">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?= base_url('assets/css/style.css'); ?>">
    <link rel="stylesheet" href="<?= base_url('assets/css/auth.css'); ?>">
</head>
<body class="auth-body">

<div class="auth-wrapper">
    <div class="auth-bg">
        <div class="blob blob-1"></div>
        <div class="blob blob-2"></div>
        <div class="blob blob-3"></div>
    </div>

    <div class="auth-card auth-card-wide">
        <div class="auth-logo">
            <div class="logo-icon">
                <svg width="34" height="34" viewBox="0 0 34 34" fill="none">
                    <path d="M17 2C8.716 2 2 8.164 2 15.75c0 3.86 1.7 7.34 4.44 9.81L5 30.5l5.56-1.64A15.58 15.58 0 0017 29.5c8.284 0 15-6.164 15-13.75S25.284 2 17 2z" fill="url(#grad2)" />
                    <defs>
                        <linearGradient id="grad2" x1="2" y1="2" x2="32" y2="32" gradientUnits="userSpaceOnUse">
                            <stop stop-color="#818cf8"/>
                            <stop offset="1" stop-color="#06b6d4"/>
                        </linearGradient>
                    </defs>
                </svg>
            </div>
            <span class="logo-text">ChatApp</span>
        </div>

        <h1 class="auth-title">Create account</h1>
        <p class="auth-subtitle">Join thousands having real conversations</p>

        <?php if ($error): ?>
            <div class="alert alert-error">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none"><circle cx="12" cy="12" r="10" stroke="currentColor" stroke-width="2"/><line x1="12" y1="8" x2="12" y2="12" stroke="currentColor" stroke-width="2" stroke-linecap="round"/><circle cx="12" cy="16" r="1" fill="currentColor"/></svg>
                <?= $error; ?>
            </div>
        <?php endif; ?>

        <?php if ($success): ?>
            <div class="alert alert-success">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none"><circle cx="12" cy="12" r="10" stroke="currentColor" stroke-width="2"/><path d="M8 12l3 3 5-5" stroke="currentColor" stroke-width="2" stroke-linecap="round"/></svg>
                <?= $success; ?>
            </div>
        <?php endif; ?>

        <form method="POST" action="<?= base_url('auth/register'); ?>" enctype="multipart/form-data" class="auth-form" id="regForm">
            <!-- Avatar Upload -->
            <div class="avatar-upload-wrap">
                <label for="avatar" class="avatar-upload-label" id="avatarLabel">
                    <div class="avatar-preview" id="avatarPreview">
                        <svg width="40" height="40" viewBox="0 0 24 24" fill="none"><path d="M20 21v-2a4 4 0 00-4-4H8a4 4 0 00-4 4v2" stroke="currentColor" stroke-width="1.5"/><circle cx="12" cy="7" r="4" stroke="currentColor" stroke-width="1.5"/></svg>
                    </div>
                    <span class="avatar-hint">Click to upload photo</span>
                </label>
                <input type="file" id="avatar" name="avatar" accept="image/*" style="display:none" onchange="previewAvatar(this)">
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label for="username">Username</label>
                    <div class="input-wrap">
                        <svg class="input-icon" width="18" height="18" viewBox="0 0 24 24" fill="none"><path d="M20 21v-2a4 4 0 00-4-4H8a4 4 0 00-4 4v2" stroke="currentColor" stroke-width="2" stroke-linecap="round"/><circle cx="12" cy="7" r="4" stroke="currentColor" stroke-width="2"/></svg>
                        <input type="text" id="username" name="username" placeholder="yourname" required
                               minlength="3" maxlength="30" value="<?= set_value('username'); ?>">
                    </div>
                </div>

                <div class="form-group">
                    <label for="email">Email</label>
                    <div class="input-wrap">
                        <svg class="input-icon" width="18" height="18" viewBox="0 0 24 24" fill="none"><path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z" stroke="currentColor" stroke-width="2"/><polyline points="22,6 12,13 2,6" stroke="currentColor" stroke-width="2"/></svg>
                        <input type="email" id="email" name="email" placeholder="you@example.com" required
                               value="<?= set_value('email'); ?>">
                    </div>
                </div>
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label for="reg_password">Password</label>
                    <div class="input-wrap">
                        <svg class="input-icon" width="18" height="18" viewBox="0 0 24 24" fill="none"><rect x="3" y="11" width="18" height="11" rx="2" stroke="currentColor" stroke-width="2"/><path d="M7 11V7a5 5 0 0110 0v4" stroke="currentColor" stroke-width="2" stroke-linecap="round"/></svg>
                        <input type="password" id="reg_password" name="password" placeholder="Min. 6 characters" required minlength="6">
                        <button type="button" class="toggle-pwd" onclick="togglePwd('reg_password')" aria-label="Toggle password">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z" stroke="currentColor" stroke-width="2"/><circle cx="12" cy="12" r="3" stroke="currentColor" stroke-width="2"/></svg>
                        </button>
                    </div>
                </div>

                <div class="form-group">
                    <label for="confirm_password">Confirm Password</label>
                    <div class="input-wrap">
                        <svg class="input-icon" width="18" height="18" viewBox="0 0 24 24" fill="none"><path d="M9 12l2 2 4-4" stroke="currentColor" stroke-width="2" stroke-linecap="round"/><rect x="3" y="11" width="18" height="11" rx="2" stroke="currentColor" stroke-width="2"/><path d="M7 11V7a5 5 0 0110 0v4" stroke="currentColor" stroke-width="2" stroke-linecap="round"/></svg>
                        <input type="password" id="confirm_password" name="confirm_password" placeholder="Repeat password" required>
                    </div>
                </div>
            </div>

            <button type="submit" class="btn-primary" id="regBtn">
                <span>Create Account</span>
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none"><path d="M12 5v14M5 12h14" stroke="currentColor" stroke-width="2" stroke-linecap="round"/></svg>
            </button>
        </form>

        <p class="auth-switch">
            Already have an account?
            <a href="<?= base_url('auth/login'); ?>">Sign in →</a>
        </p>
    </div>
</div>

<script>
function togglePwd(id) {
    const el = document.getElementById(id);
    el.type = el.type === 'password' ? 'text' : 'password';
}

function previewAvatar(input) {
    if (input.files && input.files[0]) {
        const reader = new FileReader();
        reader.onload = function(e) {
            const prev = document.getElementById('avatarPreview');
            prev.innerHTML = '<img src="' + e.target.result + '" alt="Avatar preview">';
        };
        reader.readAsDataURL(input.files[0]);
    }
}

document.getElementById('regForm').addEventListener('submit', function(e) {
    const p = document.getElementById('reg_password').value;
    const c = document.getElementById('confirm_password').value;
    if (p !== c) {
        e.preventDefault();
        alert('Passwords do not match!');
        return;
    }
    const btn = document.getElementById('regBtn');
    btn.innerHTML = '<span class="spinner"></span> Creating account…';
    btn.disabled = true;
});
</script>
</body>
</html>
