<?php require_once __DIR__ . '/config/auth.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Umbrexa — The Architect of Certainty</title>
    <meta name="description" content="Umbrexa builds brands on solid strategic foundations — uniting business, psychology, and design to help entrepreneurs avoid risks, seize opportunities, and compete globally.">
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

<!-- ═══════════ NAVBAR ═══════════ -->
<nav class="navbar" id="navbar">
    <div class="navbar-inner">
        <a href="index.php" class="navbar-logo" style="padding: 0; outline: none;">
            <img src="assets/images/logo.png" alt="Umbrexa Logo" style="height: 43px; width: auto; border-radius: 4px; display: block;">
        </a>
        <button class="nav-toggle" id="navToggle">☰</button>
        <div class="navbar-links" id="navLinks">
            <a href="#about">About</a>
            <a href="#services">Services</a>
            <a href="#method">Method</a>
            <?php if (is_logged_in()): ?>
                <a href="dashboard.php">Dashboard</a>
                <a href="logout.php">Logout</a>
            <?php else: ?>
                <a href="login.php">Login</a>
                <a href="register.php" class="btn-primary">Start Project</a>
            <?php endif; ?>
        </div>
    </div>
</nav>

<!-- ═══════════ HERO ═══════════ -->
<section class="hero" id="hero">
    <div class="hero-bg"></div>
    <div class="hero-grid"></div>
    <div class="hero-scanline"></div>
    <div class="hero-cursor-glow" id="heroGlow"></div>
    <canvas class="hero-canvas" id="heroCanvas"></canvas>

    <div class="hero-content">
        <div class="hero-label">
            <span class="dot"></span>
            COMMERCIAL INTELLIGENCE · BRAND RISK MANAGEMENT
        </div>

        <h1 class="hero-title">
            THE ARCHITECT<br>OF <span>CERTAINTY</span>
        </h1>

        <p class="hero-subtitle">
            We protect your brand's money, experience, and future — with depth that others cannot reach. Strategy first. Design second. Every move has a calculation behind it.
        </p>

        <div class="hero-cta">
            <a href="register.php" class="btn btn-primary btn-lg">Start Your Project</a>
            <a href="#method" class="btn btn-ghost btn-lg">Explore Method</a>
        </div>

        <div class="hero-stats">
            <div class="hero-stat">
                <div class="hero-stat-value" style="color: var(--cyan);" data-count="7">0</div>
                <div class="hero-stat-label">STRATEGIC PHASES</div>
            </div>
            <div class="hero-stat">
                <div class="hero-stat-value" style="color: var(--green);" data-count="5">0</div>
                <div class="hero-stat-label">HUMAN GATES</div>
            </div>
            <div class="hero-stat">
                <div class="hero-stat-value" style="color: var(--white);" data-count="12">0</div>
                <div class="hero-stat-label">PROTECTION LAYERS</div>
        </div>
    </div>
</section>

<!-- ═══════════ ABOUT ═══════════ -->
<div class="section-divider"></div>
<section class="section" id="about">
    <div class="section-inner">
        <div class="section-label reveal">
            <span class="dot"></span>
            BRAND CORE SYSTEM
        </div>
        <h2 class="section-title reveal">Where Clarity Replaces Chaos</h2>
        <p class="section-desc reveal">
            Umbrexa is not a design agency. It is a Commercial Intelligence & Brand Risk Management center for brands aspiring to intelligent growth.
        </p>

        <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(320px, 1fr)); gap: 1px; background: var(--gray-700);">
            <div class="card reveal" style="border: none;">
                <div style="display: flex; align-items: center; gap: 8px; margin-bottom: 12px;">
                    <span class="tag tag-cyan">ESSENCE</span>
                </div>
                <h3 style="font-family: var(--font-heading); font-size: 16px; font-weight: 600; margin-bottom: 8px;">Strategic Protection</h3>
                <p style="font-family: var(--font-mono); font-size: 11px; color: var(--gray-200); line-height: 1.7;">
                    Where protection meets intelligence. "Umbre" — Shield, Protection. "Exa" — Infinite depth, Digital precision. Combined: Human protection + Technological intelligence = Calculated certainty.
                </p>
            </div>
            <div class="card reveal" style="border: none;">
                <div style="display: flex; align-items: center; gap: 8px; margin-bottom: 12px;">
                    <span class="tag tag-green">PROMISE</span>
                </div>
                <h3 style="font-family: var(--font-heading); font-size: 16px; font-weight: 600; margin-bottom: 8px;">We Eliminate the Cost of Chaos</h3>
                <p style="font-family: var(--font-mono); font-size: 11px; color: var(--gray-200); line-height: 1.7;">
                    Calculated decisions that take you away from losses and toward growth. We sell Certainty in a world full of probabilities. No promise we make cannot be measured or executed.
                </p>
            </div>
            <div class="card reveal" style="border: none;">
                <div style="display: flex; align-items: center; gap: 8px; margin-bottom: 12px;">
                    <span class="tag tag-yellow">MISSION</span>
                </div>
                <h3 style="font-family: var(--font-heading); font-size: 16px; font-weight: 600; margin-bottom: 8px;">From Chaos to Clarity</h3>
                <p style="font-family: var(--font-mono); font-size: 11px; color: var(--gray-200); line-height: 1.7;">
                    To deliver brand strategies rooted in deep analysis, true market understanding, and unconventional — but calculated — decision-making. Creating real transformation inside companies.
                </p>
            </div>
        </div>

        <!-- Brand Values -->
        <div style="margin-top: 40px;">
            <div class="section-label reveal">
                <span class="dot"></span>
                BRAND VALUES — BEHAVIORAL SYSTEM
            </div>
            <div style="display: grid; grid-template-columns: repeat(5, 1fr); gap: 1px; background: var(--gray-700); margin-top: 16px;">
                <?php
                $values = [
                    ['SMART', 'Psycho-behavioral analysis. Predict behavior. Act on evidence, not impressions.', 'var(--cyan)'],
                    ['CREATIVE', 'See what others cannot. Solutions that save money, time, and create impact.', 'var(--green)'],
                    ['SERIOUS', 'Full accountability with complete honesty. We manage money and futures.', 'var(--white)'],
                    ['FRIENDLY', 'Protective care. Honest advice with genuine concern. The painful truth.', 'var(--yellow)'],
                    ['PREMIUM', 'Elite standard. Selective clientele. High-quality — no imitation.', 'var(--cyan)'],
                ];
                foreach ($values as $v): ?>
                <div class="card reveal" style="border: none; text-align: center; padding: 20px 16px;">
                    <div style="font-family: var(--font-heading); font-size: 14px; font-weight: 700; color: <?= $v[2] ?>; letter-spacing: 0.06em; margin-bottom: 8px;"><?= $v[0] ?></div>
                    <p style="font-family: var(--font-mono); font-size: 10px; color: var(--gray-400); line-height: 1.6;"><?= $v[1] ?></p>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
</section>

<!-- ═══════════ SERVICES ═══════════ -->
<div class="section-divider"></div>
<section class="section" id="services" style="background: var(--gray-950);">
    <div class="section-inner">
        <div class="section-label reveal">
            <span class="dot"></span>
            PSM-7 SERVICE SYSTEM
        </div>
        <h2 class="section-title reveal">7 Phases of Strategic Protection</h2>
        <p class="section-desc reveal">
            We never sell design before strategy. You cannot build walls before testing the foundation. Each phase builds on the last.
        </p>

        <div class="service-grid reveal">
            <?php
            $services = [
                ['01', 'Brand Core Intelligence', 'Deep understanding before building. The complete diagnosis.', 'BIR-01'],
                ['02', 'Competitive Architecture', 'Build the differentiation map. Where do we stand?', 'DB-02'],
                ['03', 'Strategic Formula', 'Set the strategic formula. The core engine.', 'SFD-03'],
                ['04', 'Identity System', 'Design identity capable of protection and expansion.', 'UI-04'],
                ['05', 'Experience System', 'Advanced development and user experience engineering.', 'UXB-05'],
                ['06', 'Communication System', 'Install the voice layer. The language of authority.', 'CAM-06'],
                ['07', 'Growth Shield', 'Continuous protection and growth. Brand immunity.', 'BGS-07'],
            ];
            foreach ($services as $s): ?>
            <div class="service-card">
                <div class="service-number"><?= $s[0] ?></div>
                <div class="service-name"><?= $s[1] ?></div>
                <div class="service-desc"><?= $s[2] ?></div>
                <span class="service-tag"><?= $s[3] ?></span>
            </div>
            <?php endforeach; ?>
        </div>

        <!-- Callout -->
        <div style="margin-top: 1px; padding: 16px 20px; background: var(--gray-800); border-left: 2px solid var(--cyan);" class="reveal">
            <span style="font-family: var(--font-mono); font-size: 11px; color: var(--gray-100);">
                "We never sell design before strategy. You cannot build walls before testing the foundation." — Umbrexa Protocol
            </span>
        </div>
    </div>
</section>

<!-- ═══════════ METHOD ═══════════ -->
<div class="section-divider"></div>
<section class="section" id="method">
    <div class="section-inner">
        <div class="section-label reveal">
            <span class="dot"></span>
            UMBREXA METHOD™ — 7-STEP FRAMEWORK
        </div>
        <h2 class="section-title reveal">Engineered, Not Designed</h2>
        <p class="section-desc reveal">
            The Umbrexa Method is not a "style" — it is an engineering system that links every project to calculated certainty.
        </p>

        <div style="display: flex; flex-direction: column; gap: 0;" class="reveal">
            <?php
            $steps = [
                ['01', 'IMMERSION', 'Dive deep into the industry, environment, client psychology, and competitive landscape. Become an insider.'],
                ['02', 'EXTRACTION', 'Extract precise data — strengths, weaknesses, risks, opportunities, maturity level. Hard numbers, real sources.'],
                ['03', 'INTERPRETATION', 'Connect non-obvious dots. Find invisible patterns. See relationships others miss.'],
                ['04', 'DIAGNOSIS', 'Identify the REAL problem — identity? experience? internal culture? wrong direction? Root cause, not symptoms.'],
                ['05', 'DECISION DESIGN', 'Create unconventional — but calculated — decisions. Engineered solutions, not suggestions.'],
                ['06', 'STRATEGIC CLARITY', 'Deliver a clear, measurable plan with KPIs, timelines, and owners. No fantasy promises.'],
                ['07', 'EXPERIENCE ALIGNMENT', 'Align identity, customer experience, internal behavior, messaging, and tone across all touchpoints.'],
            ];
            foreach ($steps as $i => $s): ?>
            <div class="method-step">
                <div class="method-step-icon">
                    <span><?= $s[0] ?></span>
                </div>
                <div class="method-step-content">
                    <div class="method-step-name"><?= $s[1] ?></div>
                    <div class="method-step-desc"><?= $s[2] ?></div>
                </div>
            </div>
            <?php if ($i < count($steps) - 1): ?>
            <div class="method-connector"></div>
            <?php endif; endforeach; ?>
        </div>

        <!-- Decision Matrix -->
        <div style="margin-top: 48px;">
            <div class="section-label reveal">
                <span class="dot"></span>
                DECISION MATRIX — APPLIED TO EVERY RECOMMENDATION
            </div>
            <div style="display: grid; grid-template-columns: repeat(5, 1fr); gap: 1px; background: var(--gray-700); margin-top: 16px;" class="reveal">
                <?php
                $matrix = [
                    ['40%', 'Logic & Evidence', 'var(--cyan)'],
                    ['25%', 'Market Reality', 'var(--green)'],
                    ['20%', 'Behavioral Psychology', 'var(--yellow)'],
                    ['10%', 'Brand Personality Fit', 'var(--white)'],
                    ['5%', 'Creative Differentiation', 'var(--gray-200)'],
                ];
                foreach ($matrix as $m): ?>
                <div style="background: var(--gray-900); padding: 20px; text-align: center;">
                    <div style="font-family: var(--font-heading); font-size: 28px; font-weight: 700; color: <?= $m[2] ?>;"><?= $m[0] ?></div>
                    <div style="font-family: var(--font-mono); font-size: 10px; color: var(--gray-400); margin-top: 4px;"><?= $m[1] ?></div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
</section>

<!-- ═══════════ CTA ═══════════ -->
<div class="section-divider"></div>
<section class="section">
    <div class="section-inner">
        <div class="cta-section reveal">
            <div style="position: relative; z-index: 2;">
                <div style="display: inline-flex; align-items: center; gap: 8px; margin-bottom: 16px;">
                    <span style="width: 8px; height: 8px; background: var(--cyan); animation: pulse-cyan 1.5s infinite;"></span>
                    <span style="font-family: var(--font-mono); font-size: 11px; color: var(--cyan); letter-spacing: 0.08em;">READY TO BEGIN</span>
                </div>
                <h2 style="font-family: var(--font-heading); font-size: 32px; font-weight: 700; margin-bottom: 8px;">Your Brand Deserves Protection<br>Before Exposure</h2>
                <p style="font-family: var(--font-mono); font-size: 12px; color: var(--gray-400); max-width: 500px; margin: 0 auto 28px; line-height: 1.7;">
                    Start with a complete strategic diagnosis. Tell us about your business, your market, and your vision. We'll show you what you cannot see.
                </p>
                <div style="display: flex; align-items: center; justify-content: center; gap: 12px;">
                    <a href="register.php" class="btn btn-primary btn-lg">Start Your Project →</a>
                    <a href="login.php" class="btn btn-ghost btn-lg">Login</a>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- ═══════════ FOOTER ═══════════ -->
<footer class="footer">
    <div class="footer-inner">
        <div>
            <div class="footer-brand" style="margin-bottom: 24px;">
                <img src="assets/images/logo.png" alt="Umbrexa" style="height: 43px; width: auto; border-radius: 4px;">
            </div>
            <p class="footer-tagline">
                Built to Endure. Designed to Compete.<br>
                Where Strategy Protects — and Opportunity Begins.
            </p>
            <div style="margin-top: 16px;">
                <span class="tag">STRATEGY-FIRST</span>
            </div>
        </div>
        <div>
            <div class="footer-heading">NAVIGATE</div>
            <a href="#about" class="footer-link">About</a>
            <a href="#services" class="footer-link">Services</a>
            <a href="#method" class="footer-link">Method</a>
            <a href="register.php" class="footer-link">Start Project</a>
        </div>
        <div>
            <div class="footer-heading">SYSTEM</div>
            <a href="login.php" class="footer-link">Login</a>
            <a href="register.php" class="footer-link">Register</a>
            <a href="dashboard.php" class="footer-link">Dashboard</a>
        </div>
    </div>
    <div class="footer-bottom" style="padding: 20px 24px 0;">
        <span class="footer-copy">© <?= date('Y') ?> Umbrexa · Strategic Intelligence · Confidential</span>
        <span class="footer-copy">The Architect of Certainty</span>
    </div>
</footer>

<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="assets/js/app.js"></script>
</body>
</html>
