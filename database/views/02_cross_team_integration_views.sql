-- ============================================================================
-- Vidya Pradeepa - Institute Management & POS System
-- File:        database/views/02_cross_team_integration_views.sql
-- Owner:       RDSL Randeniya (36898) - Overall Leader (Views Integration)
--              (Team 02 Views -> WVPDC Wickramasinghe | Team 03 Views -> DANK Dissanayaka)
-- Purpose:     Cross-team executive & integration views combining Team 01, 02, 03 tables.
--              Execute AFTER all 17 tables are created.
-- Target DBMS: PostgreSQL 15+
-- ============================================================================

-- 1. Unified User-Role Directory (Integrates `users` + Team 01 `roles`)
CREATE OR REPLACE VIEW vw_users_with_roles AS
SELECT
    u.user_id,
    u.full_name,
    u.email,
    u.phone,
    COALESCE(r.role_name, u.role_code) AS role_name,
    u.status,
    u.last_login_at,
    u.created_at
FROM users u
LEFT JOIN roles r ON r.role_id = u.role_id;

-- 2. Institute Daily Revenue & Net Position Overview (Admin Executive View)
--    Integrates Team 01 (`payments`, `expenses`) + Team 02 (`teacher_payments`)
CREATE OR REPLACE VIEW vw_institute_daily_revenue_summary AS
WITH daily_collections AS (
    SELECT
        payment_date::DATE AS summary_date,
        COUNT(*) AS total_transactions,
        SUM(total_amount) AS gross_fee_collected
    FROM payments
    WHERE payment_status = 'PAID'
    GROUP BY payment_date::DATE
),
daily_teacher_payouts AS (
    SELECT
        paid_date::DATE AS summary_date,
        SUM(net_amount) AS teacher_payout_total,
        SUM(institute_commission) AS institute_commission_total
    FROM teacher_payments
    GROUP BY paid_date::DATE
),
daily_expenses AS (
    SELECT
        expense_date::DATE AS summary_date,
        SUM(amount) AS operating_expenses
    FROM expenses
    GROUP BY expense_date::DATE
)
SELECT
    COALESCE(c.summary_date, tp.summary_date, e.summary_date) AS summary_date,
    COALESCE(c.total_transactions, 0) AS total_transactions,
    COALESCE(c.gross_fee_collected, 0.00) AS gross_fee_collected,
    COALESCE(tp.institute_commission_total, 0.00) AS institute_commission_total,
    COALESCE(tp.teacher_payout_total, 0.00) AS teacher_payout_total,
    COALESCE(e.operating_expenses, 0.00) AS operating_expenses,
    (
        COALESCE(tp.institute_commission_total, 0.00)
        - COALESCE(e.operating_expenses, 0.00)
    ) AS net_institute_surplus
FROM daily_collections c
FULL OUTER JOIN daily_teacher_payouts tp ON tp.summary_date = c.summary_date
FULL OUTER JOIN daily_expenses e ON e.summary_date = COALESCE(c.summary_date, tp.summary_date);

-- 3. Student Enrollment & Payment Health Overview (Integrates Teams 01 & 02)
CREATE OR REPLACE VIEW vw_enrollment_payment_overview AS
SELECT
    s.student_id,
    s.student_code,
    s.full_name AS student_name,
    c.class_id,
    c.class_name,
    sub.subject_name,
    t.full_name AS teacher_name,
    e.status AS enrollment_status,
    COALESCE(SUM(pd.amount), 0.00) AS total_paid_for_class
FROM enrollments e
JOIN students s ON s.student_id = e.student_id
JOIN classes c ON c.class_id = e.class_id
JOIN subjects sub ON sub.subject_id = c.subject_id
JOIN teachers t ON t.teacher_id = c.teacher_id
LEFT JOIN payment_details pd ON pd.class_id = c.class_id
LEFT JOIN payments p ON p.payment_id = pd.payment_id
    AND p.student_id = s.student_id
    AND p.payment_status = 'PAID'
GROUP BY
    s.student_id, s.student_code, s.full_name,
    c.class_id, c.class_name, sub.subject_name,
    t.full_name, e.status;
