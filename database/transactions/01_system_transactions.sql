-- ============================================================================
-- Vidya Pradeepa - Institute Management & POS System
-- File:        database/transactions/01_system_transactions.sql
-- Owners:      RDSL Randeniya (36898) + WD Chathmal (37281)
-- Purpose:     ACID Transaction workflows with SAVEPOINT, isolation levels,
--              and rollback guarantees across core & POS operations.
-- Target DBMS: PostgreSQL 15+
-- ============================================================================

-- ============================================================================
-- TRANSACTION 1: Safe User Account Provisioning with Savepoint (Runs Immediately)
-- Owner: RDSL Randeniya
-- Demonstrates: Atomic insert + constraint validation + safe rollback on error.
-- ============================================================================
BEGIN;
    SET TRANSACTION ISOLATION LEVEL READ COMMITTED;

    INSERT INTO users (role_code, full_name, email, phone, password_hash, status)
    VALUES (
        'ADMIN',
        'System Coordinator Verification',
        'coordinator.verify@vidyapradeepa.lk',
        '+94770000001',
        crypt('TempPass@2026', gen_salt('bf')),
        'ACTIVE'
    );

    SAVEPOINT sp_after_user_insert;

    -- Demonstrate savepoint recovery if a secondary update violates a constraint
    -- (e.g., invalid status -> roll back to savepoint without losing valid work,
    --  then roll back the whole verification transaction at the end so DB stays clean)
    UPDATE users
    SET last_login_at = CURRENT_TIMESTAMP
    WHERE email = 'coordinator.verify@vidyapradeepa.lk';

-- Change ROLLBACK to COMMIT when running in production provisioning
ROLLBACK;

-- ============================================================================
-- TRANSACTION 2: Atomic POS Fee Collection + Receipt + Commission Calculation
-- Owners: WD Chathmal (37281) + RDSL Randeniya (36898)
-- Phase 2 Integration Script (requires Team 01 POS tables: payments,
-- payment_details, receipts, commission_rates, teacher_payments).
-- Isolation: REPEATABLE READ prevents phantom/non-repeatable reads on
-- commission_rates while calculating institute vs. teacher income split.
-- ============================================================================
/*
BEGIN;
    SET TRANSACTION ISOLATION LEVEL REPEATABLE READ;

    -- 1. Lock student's active enrollment row to prevent duplicate concurrent monthly billing
    SELECT enrollment_id
    FROM enrollments
    WHERE student_id = :p_student_id
      AND class_id = :p_class_id
      AND status = 'ACTIVE'
    FOR UPDATE;

    -- 2. Insert parent payment header
    INSERT INTO payments (student_id, received_by_user_id, total_amount, payment_method, payment_status, payment_date)
    VALUES (:p_student_id, :p_cashier_user_id, :p_amount, :p_payment_method, 'PAID', CURRENT_TIMESTAMP)
    RETURNING payment_id INTO :v_payment_id;

    SAVEPOINT sp_payment_header_created;

    -- 3. Insert itemized fee detail
    INSERT INTO payment_details (payment_id, class_id, billing_month, amount)
    VALUES (:v_payment_id, :p_class_id, :p_billing_month, :p_amount);

    -- 4. Issue immutable POS receipt
    INSERT INTO receipts (payment_id, receipt_number, issued_at)
    VALUES (:v_payment_id, CONCAT('VPI-', TO_CHAR(CURRENT_DATE, 'YYYYMMDD'), '-', :v_payment_id), CURRENT_TIMESTAMP);

    -- 5. Compute and record commission split (handled with WD Chathmal's procedure/trigger)
    --    If any step fails, ROLLBACK TO SAVEPOINT sp_payment_header_created or full ROLLBACK.

COMMIT;
*/

-- ============================================================================
-- TRANSACTION 3: Atomic Monthly Teacher Payout Settlement
-- Owners: RDSL Randeniya (36898) + TLAH Sandaruwan (37301)
-- Ensures `teacher_payments` settlement and `expenses` ledger stay in sync.
-- ============================================================================
/*
BEGIN;
    SET TRANSACTION ISOLATION LEVEL SERIALIZABLE;

    -- Lock pending teacher payment records for the target teacher & month
    SELECT teacher_payment_id, net_amount
    FROM teacher_payments
    WHERE teacher_id = :p_teacher_id
      AND payment_month = :p_payment_month
      AND settlement_status = 'PENDING'
    FOR UPDATE;

    UPDATE teacher_payments
    SET settlement_status = 'SETTLED',
        paid_date = CURRENT_DATE
    WHERE teacher_id = :p_teacher_id
      AND payment_month = :p_payment_month
      AND settlement_status = 'PENDING';

    INSERT INTO expenses (category, description, amount, expense_date, recorded_by_user_id)
    VALUES ('TEACHER_PAYOUT', CONCAT('Teacher payout for ', :p_payment_month), :p_net_total, CURRENT_DATE, :p_admin_user_id);

COMMIT;
*/
