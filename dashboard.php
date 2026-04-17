<?php
require_once __DIR__ . '/config/auth.php';
require_auth();

$welcome = isset($_GET['welcome']);
$userName = $_SESSION['user_name'] ?? 'User';
$userEmail = $_SESSION['user_email'] ?? '';
$userId = $_SESSION['user_id'] ?? 0;

// Check if user has completed questionnaire
$db = getDB();
$stmt = $db->prepare("SELECT id, created_at FROM client_responses WHERE user_id = ?");
$stmt->execute([$userId]);
$hasResponses = $stmt->fetch();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard — Umbrexa</title>
    <meta name="description" content="Your Umbrexa strategic intelligence dashboard.">
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

<div class="dashboard-layout">

    <!-- ═══════════ NAVBAR ═══════════ -->
    <nav class="navbar" id="navbar" style="position: relative;">
        <div class="navbar-inner">
            <a href="index.php" class="navbar-logo" style="padding: 0; outline: none;">
                <img src="assets/images/logo.png" alt="Umbrexa Logo" style="height: 43px; width: auto; border-radius: 4px; display: block;">
            </a>
            <div class="navbar-links" style="display: flex;">
                <a href="index.php">Home</a>
                <span style="font-family: var(--font-mono); font-size: 11px; color: var(--gray-400); display: flex; align-items: center; padding: 0 8px;">
                    <?= htmlspecialchars($userName) ?>
                </span>
                <a href="logout.php" class="btn-primary">Logout</a>
            </div>
        </div>
    </nav>

    <!-- ═══════════ DASHBOARD CONTENT ═══════════ -->
    <div class="dashboard-content" style="padding-top: 32px;">

        <?php if ($welcome): ?>
        <div class="alert alert-success" style="margin-bottom: 24px;">
            <span>✓</span> Welcome to Umbrexa, <?= htmlspecialchars($userName) ?>. Your account has been created and your responses have been recorded.
        </div>
        <?php endif; ?>

        <!-- Welcome Card -->
        <div class="dashboard-welcome animate-fadeIn">
            <div style="position: relative; z-index: 2;">
                <div style="display: flex; align-items: center; gap: 10px; margin-bottom: 8px;">
                    <span style="width: 8px; height: 8px; background: var(--cyan); animation: pulse-cyan 1.5s infinite;"></span>
                    <span style="font-family: var(--font-mono); font-size: 11px; color: var(--cyan); letter-spacing: 0.08em;">STRATEGIC INTELLIGENCE DASHBOARD</span>
                </div>
                <h1 style="font-family: var(--font-heading); font-size: 32px; font-weight: 700; margin-bottom: 8px;">
                    Welcome, <?= htmlspecialchars($userName) ?>
                </h1>
                <p style="font-family: var(--font-mono); font-size: 12px; color: var(--gray-400); margin-bottom: 20px; max-width: 600px;">
                    Your brand intelligence portal is ready. This is where strategy protects — and opportunity begins. Every decision here is calculated, every recommendation data-backed.
                </p>
                <div style="display: flex; gap: 8px; flex-wrap: wrap;">
                    <span class="tag tag-green">ACCOUNT ACTIVE</span>
                    <?php if ($hasResponses): ?>
                    <span class="tag tag-green">QUESTIONNAIRE COMPLETE</span>
                    <?php else: ?>
                    <span class="tag tag-yellow">QUESTIONNAIRE PENDING</span>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <!-- Stats Grid -->
        <div class="dashboard-grid animate-fadeIn" style="animation-delay: 0.2s;">
            <div class="dashboard-card">
                <div class="dashboard-card-value" style="color: var(--cyan);">01</div>
                <div class="dashboard-card-label">ACTIVE PROJECT</div>
            </div>
            <div class="dashboard-card">
                <div class="dashboard-card-value" style="color: var(--green);"><?= $hasResponses ? '37' : '0' ?></div>
                <div class="dashboard-card-label">RESPONSES RECORDED</div>
            </div>
            <div class="dashboard-card">
                <div class="dashboard-card-value" style="color: var(--yellow);">—</div>
                <div class="dashboard-card-label">RESEARCH STATUS</div>
            </div>
            <div class="dashboard-card">
                <div class="dashboard-card-value" style="color: var(--white);">—</div>
                <div class="dashboard-card-label">BRAND SCORE</div>
            </div>
        </div>

        <!-- Project Timeline -->
        <div style="margin-top: 24px;" class="animate-fadeIn" style="animation-delay: 0.4s;">
            <div style="display: flex; align-items: center; gap: 10px; margin-bottom: 16px;">
                <span style="font-family: var(--font-heading); font-size: 16px; font-weight: 600; letter-spacing: 0.04em;">Project Pipeline</span>
                <span class="tag">PSM-7 FRAMEWORK</span>
            </div>

            <div style="display: flex; flex-direction: column; gap: 1px; background: var(--gray-700);">
                <?php
                $phases = [
                    ['01', 'Brand Core Intelligence', 'Deep understanding before building', $hasResponses ? 'INITIATED' : 'PENDING', $hasResponses ? 'var(--cyan)' : 'var(--gray-400)'],
                    ['02', 'Competitive Architecture', 'Build the differentiation map', 'QUEUED', 'var(--gray-400)'],
                    ['03', 'Strategic Formula', 'Set the strategic core formula', 'QUEUED', 'var(--gray-400)'],
                    ['04', 'Identity System', 'Design identity for protection & expansion', 'QUEUED', 'var(--gray-400)'],
                    ['05', 'Experience System', 'Advanced UX development', 'QUEUED', 'var(--gray-400)'],
                    ['06', 'Communication System', 'Install the voice layer', 'QUEUED', 'var(--gray-400)'],
                    ['07', 'Growth Shield', 'Continuous protection & growth', 'QUEUED', 'var(--gray-400)'],
                ];
                foreach ($phases as $p): ?>
                <div style="background: var(--gray-900); padding: 16px 20px; display: flex; align-items: center; justify-content: space-between;">
                    <div style="display: flex; align-items: center; gap: 14px;">
                        <div style="width: 28px; height: 28px; background: <?= $p[3] === 'INITIATED' ? 'var(--cyan)' : 'var(--gray-700)' ?>; display: flex; align-items: center; justify-content: center;">
                            <span style="font-family: var(--font-mono); font-size: 10px; color: <?= $p[3] === 'INITIATED' ? 'var(--black)' : 'var(--gray-400)' ?>; font-weight: 500;"><?= $p[0] ?></span>
                        </div>
                        <div>
                            <div style="font-family: var(--font-heading); font-size: 14px; font-weight: 600; color: <?= $p[3] === 'INITIATED' ? 'var(--white)' : 'var(--gray-400)' ?>;"><?= $p[1] ?></div>
                            <div style="font-family: var(--font-mono); font-size: 10px; color: var(--gray-600);"><?= $p[2] ?></div>
                        </div>
                    </div>
                    <div class="badge" style="color: <?= $p[4] ?>;">
                        <span class="badge-dot" style="background: <?= $p[4] ?>; <?= $p[3] === 'INITIATED' ? 'animation: pulse-cyan 1.5s infinite;' : '' ?>"></span>
                        <?= $p[3] ?>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>

        <!-- Account Info Card -->
        <div style="margin-top: 24px; display: grid; grid-template-columns: 1fr 1fr; gap: 1px; background: var(--gray-700);">
            <div style="background: var(--gray-900); padding: 24px;">
                <div style="font-family: var(--font-heading); font-size: 14px; font-weight: 600; margin-bottom: 12px;">Account Details</div>
                <div style="display: flex; flex-direction: column; gap: 8px;">
                    <div style="display: flex; gap: 12px;">
                        <span style="font-family: var(--font-mono); font-size: 10px; color: var(--gray-400); width: 60px;">NAME</span>
                        <span style="font-family: var(--font-mono); font-size: 11px; color: var(--white);"><?= htmlspecialchars($userName) ?></span>
                    </div>
                    <div style="display: flex; gap: 12px;">
                        <span style="font-family: var(--font-mono); font-size: 10px; color: var(--gray-400); width: 60px;">EMAIL</span>
                        <span style="font-family: var(--font-mono); font-size: 11px; color: var(--white);"><?= htmlspecialchars($userEmail) ?></span>
                    </div>
                    <div style="display: flex; gap: 12px;">
                        <span style="font-family: var(--font-mono); font-size: 10px; color: var(--gray-400); width: 60px;">STATUS</span>
                        <span class="badge" style="color: var(--green);"><span class="badge-dot" style="background: var(--green);"></span> ACTIVE</span>
                    </div>
                </div>
            </div>
            <div style="background: var(--gray-900); padding: 24px;">
                <div style="font-family: var(--font-heading); font-size: 14px; font-weight: 600; margin-bottom: 12px;">Quick Actions</div>
                <div style="display: flex; flex-direction: column; gap: 8px;">
                    <a href="index.php" class="btn btn-ghost btn-sm" style="justify-content: flex-start;">← Back to Website</a>
                    <a href="logout.php" class="btn btn-ghost btn-sm" style="justify-content: flex-start; border-color: rgba(255, 59, 59, 0.25); color: var(--red);">Logout</a>
                </div>
            </div>
        </div>

        <!-- Umbrexa Callout -->
        <div style="margin-top: 24px; padding: 16px 20px; background: var(--gray-800); border-left: 2px solid var(--cyan);">
            <span style="font-family: var(--font-mono); font-size: 11px; color: var(--gray-200);">
                "We don't create brands. We engineer them." — Every move has a calculation behind it. Stability before creativity, always.
            </span>
        </div>

    </div>

    <!-- Footer -->
    <div style="border-top: 1px solid var(--gray-700); padding: 16px 24px; margin-top: auto;">
        <div style="max-width: 1100px; margin: 0 auto; display: flex; justify-content: space-between;">
            <span style="font-family: var(--font-mono); font-size: 10px; color: var(--gray-600);">© <?= date('Y') ?> Umbrexa · Strategic Intelligence</span>
            <span style="font-family: var(--font-mono); font-size: 10px; color: var(--gray-600);">The Architect of Certainty</span>
        </div>
    </div>

</div>

<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="assets/js/app.js"></script>
</body>
</html>
