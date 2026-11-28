-- ============================================================================
-- Vidya Pradeepa - Institute Management & POS System
-- File:        database/views/01_core_users_views.sql
-- Owner:       RDSL Randeniya (36898) - Views Lead (System-wide Views)
-- Purpose:     Core identity & admin directory views on `users` (runs immediately).
-- Target DBMS: PostgreSQL 15+
-- ============================================================================

CREATE OR REPLACE VIEW vw_active_users_directory AS
SELECT
    u.user_id,
    u.role_code,
    u.full_name,
    u.email,
    u.phone,
    u.status,
    u.last_login_at,
    u.created_at
FROM users u
WHERE u.status = 'ACTIVE';

COMMENT ON VIEW vw_active_users_directory IS 'Filtered view of active system users excluding password hashes.';

CREATE OR REPLACE VIEW vw_user_role_summary AS
SELECT
    role_code,
    status,
    COUNT(*) AS total_accounts,
    MAX(last_login_at) AS latest_login_at
FROM users
GROUP BY role_code, status;

COMMENT ON VIEW vw_user_role_summary IS 'Admin summary of system accounts grouped by role and status.';
