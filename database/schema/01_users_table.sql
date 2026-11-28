-- ============================================================================
-- Vidya Pradeepa - Institute Management & POS System
-- File:        database/schema/01_users_table.sql
-- Owners:      RDSL Randeniya (36898) + WPSK Perera (36041)
-- Purpose:     Core `users` table definition (authentication & identity hub).
--              All role profiles (admin, teacher, student, parent) link here.
-- Target DBMS: PostgreSQL 15+
-- ============================================================================

CREATE TABLE IF NOT EXISTS users (
    user_id         BIGINT GENERATED ALWAYS AS IDENTITY PRIMARY KEY,
    role_id         BIGINT NULL, -- FK to roles(role_id) attached in integration once WPSK Perera creates `roles`
    role_code       VARCHAR(20) NOT NULL DEFAULT 'STUDENT',
    full_name       VARCHAR(150) NOT NULL,
    email           VARCHAR(191) NOT NULL,
    phone           VARCHAR(20) NULL,
    password_hash   VARCHAR(255) NOT NULL,
    status          VARCHAR(20) NOT NULL DEFAULT 'ACTIVE',
    last_login_at   TIMESTAMPTZ NULL,
    created_at      TIMESTAMPTZ NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at      TIMESTAMPTZ NOT NULL DEFAULT CURRENT_TIMESTAMP,

    CONSTRAINT uq_users_email UNIQUE (email),
    CONSTRAINT chk_users_role_code CHECK (role_code IN ('ADMIN', 'TEACHER', 'STUDENT', 'PARENT')),
    CONSTRAINT chk_users_status CHECK (status IN ('ACTIVE', 'INACTIVE', 'SUSPENDED')),
    CONSTRAINT chk_users_email_format CHECK (email ~* '^[A-Za-z0-9._%+\-]+@[A-Za-z0-9.\-]+\.[A-Za-z]{2,}$'),
    CONSTRAINT chk_users_phone_format CHECK (phone IS NULL OR phone ~ '^\+?[0-9\-\s]{9,20}$')
);

COMMENT ON TABLE users IS 'Central authentication and identity table shared across Admin, Teacher, Student, and Parent portals.';
COMMENT ON COLUMN users.role_id IS 'Foreign key to roles(role_id); linked via integration constraint once roles table is applied.';
COMMENT ON COLUMN users.role_code IS 'Fast role discriminator (ADMIN, TEACHER, STUDENT, PARENT) aligned with roles table.';

-- Keep updated_at synchronized on row modification
DROP TRIGGER IF EXISTS trg_users_set_updated_at ON users;
CREATE TRIGGER trg_users_set_updated_at
    BEFORE UPDATE ON users
    FOR EACH ROW
    EXECUTE FUNCTION set_updated_at();
