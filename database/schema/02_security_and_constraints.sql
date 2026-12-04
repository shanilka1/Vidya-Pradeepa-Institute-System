-- ============================================================================
-- Vidya Pradeepa - Institute Management & POS System
-- File:        database/schema/02_security_and_constraints.sql
-- Owners:      RDSL Randeniya (36898) + WPSK Perera (36041)
-- Purpose:     Database-level Security (Roles, Least-Privilege Grants, RLS)
--              and System-wide Constraint Integration Framework.
-- Target DBMS: PostgreSQL 15+
-- ============================================================================

-- ============================================================================
-- 1. LEAST-PRIVILEGE DATABASE ROLES (Security)
-- ============================================================================
DO $$
BEGIN
    IF NOT EXISTS (SELECT 1 FROM pg_roles WHERE rolname = 'vpi_admin_role') THEN
        CREATE ROLE vpi_admin_role NOLOGIN;
    END IF;
    IF NOT EXISTS (SELECT 1 FROM pg_roles WHERE rolname = 'vpi_teacher_role') THEN
        CREATE ROLE vpi_teacher_role NOLOGIN;
    END IF;
    IF NOT EXISTS (SELECT 1 FROM pg_roles WHERE rolname = 'vpi_student_role') THEN
        CREATE ROLE vpi_student_role NOLOGIN;
    END IF;
    IF NOT EXISTS (SELECT 1 FROM pg_roles WHERE rolname = 'vpi_parent_role') THEN
        CREATE ROLE vpi_parent_role NOLOGIN;
    END IF;
    IF NOT EXISTS (SELECT 1 FROM pg_roles WHERE rolname = 'vpi_readonly_report') THEN
        CREATE ROLE vpi_readonly_report NOLOGIN;
    END IF;
END
$$;

-- Restrict public schema abuse
REVOKE CREATE ON SCHEMA public FROM PUBLIC;
REVOKE ALL ON TABLE users FROM PUBLIC;

-- Role privileges on `users`
GRANT SELECT, INSERT, UPDATE, DELETE ON TABLE users TO vpi_admin_role;
GRANT SELECT (user_id, role_code, full_name, email, phone, status, last_login_at)
    ON TABLE users TO vpi_teacher_role, vpi_student_role, vpi_parent_role, vpi_readonly_report;

-- ============================================================================
-- 2. ROW-LEVEL SECURITY (RLS) ON `users`
--    Application sets `SET LOCAL app.current_user_id = '<id>';`
--    and `SET LOCAL app.current_role_code = '<ROLE>';` per request transaction.
-- ============================================================================
ALTER TABLE users ENABLE ROW LEVEL SECURITY;

DROP POLICY IF EXISTS pol_users_admin_all ON users;
CREATE POLICY pol_users_admin_all
    ON users
    FOR ALL
    TO vpi_admin_role
    USING (TRUE)
    WITH CHECK (TRUE);

DROP POLICY IF EXISTS pol_users_self_read ON users;
CREATE POLICY pol_users_self_read
    ON users
    FOR SELECT
    TO vpi_teacher_role, vpi_student_role, vpi_parent_role
    USING (
        user_id = NULLIF(current_setting('app.current_user_id', TRUE), '')::BIGINT
        OR current_setting('app.current_role_code', TRUE) = 'ADMIN'
    );

DROP POLICY IF EXISTS pol_users_self_update ON users;
CREATE POLICY pol_users_self_update
    ON users
    FOR UPDATE
    TO vpi_teacher_role, vpi_student_role, vpi_parent_role
    USING (user_id = NULLIF(current_setting('app.current_user_id', TRUE), '')::BIGINT)
    WITH CHECK (user_id = NULLIF(current_setting('app.current_user_id', TRUE), '')::BIGINT);

-- ============================================================================
-- 3. CONDITIONAL CROSS-TABLE CONSTRAINT INTEGRATION
--    Safely links `users.role_id -> roles(role_id)` once Team 01 (`WPSK Perera`)
--    applies the `roles` table, and enforces consistent system constraints.
-- ============================================================================
DO $$
BEGIN
    IF to_regclass('public.roles') IS NOT NULL
       AND NOT EXISTS (
           SELECT 1
           FROM pg_constraint
           WHERE conname = 'fk_users_roles'
             AND conrelid = 'public.users'::regclass
       )
    THEN
        ALTER TABLE public.users
            ADD CONSTRAINT fk_users_roles
            FOREIGN KEY (role_id)
            REFERENCES public.roles(role_id)
            ON UPDATE CASCADE
            ON DELETE RESTRICT;
    END IF;
END
$$;

-- ============================================================================
-- 4. CROSS-TEAM CONSTRAINT AUDIT CHECKLIST (Supervised by RDSL Randeniya)
--    When reviewing Teams 01-03 SQL PRs, verify each table enforces:
--      - payments:         CHECK (total_amount > 0), payment_status IN ('PAID','PARTIAL','REFUNDED')
--      - commission_rates: CHECK (institute_rate_pct >= 0 AND institute_rate_pct <= 100)
--      - enrollments:      UNIQUE (student_id, class_id)
--      - attendance:       UNIQUE (student_id, class_id, attendance_date),
--                          CHECK (status IN ('PRESENT','ABSENT','LATE'))
--      - teacher_payments: CHECK (gross_amount >= 0 AND institute_commission >= 0 AND net_amount >= 0)
--      - expenses:         CHECK (amount > 0)
-- ============================================================================
