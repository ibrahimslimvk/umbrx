<?php
require_once __DIR__ . '/config/auth.php';

// Redirect if already logged in
if (is_logged_in()) {
    header('Location: dashboard.php');
    exit;
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!validate_csrf($_POST['csrf_token'] ?? '')) {
        $error = 'Invalid session. Please try again.';
    } else {
        $email = trim($_POST['email'] ?? '');
        $password = $_POST['password'] ?? '';

        if (empty($email) || empty($password)) {
            $error = 'Please fill in all fields.';
        } else {
            $result = login_user($email, $password);
            if ($result['success']) {
                header('Location: dashboard.php');
                exit;
            } else {
                $error = $result['error'];
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login — Umbrexa</title>
    <meta name="description" content="Login to your Umbrexa dashboard. Access your brand strategy, project insights, and client intelligence.">
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

<div class="auth-page">
    <div class="hero-bg"></div>
    <div class="hero-grid"></div>

    <div class="auth-container">
        <!-- Header -->
        <div class="auth-header">
            <a href="index.php" class="auth-logo" style="padding: 0;">
                <img src="assets/images/logo.png" alt="Umbrexa Logo" style="height: 43px; width: auto; border-radius: 4px;">
            </a>
        </div>

        <!-- Login Card -->
        <div class="auth-card auth-card-glow">
            <h1 class="auth-title">Welcome Back</h1>
            <p class="auth-subtitle">Access your strategic intelligence dashboard</p>

            <?php if ($error): ?>
            <div class="alert alert-error">
                <span>⚠</span> <?= htmlspecialchars($error) ?>
            </div>
            <?php endif; ?>

            <form method="POST" action="login.php" id="loginForm">
                <input type="hidden" name="csrf_token" value="<?= csrf_token() ?>">

                <div class="form-group">
                    <label class="form-label" for="login-email">
                        EMAIL <span class="required">*</span>
                    </label>
                    <input
                        type="email"
                        class="form-input"
                        id="login-email"
                        name="email"
                        placeholder="your@email.com"
                        value="<?= htmlspecialchars($_POST['email'] ?? '') ?>"
                        required
                        autocomplete="email"
                    >
                </div>

                <div class="form-group">
                    <label class="form-label" for="login-password">
                        PASSWORD <span class="required">*</span>
                    </label>
                    <div style="position: relative;">
                        <input
                            type="password"
                            class="form-input"
                            id="login-password"
                            name="password"
                            placeholder="••••••••"
                            required
                            autocomplete="current-password"
                            style="padding-right: 40px;"
                        >
                        <button type="button" class="toggle-password" style="position: absolute; right: 12px; top: 50%; transform: translateY(-50%); background: none; border: none; color: var(--gray-400); cursor: pointer; font-size: 14px;">◉</button>
                    </div>
                </div>

                <button type="submit" class="btn btn-primary btn-lg" style="width: 100%; justify-content: center; margin-top: 8px;">
                    Login →
                </button>
            </form>

            <div style="margin-top: 24px; text-align: center; border-top: 1px solid var(--gray-700); padding-top: 20px;">
                <span style="font-family: var(--font-mono); font-size: 11px; color: var(--gray-400);">
                    No account yet?
                </span>
                <a href="register.php" style="font-family: var(--font-mono); font-size: 11px; color: var(--cyan); text-decoration: none; margin-left: 4px;">
                    Start Your Project →
                </a>
            </div>
        </div>

        <!-- Bottom tagline -->
        <div style="text-align: center; margin-top: 24px;">
            <span style="font-family: var(--font-mono); font-size: 10px; color: var(--gray-600); letter-spacing: 0.06em;">
                STRATEGY FIRST · DESIGN SECOND · DATA IS OUR INSTINCT
            </span>
        </div>
    </div>
</div>

<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="assets/js/app.js"></script>
</body>
</html>
