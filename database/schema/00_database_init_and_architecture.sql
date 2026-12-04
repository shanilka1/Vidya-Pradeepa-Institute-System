-- ============================================================================
-- Vidya Pradeepa - Institute Management & POS System
-- File:        database/schema/00_database_init_and_architecture.sql
-- Owner:       RDSL Randeniya (36898) - Overall Leader
-- Purpose:     Database initialization, extensions, shared types, naming
--              conventions, and 17-table architectural contract across Teams 1-3.
-- Target DBMS: PostgreSQL 15+
-- ============================================================================

-- Create the database separately if needed (run as superuser):
--   CREATE DATABASE vidya_pradeepa
--       WITH ENCODING = 'UTF8'
--            LC_COLLATE = 'en_US.UTF-8'
--            LC_CTYPE = 'en_US.UTF-8'
--            TEMPLATE = template0;
-- \c vidya_pradeepa;

-- Recommended PostgreSQL extensions
CREATE EXTENSION IF NOT EXISTS pgcrypto;   -- For cryptographic helpers / UUIDs if needed
CREATE EXTENSION IF NOT EXISTS pg_trgm;    -- For fast ILIKE / fuzzy student & user search

-- Shared schema audit trigger helper (used across core tables for updated_at)
CREATE OR REPLACE FUNCTION set_updated_at()
RETURNS TRIGGER AS $$
BEGIN
    NEW.updated_at = CURRENT_TIMESTAMP;
    RETURN NEW;
END;
$$ LANGUAGE plpgsql;

-- ============================================================================
-- SYSTEM NAMING & STRUCTURE CONTRACT (Overall Leader Supervision)
-- All 3 Teams MUST follow these conventions to keep SQL integration consistent:
--   1. Table names: lowercase plural snake_case (e.g., users, class_schedules)
--   2. Primary keys: <singular>_id BIGINT GENERATED ALWAYS AS IDENTITY PRIMARY KEY
--   3. Foreign keys: fk_<table>_<ref_table>
--   4. Check constraints: chk_<table>_<column>
--   5. Unique constraints: uq_<table>_<column>
--   6. Indexes: idx_<table>_<columns>
--   7. Views: vw_<purpose>
--
-- 17-Table Ownership Map:
--   [Shared / Overall]
--     - users             -> WPSK Perera + RDSL Randeniya
--   [Team 01 - Admin & POS (Leader: LMMD Silva)]
--     - roles             -> WPSK Perera
--     - students          -> WPSK Perera
--     - parents           -> WPSK Perera
--     - subjects          -> LMMD Silva
--     - classes           -> LMMD Silva
--     - enrollments       -> LMMD Silva
--     - class_schedules   -> LMMD Silva
--     - expenses          -> LMMD Silva (Leader 01)
--     - payments          -> WD Chathmal
--     - payment_details   -> WD Chathmal
--     - receipts          -> WD Chathmal
--     - commission_rates  -> WD Chathmal + TLAH Sandaruwan
--   [Team 02 - Teacher Management (Leader: WVPDC Wickramasinghe)]
--     - teachers          -> WVPDC Wickramasinghe
--     - attendance        -> SSD Weerasinghe
--     - teacher_payments  -> TLAH Sandaruwan
--   [Team 03 - Student & Parent Management (Leader: DANK Dissanayaka)]
--     - notifications     -> TD Nayomi
-- ============================================================================
