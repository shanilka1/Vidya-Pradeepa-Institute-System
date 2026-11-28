-- ============================================================================
-- Vidya Pradeepa - Institute Management & POS System
-- File:        database/queries/01_query_optimization.sql
-- Owner:       RDSL Randeniya (36898) - Query Optimization Lead
-- Purpose:     PostgreSQL Query Optimization guidelines, anti-patterns vs.
--              optimized SQL rewrites, and EXPLAIN (ANALYZE, BUFFERS) checks.
-- Target DBMS: PostgreSQL 15+
-- ============================================================================

-- ============================================================================
-- 1. LIVE BENCHMARK ON `users` (Executable Immediately)
--    Anti-pattern: Non-sargable LOWER(email) without expression index or SELECT *
--    Optimized:    Uses `idx_users_email_lower` + selective projection
-- ============================================================================
EXPLAIN (ANALYZE, BUFFERS)
SELECT user_id, role_code, full_name, status, password_hash
FROM users
WHERE LOWER(email) = LOWER('admin@vidyapradeepa.lk')
  AND status = 'ACTIVE';

-- Optimized fuzzy name lookup backed by `idx_users_full_name_trgm` (GIN trigram)
EXPLAIN (ANALYZE, BUFFERS)
SELECT user_id, full_name, role_code, email
FROM users
WHERE full_name ILIKE '%Randeniya%'
  AND status = 'ACTIVE'
LIMIT 20;

-- ============================================================================
-- 2. CROSS-TEAM QUERY OPTIMIZATION STANDARDS (For Teams 01-03 SQL Review)
--    Run these EXPLAIN ANALYZE patterns after all 17 tables are integrated.
-- ============================================================================

-- ----------------------------------------------------------------------------
-- CASE A: Sargable Date Range Filtering (Payments / Attendance Reports)
--   BAD:  WHERE DATE_TRUNC('month', payment_date) = '2026-10-01'
--         (prevents B-Tree index usage on `payment_date`)
--   GOOD: Range predicate allows Index Scan on `idx_payments_date_status`
-- ----------------------------------------------------------------------------
/*
EXPLAIN (ANALYZE, BUFFERS)
SELECT payment_id, student_id, total_amount, payment_date
FROM payments
WHERE payment_date >= TIMESTAMPTZ '2026-10-01 00:00:00+05:30'
  AND payment_date <  TIMESTAMPTZ '2026-11-01 00:00:00+05:30'
  AND payment_status = 'PAID';
*/

-- ----------------------------------------------------------------------------
-- CASE B: Replacing Correlated Subqueries with CTE + Hash/Merge JOIN
--   BAD:  Running a per-student subquery inside SELECT for attendance %
--   GOOD: Single-pass conditional aggregation over `idx_attendance_class_date`
-- ----------------------------------------------------------------------------
/*
EXPLAIN (ANALYZE, BUFFERS)
WITH class_attendance_stats AS (
    SELECT
        a.student_id,
        COUNT(*) AS total_sessions,
        COUNT(*) FILTER (WHERE a.status = 'PRESENT') AS present_sessions
    FROM attendance a
    WHERE a.class_id = 1
      AND a.attendance_date >= DATE '2026-10-01'
      AND a.attendance_date <  DATE '2026-11-01'
    GROUP BY a.student_id
)
SELECT
    s.student_id,
    s.student_code,
    s.full_name,
    COALESCE(cas.total_sessions, 0) AS total_sessions,
    COALESCE(cas.present_sessions, 0) AS present_sessions,
    CASE
        WHEN COALESCE(cas.total_sessions, 0) = 0 THEN 0.00
        ELSE ROUND((cas.present_sessions::NUMERIC / cas.total_sessions) * 100, 2)
    END AS attendance_percentage
FROM enrollments e
JOIN students s ON s.student_id = e.student_id
LEFT JOIN class_attendance_stats cas ON cas.student_id = e.student_id
WHERE e.class_id = 1
  AND e.status = 'ACTIVE';
*/

-- ----------------------------------------------------------------------------
-- CASE C: Unpaid Student Detection with NOT EXISTS (Anti-Join)
--   GOOD: `NOT EXISTS` short-circuits on the first matching payment row
--         using `idx_payment_details_class_month` instead of `NOT IN` (NULL-unsafe).
-- ----------------------------------------------------------------------------
/*
EXPLAIN (ANALYZE, BUFFERS)
SELECT
    s.student_id,
    s.student_code,
    s.full_name,
    e.class_id
FROM enrollments e
JOIN students s ON s.student_id = e.student_id
WHERE e.class_id = 1
  AND e.status = 'ACTIVE'
  AND NOT EXISTS (
      SELECT 1
      FROM payment_details pd
      JOIN payments p ON p.payment_id = pd.payment_id
      WHERE p.student_id = s.student_id
        AND pd.class_id = e.class_id
        AND pd.billing_month = DATE '2026-10-01'
        AND p.payment_status = 'PAID'
  );
*/
