-- ============================================================================
-- Vidya Pradeepa - Institute Management & POS System
-- File:        database/testing/01_integration_and_validation_tests.sql
-- Owner:       RDSL Randeniya (36898) - Final Database Integration & Testing
-- Purpose:     Automated PostgreSQL verification checks for schema readiness,
--              constraints, indexes, views, and security policies.
-- Target DBMS: PostgreSQL 15+
-- ============================================================================

-- ============================================================================
-- 1. CORE `users` TABLE CONSTRAINT & TRIGGER TESTS (Wrapped in ROLLBACK)
-- ============================================================================
BEGIN;
    -- Test 1A: Valid user insert succeeds
    INSERT INTO users (role_code, full_name, email, phone, password_hash, status)
    VALUES ('ADMIN', 'Test Admin', 'test.admin@vidyapradeepa.lk', '+94771234567', 'hashed_secret', 'ACTIVE');

    -- Verify row exists
    DO $$
    DECLARE
        v_count INTEGER;
    BEGIN
        SELECT COUNT(*) INTO v_count
        FROM users
        WHERE email = 'test.admin@vidyapradeepa.lk';

        IF v_count <> 1 THEN
            RAISE EXCEPTION 'TEST FAILED: Expected 1 row in users, found %', v_count;
        END IF;
        RAISE NOTICE 'PASS: Valid users row inserted successfully.';
    END $$;

    -- Test 1B: Invalid status must be rejected by chk_users_status
    DO $$
    BEGIN
        INSERT INTO users (role_code, full_name, email, password_hash, status)
        VALUES ('STUDENT', 'Bad Status', 'bad.status@vidyapradeepa.lk', 'hashed', 'DELETED');
        RAISE EXCEPTION 'TEST FAILED: Invalid status was unexpectedly accepted!';
    EXCEPTION
        WHEN check_violation THEN
            RAISE NOTICE 'PASS: chk_users_status rejected invalid status.';
    END $$;

    -- Test 1C: Duplicate email must be rejected by uq_users_email / idx_users_email_lower
    DO $$
    BEGIN
        INSERT INTO users (role_code, full_name, email, password_hash, status)
        VALUES ('ADMIN', 'Dup Admin', 'test.admin@vidyapradeepa.lk', 'hashed', 'ACTIVE');
        RAISE EXCEPTION 'TEST FAILED: Duplicate email was unexpectedly accepted!';
    EXCEPTION
        WHEN unique_violation THEN
            RAISE NOTICE 'PASS: Unique email constraint rejected duplicate email.';
    END $$;
ROLLBACK;

-- ============================================================================
-- 2. SYSTEM INTEGRATION READINESS REPORT (17-Table Checklist)
--    Shows which tables are present vs. pending from Teams 01, 02, and 03.
-- ============================================================================
WITH expected_tables(table_name, owner_member) AS (
    VALUES
        ('users',            'WPSK Perera + RDSL Randeniya'),
        ('roles',            'WPSK Perera (Team 01)'),
        ('students',         'WPSK Perera (Team 01)'),
        ('parents',          'WPSK Perera (Team 01)'),
        ('subjects',         'LMMD Silva (Team 01)'),
        ('classes',          'LMMD Silva (Team 01)'),
        ('enrollments',      'LMMD Silva (Team 01)'),
        ('class_schedules',  'LMMD Silva (Team 01)'),
        ('expenses',         'LMMD Silva (Team 01)'),
        ('payments',         'WD Chathmal (Team 01)'),
        ('payment_details',  'WD Chathmal (Team 01)'),
        ('receipts',         'WD Chathmal (Team 01)'),
        ('commission_rates', 'WD Chathmal + TLAH Sandaruwan'),
        ('teachers',         'WVPDC Wickramasinghe (Team 02)'),
        ('attendance',       'SSD Weerasinghe (Team 02)'),
        ('teacher_payments', 'TLAH Sandaruwan (Team 02)'),
        ('notifications',    'TD Nayomi (Team 03)')
)
SELECT
    et.table_name,
    et.owner_member,
    CASE
        WHEN t.table_name IS NOT NULL THEN 'READY'
        ELSE 'PENDING'
    END AS integration_status
FROM expected_tables et
LEFT JOIN information_schema.tables t
    ON t.table_schema = 'public'
   AND t.table_name = et.table_name
ORDER BY integration_status DESC, et.table_name;

-- ============================================================================
-- 3. ACTIVE CONSTRAINTS, INDEXES & VIEWS AUDIT
-- ============================================================================
SELECT table_name, constraint_name, constraint_type
FROM information_schema.table_constraints
WHERE table_schema = 'public'
ORDER BY table_name, constraint_type, constraint_name;

SELECT tablename, indexname, indexdef
FROM pg_indexes
WHERE schemaname = 'public'
ORDER BY tablename, indexname;

SELECT table_name AS view_name
FROM information_schema.views
WHERE table_schema = 'public'
ORDER BY table_name;
