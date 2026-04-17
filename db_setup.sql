-- ═══════════════════════════════════════════
-- UMBREXA DATABASE SETUP
-- ═══════════════════════════════════════════

CREATE DATABASE IF NOT EXISTS umbrexa_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE umbrexa_db;

-- ───────────────────────────────────────────
-- USERS TABLE
-- ───────────────────────────────────────────
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    full_name VARCHAR(255) NOT NULL,
    email VARCHAR(255) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ───────────────────────────────────────────
-- CLIENT RESPONSES TABLE
-- 37 Questions from the Umbrexa Client Intelligence Form
-- ───────────────────────────────────────────
CREATE TABLE IF NOT EXISTS client_responses (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,

    -- Section 01: THE ENTITY (Q1-Q7)
    q1_company_name TEXT,
    q1_name_final VARCHAR(50) DEFAULT NULL,
    q2_what_you_do TEXT,
    q3_current_stage VARCHAR(100),
    q3_years_operating VARCHAR(50) DEFAULT NULL,
    q4_why_this_project TEXT,
    q5_problem_solving TEXT,
    q6_achievements TEXT,
    q7_visual_identity VARCHAR(100),

    -- Section 02: THE PEOPLE (Q8-Q12)
    q8_ideal_client TEXT,
    q9_decision_moment TEXT,
    q10_hesitation_reason TEXT,
    q11_top5_common TEXT,
    q12_multiple_types TEXT,

    -- Section 03: THE ARENA (Q13-Q18)
    q13_competitors TEXT,
    q14_why_choose_competitor TEXT,
    q15_why_choose_you TEXT,
    q16_market_gap TEXT,
    q17_pricing_position VARCHAR(100),
    q18_brands_you_admire TEXT,

    -- Section 04: PERSONALITY (Q19-Q23)
    q19_brand_as_person TEXT,
    q20_three_traits TEXT,
    q20_unwanted_trait TEXT,
    q21_first_60_seconds TEXT,
    q21_after_one_week TEXT,
    q22_formal_friendly INT DEFAULT 5,
    q22_simple_premium INT DEFAULT 5,
    q22_local_global INT DEFAULT 5,
    q22_emotional_rational INT DEFAULT 5,
    q22_calm_bold INT DEFAULT 5,
    q23_visual_preference TEXT,
    q23_visual_avoid TEXT,

    -- Section 05: AMBITION (Q24-Q28)
    q24_three_year_vision TEXT,
    q25_one_year_goal TEXT,
    q26_current_blocker TEXT,
    q27_client_channels TEXT,
    q28_business_model TEXT,

    -- Section 06: TOGETHER (Q29-Q37)
    q29_why_brand_now TEXT,
    q30_success_definition TEXT,
    q31_services_needed TEXT,
    q32_decision_makers TEXT,
    q33_budget_status VARCHAR(100),
    q33_budget_amount VARCHAR(100) DEFAULT NULL,
    q34_deadline TEXT,
    q35_work_style VARCHAR(100),
    q36_existing_materials TEXT,
    q37_additional_notes TEXT,

    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,

    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
