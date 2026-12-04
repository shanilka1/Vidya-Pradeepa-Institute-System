-- ============================================================================
-- Vidya Pradeepa - Institute Management & POS System
-- File:        database/indexes/02_system_wide_indexes.sql
-- Owner:       RDSL Randeniya (36898) - Overall Leader (Indexes)
-- Purpose:     System-wide performance indexes across Teams 01-03 tables.
--              Execute AFTER all 17 tables are created in `database/schema/`.
-- Target DBMS: PostgreSQL 15+
-- ============================================================================

-- ----------------------------------------------------------------------------
-- TEAM 01 TABLES (Students, Parents, Classes, Enrollments, POS Payments)
-- ----------------------------------------------------------------------------
-- Fast student code / QR lookup & fuzzy name search
CREATE UNIQUE INDEX IF NOT EXISTS idx_students_student_code
    ON students (student_code);

CREATE INDEX IF NOT EXISTS idx_students_parent_id
    ON students (parent_id);

CREATE INDEX IF NOT EXISTS idx_students_full_name_trgm
    ON students USING GIN (full_name gin_trgm_ops);

-- Classes & Schedules lookups (Teacher timetable & subject filters)
CREATE INDEX IF NOT EXISTS idx_classes_teacher_subject
    ON classes (teacher_id, subject_id);

CREATE INDEX IF NOT EXISTS idx_class_schedules_class_day
    ON class_schedules (class_id, day_of_week, start_time);

-- Enrollments lookup (Student portal & class roster queries)
CREATE INDEX IF NOT EXISTS idx_enrollments_class_active
    ON enrollments (class_id, student_id)
    WHERE status = 'ACTIVE';

CREATE INDEX IF NOT EXISTS idx_enrollments_student_id
    ON enrollments (student_id);

-- POS Payments, Payment_Details & Receipts (Daily income & unpaid checks)
CREATE INDEX IF NOT EXISTS idx_payments_student_date
    ON payments (student_id, payment_date DESC);

CREATE INDEX IF NOT EXISTS idx_payments_date_status
    ON payments (payment_date, payment_status);

CREATE INDEX IF NOT EXISTS idx_payment_details_class_month
    ON payment_details (class_id, billing_month);

CREATE UNIQUE INDEX IF NOT EXISTS idx_receipts_receipt_number
    ON receipts (receipt_number);

-- Expenses date-range reporting (Leader 01 Admin Reports)
CREATE INDEX IF NOT EXISTS idx_expenses_date_category
    ON expenses (expense_date DESC, category);

-- ----------------------------------------------------------------------------
-- TEAM 02 TABLES (Teachers, Attendance, Teacher_Payments)
-- ----------------------------------------------------------------------------
CREATE INDEX IF NOT EXISTS idx_teachers_user_id
    ON teachers (user_id);

-- High-volume Attendance queries (Class-wise daily & monthly attendance)
CREATE INDEX IF NOT EXISTS idx_attendance_class_date
    ON attendance (class_id, attendance_date DESC);

CREATE INDEX IF NOT EXISTS idx_attendance_student_date
    ON attendance (student_id, attendance_date DESC);

-- Partial index for quick absence alert queries
CREATE INDEX IF NOT EXISTS idx_attendance_absent_date
    ON attendance (attendance_date, student_id)
    WHERE status = 'ABSENT';

-- Teacher income & commission settlement reporting
CREATE INDEX IF NOT EXISTS idx_teacher_payments_teacher_month
    ON teacher_payments (teacher_id, payment_month DESC);

-- ----------------------------------------------------------------------------
-- TEAM 03 TABLES (Notifications)
-- ----------------------------------------------------------------------------
-- Unread parent/student notification badge & history feed
CREATE INDEX IF NOT EXISTS idx_notifications_user_unread
    ON notifications (user_id, created_at DESC)
    WHERE is_read = FALSE;
