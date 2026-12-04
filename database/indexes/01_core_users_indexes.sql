-- ============================================================================
-- Vidya Pradeepa - Institute Management & POS System
-- File:        database/indexes/01_core_users_indexes.sql
-- Owner:       RDSL Randeniya (36898) - Indexes & Query Optimization
-- Purpose:     Core indexes for the `users` table (executable immediately).
-- Target DBMS: PostgreSQL 15+
-- ============================================================================

-- Case-insensitive email lookup for login authentication
CREATE UNIQUE INDEX IF NOT EXISTS idx_users_email_lower
    ON users (LOWER(email));

-- Partial index for active user filtering by role (admin user-management & login checks)
CREATE INDEX IF NOT EXISTS idx_users_active_role
    ON users (role_code, user_id)
    WHERE status = 'ACTIVE';

-- Foreign key lookup index for role_id joins
CREATE INDEX IF NOT EXISTS idx_users_role_id
    ON users (role_id)
    WHERE role_id IS NOT NULL;

-- Trigram GIN index for fast partial-match search on full_name (requires pg_trgm)
CREATE INDEX IF NOT EXISTS idx_users_full_name_trgm
    ON users USING GIN (full_name gin_trgm_ops);
