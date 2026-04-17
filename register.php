<?php
require_once __DIR__ . '/config/auth.php';

// Redirect if already logged in
if (is_logged_in()) {
    header('Location: dashboard.php');
    exit;
}

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!validate_csrf($_POST['csrf_token'] ?? '')) {
        $error = 'Invalid session. Please try again.';
    } else {
        $full_name = trim($_POST['full_name'] ?? '');
        $email = trim($_POST['email'] ?? '');
        $password = $_POST['password'] ?? '';
        $password_confirm = $_POST['password_confirm'] ?? '';

        // Validate account fields
        if (empty($full_name) || empty($email) || empty($password)) {
            $error = 'Please fill in all required account fields.';
        } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $error = 'Please enter a valid email address.';
        } elseif (strlen($password) < 8) {
            $error = 'Password must be at least 8 characters.';
        } elseif ($password !== $password_confirm) {
            $error = 'Passwords do not match.';
        } else {
            // Register user
            $result = register_user($full_name, $email, $password);
            if ($result['success']) {
                // Save questionnaire responses
                $channels = [];
                if (!empty($_POST['q27_social'])) $channels[] = 'Social Media';
                if (!empty($_POST['q27_website'])) $channels[] = 'Website';
                if (!empty($_POST['q27_referrals'])) $channels[] = 'Referrals';
                if (!empty($_POST['q27_ads'])) $channels[] = 'Paid Ads';
                if (!empty($_POST['q27_sales'])) $channels[] = 'Sales Team';
                if (!empty($_POST['q27_other'])) $channels[] = 'Other';

                $models = [];
                if (!empty($_POST['q28_b2c'])) $models[] = 'B2C';
                if (!empty($_POST['q28_b2b'])) $models[] = 'B2B';
                if (!empty($_POST['q28_both'])) $models[] = 'Both';
                if (!empty($_POST['q28_subscriptions'])) $models[] = 'Subscriptions';
                if (!empty($_POST['q28_custom'])) $models[] = 'Custom Projects';
                if (!empty($_POST['q28_products'])) $models[] = 'Ready Products';

                $needs = [];
                if (!empty($_POST['q31_identity'])) $needs[] = 'Visual Identity';
                if (!empty($_POST['q31_strategy'])) $needs[] = 'Full Strategy';
                if (!empty($_POST['q31_launch'])) $needs[] = 'Launch Plan';
                if (!empty($_POST['q31_content'])) $needs[] = 'Content & Tone';
                if (!empty($_POST['q31_consulting'])) $needs[] = 'Marketing Consulting';
                if (!empty($_POST['q31_all'])) $needs[] = 'All of the Above';

                $data = [
                    'q1_company_name'       => $_POST['q1_company_name'] ?? null,
                    'q1_name_final'         => $_POST['q1_name_final'] ?? null,
                    'q2_what_you_do'        => $_POST['q2_what_you_do'] ?? null,
                    'q3_current_stage'      => $_POST['q3_current_stage'] ?? null,
                    'q3_years_operating'    => $_POST['q3_years_operating'] ?? null,
                    'q4_why_this_project'   => $_POST['q4_why_this_project'] ?? null,
                    'q5_problem_solving'    => $_POST['q5_problem_solving'] ?? null,
                    'q6_achievements'       => $_POST['q6_achievements'] ?? null,
                    'q7_visual_identity'    => $_POST['q7_visual_identity'] ?? null,
                    'q8_ideal_client'       => $_POST['q8_ideal_client'] ?? null,
                    'q9_decision_moment'    => $_POST['q9_decision_moment'] ?? null,
                    'q10_hesitation_reason' => $_POST['q10_hesitation_reason'] ?? null,
                    'q11_top5_common'       => $_POST['q11_top5_common'] ?? null,
                    'q12_multiple_types'    => $_POST['q12_multiple_types'] ?? null,
                    'q13_competitors'       => $_POST['q13_competitors'] ?? null,
                    'q14_why_choose_competitor' => $_POST['q14_why_choose_competitor'] ?? null,
                    'q15_why_choose_you'    => $_POST['q15_why_choose_you'] ?? null,
                    'q16_market_gap'        => $_POST['q16_market_gap'] ?? null,
                    'q17_pricing_position'  => $_POST['q17_pricing_position'] ?? null,
                    'q18_brands_you_admire' => $_POST['q18_brands_you_admire'] ?? null,
                    'q19_brand_as_person'   => $_POST['q19_brand_as_person'] ?? null,
                    'q20_three_traits'      => $_POST['q20_three_traits'] ?? null,
                    'q20_unwanted_trait'    => $_POST['q20_unwanted_trait'] ?? null,
                    'q21_first_60_seconds'  => $_POST['q21_first_60_seconds'] ?? null,
                    'q21_after_one_week'    => $_POST['q21_after_one_week'] ?? null,
                    'q22_formal_friendly'   => $_POST['q22_formal_friendly'] ?? 5,
                    'q22_simple_premium'    => $_POST['q22_simple_premium'] ?? 5,
                    'q22_local_global'      => $_POST['q22_local_global'] ?? 5,
                    'q22_emotional_rational'=> $_POST['q22_emotional_rational'] ?? 5,
                    'q22_calm_bold'         => $_POST['q22_calm_bold'] ?? 5,
                    'q23_visual_preference' => $_POST['q23_visual_preference'] ?? null,
                    'q23_visual_avoid'      => $_POST['q23_visual_avoid'] ?? null,
                    'q24_three_year_vision' => $_POST['q24_three_year_vision'] ?? null,
                    'q25_one_year_goal'     => $_POST['q25_one_year_goal'] ?? null,
                    'q26_current_blocker'   => $_POST['q26_current_blocker'] ?? null,
                    'q27_client_channels'   => implode(', ', $channels),
                    'q28_business_model'    => implode(', ', $models),
                    'q29_why_brand_now'     => $_POST['q29_why_brand_now'] ?? null,
                    'q30_success_definition'=> $_POST['q30_success_definition'] ?? null,
                    'q31_services_needed'   => implode(', ', $needs),
                    'q32_decision_makers'   => $_POST['q32_decision_makers'] ?? null,
                    'q33_budget_status'     => $_POST['q33_budget_status'] ?? null,
                    'q33_budget_amount'     => $_POST['q33_budget_amount'] ?? null,
                    'q34_deadline'          => $_POST['q34_deadline'] ?? null,
                    'q35_work_style'        => $_POST['q35_work_style'] ?? null,
                    'q36_existing_materials'=> $_POST['q36_existing_materials'] ?? null,
                    'q37_additional_notes'  => $_POST['q37_additional_notes'] ?? null,
                ];

                save_client_responses($result['user_id'], $data);
                header('Location: dashboard.php?welcome=1');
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
    <title>Start Your Project — Umbrexa</title>
    <meta name="description" content="Begin your brand strategy journey with Umbrexa. Complete the client intelligence form and let us engineer your certainty.">
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

<div class="auth-page" style="align-items: flex-start; padding-top: 48px; padding-bottom: 48px;">
    <div class="hero-bg"></div>
    <div class="hero-grid"></div>

    <div class="auth-container wide">
        <!-- Header -->
        <div class="auth-header">
            <a href="index.php" class="auth-logo" style="padding: 0;">
                <img src="assets/images/logo.png" alt="Umbrexa Logo" style="height: 43px; width: auto; border-radius: 4px;">
            </a>
        </div>

        <!-- Progress Bar -->
        <div class="progress-bar-container">
            <div class="progress-steps">
                <div class="progress-step"></div>
                <div class="progress-step"></div>
                <div class="progress-step"></div>
                <div class="progress-step"></div>
                <div class="progress-step"></div>
                <div class="progress-step"></div>
                <div class="progress-step"></div>
            </div>
            <div class="progress-labels">
                <span class="progress-label">Account</span>
                <span class="progress-label">Entity</span>
                <span class="progress-label">People</span>
                <span class="progress-label">Arena</span>
                <span class="progress-label">Personality</span>
                <span class="progress-label">Ambition</span>
                <span class="progress-label">Together</span>
            </div>
        </div>

        <!-- Registration Card -->
        <div class="auth-card">

            <?php if ($error): ?>
            <div class="alert alert-error">
                <span>⚠</span> <?= htmlspecialchars($error) ?>
            </div>
            <?php endif; ?>

            <form method="POST" action="register.php" id="registerForm">
                <input type="hidden" name="csrf_token" value="<?= csrf_token() ?>">

                <!-- ═══════════ STEP 0: ACCOUNT ═══════════ -->
                <div class="form-step">
                    <div class="step-header">
                        <div class="step-label">STEP 01 OF 07</div>
                        <h2 class="step-title">Create Your Account</h2>
                        <p class="step-desc">Before we begin the diagnosis, let's set up your secure access.</p>
                    </div>

                    <div class="form-group">
                        <label class="form-label" for="full_name">FULL NAME <span class="required">*</span></label>
                        <input type="text" class="form-input" id="full_name" name="full_name" placeholder="Your full name" required>
                    </div>

                    <div class="form-group">
                        <label class="form-label" for="email">EMAIL <span class="required">*</span></label>
                        <input type="email" class="form-input" id="email" name="email" placeholder="your@email.com" required>
                    </div>

                    <div class="form-group">
                        <label class="form-label" for="password">PASSWORD <span class="required">*</span></label>
                        <div style="position: relative;">
                            <input type="password" class="form-input" id="password" name="password" placeholder="Minimum 8 characters" required minlength="8" style="padding-right: 40px;">
                            <button type="button" class="toggle-password" style="position: absolute; right: 12px; top: 50%; transform: translateY(-50%); background: none; border: none; color: var(--gray-400); cursor: pointer; font-size: 14px;">◉</button>
                        </div>
                        <div class="form-hint">Minimum 8 characters</div>
                    </div>

                    <div class="form-group">
                        <label class="form-label" for="password_confirm">CONFIRM PASSWORD <span class="required">*</span></label>
                        <input type="password" class="form-input" id="password_confirm" name="password_confirm" placeholder="Re-enter password" required>
                    </div>

                    <div class="step-actions">
                        <a href="login.php" class="btn btn-ghost">← Already have an account</a>
                        <button type="button" class="btn btn-primary btn-next">Continue →</button>
                    </div>
                </div>

                <!-- ═══════════ STEP 1: THE ENTITY (Q1-Q7) ═══════════ -->
                <div class="form-step">
                    <div class="step-header">
                        <div class="step-label">STEP 02 OF 07 · CLIENT INTELLIGENCE FORM</div>
                        <h2 class="step-title">The Entity</h2>
                        <p class="step-desc">Before we build anything — we need to understand everything. No wrong answers. Honesty = better results.</p>
                    </div>

                    <!-- Q1 -->
                    <div class="form-group">
                        <label class="form-label">1. What is your company or project name? <span class="required">*</span></label>
                        <input type="text" class="form-input" name="q1_company_name" placeholder="Company / Project name" required>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Is the name final or under consideration?</label>
                        <select class="form-select" name="q1_name_final">
                            <option value="">Select...</option>
                            <option value="Final">Final — not changing</option>
                            <option value="Under consideration">Under consideration</option>
                            <option value="Open to suggestions">Open to suggestions</option>
                        </select>
                    </div>

                    <!-- Q2 -->
                    <div class="form-group">
                        <label class="form-label">2. In one sentence — what do you do, and for whom specifically?</label>
                        <textarea class="form-textarea" name="q2_what_you_do" placeholder="We provide [product/service] for [specific audience]..."></textarea>
                    </div>

                    <!-- Q3 -->
                    <div class="form-group">
                        <label class="form-label">3. Where are you now?</label>
                        <div style="display: flex; flex-direction: column; gap: 6px;">
                            <label class="form-check">
                                <input type="radio" name="q3_current_stage" value="Idea / Founding Stage">
                                <span class="form-check-label">Idea / Founding stage</span>
                            </label>
                            <label class="form-check">
                                <input type="radio" name="q3_current_stage" value="Startup — less than 1 year">
                                <span class="form-check-label">Startup — less than 1 year</span>
                            </label>
                            <label class="form-check">
                                <input type="radio" name="q3_current_stage" value="Established company">
                                <span class="form-check-label">Established company (specify years below)</span>
                            </label>
                            <label class="form-check">
                                <input type="radio" name="q3_current_stage" value="Rebranding existing brand">
                                <span class="form-check-label">Rebuilding / rebranding an existing brand</span>
                            </label>
                        </div>
                        <input type="text" class="form-input" name="q3_years_operating" placeholder="If established, how many years?" style="margin-top: 8px;">
                    </div>

                    <!-- Q4 -->
                    <div class="form-group">
                        <label class="form-label">4. What made you start THIS project specifically — and not any other?</label>
                        <textarea class="form-textarea" name="q4_why_this_project" placeholder="The real motivation behind this venture..."></textarea>
                    </div>

                    <!-- Q5 -->
                    <div class="form-group">
                        <label class="form-label">5. What problem has nobody solved yet — that you came to solve?</label>
                        <textarea class="form-textarea" name="q5_problem_solving" placeholder="The gap in the market you're addressing..."></textarea>
                    </div>

                    <!-- Q6 -->
                    <div class="form-group">
                        <label class="form-label">6. What is the most notable thing you've achieved so far? (Even if it seems small)</label>
                        <textarea class="form-textarea" name="q6_achievements" placeholder="First sale, prototype, partnership, recognition..."></textarea>
                    </div>

                    <!-- Q7 -->
                    <div class="form-group">
                        <label class="form-label">7. Do you have an existing visual identity?</label>
                        <div style="display: flex; flex-direction: column; gap: 6px;">
                            <label class="form-check">
                                <input type="radio" name="q7_visual_identity" value="No — starting from scratch">
                                <span class="form-check-label">No — starting from scratch</span>
                            </label>
                            <label class="form-check">
                                <input type="radio" name="q7_visual_identity" value="Yes — represents us well">
                                <span class="form-check-label">Yes — represents us well</span>
                            </label>
                            <label class="form-check">
                                <input type="radio" name="q7_visual_identity" value="Yes — doesn't represent us">
                                <span class="form-check-label">Yes — but doesn't represent us as we want</span>
                            </label>
                        </div>
                    </div>

                    <div class="step-actions">
                        <button type="button" class="btn btn-ghost btn-prev">← Back</button>
                        <button type="button" class="btn btn-primary btn-next">Continue →</button>
                    </div>
                </div>

                <!-- ═══════════ STEP 2: THE PEOPLE (Q8-Q12) ═══════════ -->
                <div class="form-step">
                    <div class="step-header">
                        <div class="step-label">STEP 03 OF 07 · CLIENT INTELLIGENCE FORM</div>
                        <h2 class="step-title">The People</h2>
                        <p class="step-desc">Tell us about the humans who interact with your brand. Understanding them is the foundation of everything.</p>
                    </div>

                    <!-- Q8 -->
                    <div class="form-group">
                        <label class="form-label">8. Describe your ideal client as if they were someone you know personally</label>
                        <textarea class="form-textarea" name="q8_ideal_client" placeholder="Their job, mindset, fears, ambitions, daily challenges..." style="min-height: 100px;"></textarea>
                        <div class="form-hint">Think about their work, thinking patterns, fears, and aspirations</div>
                    </div>

                    <!-- Q9 -->
                    <div class="form-group">
                        <label class="form-label">9. What is THE moment that makes them decide: "Now, not later"?</label>
                        <textarea class="form-textarea" name="q9_decision_moment" placeholder="The trigger that converts interest into action..."></textarea>
                    </div>

                    <!-- Q10 -->
                    <div class="form-group">
                        <label class="form-label">10. What makes them hesitate before buying or signing up?</label>
                        <textarea class="form-textarea" name="q10_hesitation_reason" placeholder="Price concerns, trust issues, alternatives, timing..."></textarea>
                    </div>

                    <!-- Q11 -->
                    <div class="form-group">
                        <label class="form-label">11. If you gathered your best 5 clients in a room — what would they have in common?</label>
                        <textarea class="form-textarea" name="q11_top5_common" placeholder="Shared traits, behaviors, values, or demographics..."></textarea>
                    </div>

                    <!-- Q12 -->
                    <div class="form-group">
                        <label class="form-label">12. Do you have multiple types of clients that require different approaches? Describe them briefly.</label>
                        <textarea class="form-textarea" name="q12_multiple_types" placeholder="Segment A: ... / Segment B: ... / etc."></textarea>
                    </div>

                    <div class="step-actions">
                        <button type="button" class="btn btn-ghost btn-prev">← Back</button>
                        <button type="button" class="btn btn-primary btn-next">Continue →</button>
                    </div>
                </div>

                <!-- ═══════════ STEP 3: THE ARENA (Q13-Q18) ═══════════ -->
                <div class="form-step">
                    <div class="step-header">
                        <div class="step-label">STEP 04 OF 07 · CLIENT INTELLIGENCE FORM</div>
                        <h2 class="step-title">The Arena</h2>
                        <p class="step-desc">Your competitive landscape. Honest answers here lead to stronger positioning later.</p>
                    </div>

                    <!-- Q13 -->
                    <div class="form-group">
                        <label class="form-label">13. Who provides what you provide — or something close? (Name 2-3)</label>
                        <textarea class="form-textarea" name="q13_competitors" placeholder="Competitor 1: ...&#10;Competitor 2: ...&#10;Competitor 3: ..."></textarea>
                    </div>

                    <!-- Q14 -->
                    <div class="form-group">
                        <label class="form-label">14. If a client chose your competitor instead of you — what's the most likely reason? (Be honest)</label>
                        <textarea class="form-textarea" name="q14_why_choose_competitor" placeholder="Price, reputation, features, convenience..."></textarea>
                    </div>

                    <!-- Q15 -->
                    <div class="form-group">
                        <label class="form-label">15. And if they chose YOU — what made them do that?</label>
                        <textarea class="form-textarea" name="q15_why_choose_you" placeholder="Your unique advantage, relationship, quality..."></textarea>
                    </div>

                    <!-- Q16 -->
                    <div class="form-group">
                        <label class="form-label">16. What gap in the market has nobody filled yet?</label>
                        <textarea class="form-textarea" name="q16_market_gap" placeholder="The opportunity you see that others don't..."></textarea>
                    </div>

                    <!-- Q17 -->
                    <div class="form-group">
                        <label class="form-label">17. Where do you position yourself in terms of pricing?</label>
                        <div style="display: flex; flex-direction: column; gap: 6px;">
                            <label class="form-check">
                                <input type="radio" name="q17_pricing_position" value="Lowest in market">
                                <span class="form-check-label">Lowest price in the market</span>
                            </label>
                            <label class="form-check">
                                <input type="radio" name="q17_pricing_position" value="Mid-range">
                                <span class="form-check-label">Mid-range pricing</span>
                            </label>
                            <label class="form-check">
                                <input type="radio" name="q17_pricing_position" value="Above average">
                                <span class="form-check-label">Above average</span>
                            </label>
                            <label class="form-check">
                                <input type="radio" name="q17_pricing_position" value="Premium / Elite">
                                <span class="form-check-label">Premium / Elite</span>
                            </label>
                        </div>
                    </div>

                    <!-- Q18 -->
                    <div class="form-group">
                        <label class="form-label">18. What companies do you admire and wish your brand could resemble? (From any industry — explain why)</label>
                        <textarea class="form-textarea" name="q18_brands_you_admire" placeholder="Brand name: reason... / Brand name: reason..."></textarea>
                    </div>

                    <div class="step-actions">
                        <button type="button" class="btn btn-ghost btn-prev">← Back</button>
                        <button type="button" class="btn btn-primary btn-next">Continue →</button>
                    </div>
                </div>

                <!-- ═══════════ STEP 4: PERSONALITY (Q19-Q23) ═══════════ -->
                <div class="form-step">
                    <div class="step-header">
                        <div class="step-label">STEP 05 OF 07 · CLIENT INTELLIGENCE FORM</div>
                        <h2 class="step-title">The Personality</h2>
                        <p class="step-desc">If your brand were a person — how would it walk, talk, and make people feel?</p>
                    </div>

                    <!-- Q19 -->
                    <div class="form-group">
                        <label class="form-label">19. If your company walked into a room as a person — how would you describe their entrance?</label>
                        <textarea class="form-textarea" name="q19_brand_as_person" placeholder="Confident and quiet? Loud and energetic? Warm and approachable?"></textarea>
                    </div>

                    <!-- Q20 -->
                    <div class="form-group">
                        <label class="form-label">20. The three traits you want people to associate with your name:</label>
                        <input type="text" class="form-input" name="q20_three_traits" placeholder="Trait 1, Trait 2, Trait 3" style="margin-bottom: 10px;">
                        <label class="form-label">And the ONE trait you never want associated with you:</label>
                        <input type="text" class="form-input" name="q20_unwanted_trait" placeholder="The trait you reject completely">
                    </div>

                    <!-- Q21 -->
                    <div class="form-group">
                        <label class="form-label">21. How do you want your client to feel in the first 60 seconds of interacting with you?</label>
                        <textarea class="form-textarea" name="q21_first_60_seconds" placeholder="Safe? Impressed? Curious? Understood?"></textarea>
                    </div>
                    <div class="form-group">
                        <label class="form-label">And what impression do you want after a full week?</label>
                        <textarea class="form-textarea" name="q21_after_one_week" placeholder="Loyal? Confident in their choice? Recommending you?"></textarea>
                    </div>

                    <!-- Q22 — Personality Axes (Range Sliders) -->
                    <div class="form-group">
                        <label class="form-label" style="margin-bottom: 16px;">22. Place yourself on these scales (drag the slider):</label>

                        <div class="form-range-group">
                            <div class="form-range-labels">
                                <span class="form-range-label">Formal & Professional</span>
                                <span class="form-range-label">Friendly & Approachable</span>
                            </div>
                            <input type="range" class="form-range" name="q22_formal_friendly" min="1" max="10" value="5">
                        </div>

                        <div class="form-range-group">
                            <div class="form-range-labels">
                                <span class="form-range-label">Simple & Direct</span>
                                <span class="form-range-label">Premium & Elite</span>
                            </div>
                            <input type="range" class="form-range" name="q22_simple_premium" min="1" max="10" value="5">
                        </div>

                        <div class="form-range-group">
                            <div class="form-range-labels">
                                <span class="form-range-label">Local & Regional</span>
                                <span class="form-range-label">Global & Modern</span>
                            </div>
                            <input type="range" class="form-range" name="q22_local_global" min="1" max="10" value="5">
                        </div>

                        <div class="form-range-group">
                            <div class="form-range-labels">
                                <span class="form-range-label">Emotional & Story-driven</span>
                                <span class="form-range-label">Rational & Analytical</span>
                            </div>
                            <input type="range" class="form-range" name="q22_emotional_rational" min="1" max="10" value="5">
                        </div>

                        <div class="form-range-group">
                            <div class="form-range-labels">
                                <span class="form-range-label">Calm & Composed</span>
                                <span class="form-range-label">Bold & Direct</span>
                            </div>
                            <input type="range" class="form-range" name="q22_calm_bold" min="1" max="10" value="5">
                        </div>
                    </div>

                    <!-- Q23 -->
                    <div class="form-group">
                        <label class="form-label">23. Visual identity — what do you prefer or lean toward?</label>
                        <textarea class="form-textarea" name="q23_visual_preference" placeholder="Colors, styles, moods, references..."></textarea>
                    </div>
                    <div class="form-group">
                        <label class="form-label">And what do you want to avoid completely?</label>
                        <textarea class="form-textarea" name="q23_visual_avoid" placeholder="Colors, styles, clichés you reject..."></textarea>
                    </div>

                    <div class="step-actions">
                        <button type="button" class="btn btn-ghost btn-prev">← Back</button>
                        <button type="button" class="btn btn-primary btn-next">Continue →</button>
                    </div>
                </div>

                <!-- ═══════════ STEP 5: AMBITION (Q24-Q28) ═══════════ -->
                <div class="form-step">
                    <div class="step-header">
                        <div class="step-label">STEP 06 OF 07 · CLIENT INTELLIGENCE FORM</div>
                        <h2 class="step-title">The Ambition</h2>
                        <p class="step-desc">Where are you headed? Understanding your vision helps us engineer the right path.</p>
                    </div>

                    <!-- Q24 -->
                    <div class="form-group">
                        <label class="form-label">24. If everything goes as planned — how does your company look in 3 years?</label>
                        <textarea class="form-textarea" name="q24_three_year_vision" placeholder="Revenue, team size, market position, impact..."></textarea>
                    </div>

                    <!-- Q25 -->
                    <div class="form-group">
                        <label class="form-label">25. What is THE single most important goal in the next 12 months? (Only one)</label>
                        <textarea class="form-textarea" name="q25_one_year_goal" placeholder="The one thing that matters most right now..."></textarea>
                    </div>

                    <!-- Q26 -->
                    <div class="form-group">
                        <label class="form-label">26. What is the one thing slowing you down or blocking you right now?</label>
                        <textarea class="form-textarea" name="q26_current_blocker" placeholder="Funding, team, clarity, competition, time..."></textarea>
                    </div>

                    <!-- Q27 -->
                    <div class="form-group checkbox-group">
                        <label class="form-label">27. How do your clients currently reach you?</label>
                        <input type="hidden" name="q27_client_channels_combined" value="">
                        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 4px;">
                            <label class="form-check"><input type="checkbox" name="q27_social" value="1"><span class="form-check-label">Social Media</span></label>
                            <label class="form-check"><input type="checkbox" name="q27_website" value="1"><span class="form-check-label">Website</span></label>
                            <label class="form-check"><input type="checkbox" name="q27_referrals" value="1"><span class="form-check-label">Personal Referrals</span></label>
                            <label class="form-check"><input type="checkbox" name="q27_ads" value="1"><span class="form-check-label">Paid Advertising</span></label>
                            <label class="form-check"><input type="checkbox" name="q27_sales" value="1"><span class="form-check-label">Sales Team</span></label>
                            <label class="form-check"><input type="checkbox" name="q27_other" value="1"><span class="form-check-label">Other</span></label>
                        </div>
                    </div>

                    <!-- Q28 -->
                    <div class="form-group checkbox-group">
                        <label class="form-label">28. What is your business model?</label>
                        <input type="hidden" name="q28_business_model_combined" value="">
                        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 4px;">
                            <label class="form-check"><input type="checkbox" name="q28_b2c" value="1"><span class="form-check-label">B2C — Direct to Consumers</span></label>
                            <label class="form-check"><input type="checkbox" name="q28_b2b" value="1"><span class="form-check-label">B2B — Business Clients</span></label>
                            <label class="form-check"><input type="checkbox" name="q28_both" value="1"><span class="form-check-label">Both</span></label>
                            <label class="form-check"><input type="checkbox" name="q28_subscriptions" value="1"><span class="form-check-label">Subscriptions</span></label>
                            <label class="form-check"><input type="checkbox" name="q28_custom" value="1"><span class="form-check-label">Custom Projects</span></label>
                            <label class="form-check"><input type="checkbox" name="q28_products" value="1"><span class="form-check-label">Ready Products</span></label>
                        </div>
                    </div>

                    <div class="step-actions">
                        <button type="button" class="btn btn-ghost btn-prev">← Back</button>
                        <button type="button" class="btn btn-primary btn-next">Continue →</button>
                    </div>
                </div>

                <!-- ═══════════ STEP 6: TOGETHER (Q29-Q37) ═══════════ -->
                <div class="form-step">
                    <div class="step-header">
                        <div class="step-label">STEP 07 OF 07 · FINAL SECTION</div>
                        <h2 class="step-title">Together</h2>
                        <p class="step-desc">The partnership section. Help us understand how we can best work together and deliver results.</p>
                    </div>

                    <!-- Q29 -->
                    <div class="form-group">
                        <label class="form-label">29. What made you think about branding right now specifically?</label>
                        <textarea class="form-textarea" name="q29_why_brand_now" placeholder="A turning point, a problem, an opportunity..."></textarea>
                    </div>

                    <!-- Q30 -->
                    <div class="form-group">
                        <label class="form-label">30. After 6 months from delivery — what would make you say: "We succeeded"?</label>
                        <textarea class="form-textarea" name="q30_success_definition" placeholder="Measurable outcomes that mean success to you..."></textarea>
                    </div>

                    <!-- Q31 -->
                    <div class="form-group checkbox-group">
                        <label class="form-label">31. What do you need from us?</label>
                        <input type="hidden" name="q31_services_combined" value="">
                        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 4px;">
                            <label class="form-check"><input type="checkbox" name="q31_identity" value="1"><span class="form-check-label">Visual Identity</span></label>
                            <label class="form-check"><input type="checkbox" name="q31_strategy" value="1"><span class="form-check-label">Full Strategy</span></label>
                            <label class="form-check"><input type="checkbox" name="q31_launch" value="1"><span class="form-check-label">Launch Plan</span></label>
                            <label class="form-check"><input type="checkbox" name="q31_content" value="1"><span class="form-check-label">Content & Tone</span></label>
                            <label class="form-check"><input type="checkbox" name="q31_consulting" value="1"><span class="form-check-label">Marketing Consulting</span></label>
                            <label class="form-check"><input type="checkbox" name="q31_all" value="1"><span class="form-check-label">All of the Above</span></label>
                        </div>
                    </div>

                    <!-- Q32 -->
                    <div class="form-group">
                        <label class="form-label">32. How many people influence the decision on this project? Who is our main contact?</label>
                        <textarea class="form-textarea" name="q32_decision_makers" placeholder="Number of stakeholders and primary contact person..."></textarea>
                    </div>

                    <!-- Q33 -->
                    <div class="form-group">
                        <label class="form-label">33. Do you have a dedicated budget for this project?</label>
                        <div style="display: flex; flex-direction: column; gap: 6px;">
                            <label class="form-check">
                                <input type="radio" name="q33_budget_status" value="Not set yet">
                                <span class="form-check-label">Not set yet</span>
                            </label>
                            <label class="form-check">
                                <input type="radio" name="q33_budget_status" value="Yes — will share in meeting">
                                <span class="form-check-label">Yes — will share in the meeting</span>
                            </label>
                            <label class="form-check">
                                <input type="radio" name="q33_budget_status" value="Yes — approximately">
                                <span class="form-check-label">Yes — approximately (specify below)</span>
                            </label>
                        </div>
                        <input type="text" class="form-input" name="q33_budget_amount" placeholder="Approximate budget (optional)" style="margin-top: 8px;">
                    </div>

                    <!-- Q34 -->
                    <div class="form-group">
                        <label class="form-label">34. Do you have a deadline or event you want to be ready for?</label>
                        <textarea class="form-textarea" name="q34_deadline" placeholder="Launch date, event, season, milestone..."></textarea>
                    </div>

                    <!-- Q35 -->
                    <div class="form-group">
                        <label class="form-label">35. How do you prefer to work with us?</label>
                        <div style="display: flex; flex-direction: column; gap: 6px;">
                            <label class="form-check">
                                <input type="radio" name="q35_work_style" value="Detailed follow-up on every step">
                                <span class="form-check-label">I follow every step in detail</span>
                            </label>
                            <label class="form-check">
                                <input type="radio" name="q35_work_style" value="Key review points only">
                                <span class="form-check-label">Key review points only</span>
                            </label>
                            <label class="form-check">
                                <input type="radio" name="q35_work_style" value="Trust you — final delivery is enough">
                                <span class="form-check-label">I trust you — final delivery is enough</span>
                            </label>
                        </div>
                    </div>

                    <!-- Q36 (Optional) -->
                    <div style="margin-top: 24px; padding-top: 20px; border-top: 1px solid var(--gray-700);">
                        <span class="tag tag-yellow" style="margin-bottom: 12px; display: inline-block;">OPTIONAL — BUT HELPFUL</span>
                    </div>

                    <div class="form-group">
                        <label class="form-label">36. Do you have any materials you can share? (Old logo, photos, reports, files)</label>
                        <textarea class="form-textarea" name="q36_existing_materials" placeholder="Describe what you can provide..."></textarea>
                    </div>

                    <!-- Q37 -->
                    <div class="form-group">
                        <label class="form-label">37. Anything you'd like to add that wasn't covered by any question?</label>
                        <textarea class="form-textarea" name="q37_additional_notes" placeholder="Anything else on your mind..."></textarea>
                    </div>

                    <div class="step-actions">
                        <button type="button" class="btn btn-ghost btn-prev">← Back</button>
                        <button type="submit" class="btn btn-primary btn-lg" style="flex: 1; justify-content: center;">
                            ✓ Submit & Create Account
                        </button>
                    </div>

                    <!-- Trust note -->
                    <div style="margin-top: 16px; padding: 12px 16px; background: var(--gray-800); border-left: 2px solid var(--cyan);">
                        <span style="font-family: var(--font-mono); font-size: 11px; color: var(--gray-200);">
                            These answers are the most important data we'll build everything on. Thank you for your honesty.
                        </span>
                    </div>
                </div>

            </form>
        </div>

        <!-- Bottom tagline -->
        <div style="text-align: center; margin-top: 24px; display: flex; flex-direction: column; align-items: center; gap: 8px;">
            <img src="assets/images/logo.png" alt="Umbrexa" style="height: 43px; width: auto; border-radius: 4px; opacity: 0.7;">
            <span style="font-family: var(--font-mono); font-size: 10px; color: var(--gray-600); letter-spacing: 0.06em;">
                STRATEGIC INTELLIGENCE · CONFIDENTIAL
            </span>
        </div>
    </div>
</div>

<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="assets/js/app.js"></script>
</body>
</html>
