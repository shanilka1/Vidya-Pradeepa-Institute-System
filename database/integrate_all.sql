-- ============================================================================
-- Vidya Pradeepa - Institute Management & POS System
-- File:        database/integrate_all.sql
-- Owner:       RDSL Randeniya (36898) - Overall Leader (SQL Integration)
-- Purpose:     Master psql runner enforcing dependency-safe execution order
--              across all database modules.
-- Usage:       psql -U postgres -d vidya_pradeepa -f database/integrate_all.sql
-- ============================================================================

\set ON_ERROR_STOP on

\echo '=== [1/7] Core Initialization & Users Table (RDSL Randeniya) ==='
\i database/schema/00_database_init_and_architecture.sql
\i database/schema/01_users_table.sql

\echo '=== [2/7] Core Indexes & Core Views (RDSL Randeniya) ==='
\i database/indexes/01_core_users_indexes.sql
\i database/views/01_core_users_views.sql

\echo '=== [3/7] Security, Roles, RLS & Conditional Constraints ==='
\i database/schema/02_security_and_constraints.sql

-- ----------------------------------------------------------------------------
-- PHASE 2 HOOKS: Uncomment each team script below as Teams 01-03 merge into
-- the `database` / `develop` branches.
-- ----------------------------------------------------------------------------
-- \echo '=== [4/7] Team 01, 02, 03 Tables & Sample Data ==='
-- \i database/schema/03_team1_admin_pos_tables.sql
-- \i database/schema/04_team2_teacher_tables.sql
-- \i database/schema/05_team3_student_parent_tables.sql
-- \i database/sample_data/01_seed_data.sql

-- \echo '=== [5/7] Functions, Procedures, Triggers & Cross-Team Views ==='
-- \i database/functions/01_system_functions.sql
-- \i database/procedures/01_pos_procedures.sql
-- \i database/triggers/01_system_triggers.sql
-- \i database/views/02_cross_team_integration_views.sql
-- \i database/views/03_teacher_views.sql
-- \i database/views/04_student_views.sql

-- \echo '=== [6/7] System-Wide Performance Indexes ==='
-- \i database/indexes/02_system_wide_indexes.sql

\echo '=== [7/7] Transaction Verification, Optimization & Integration Tests ==='
\i database/transactions/01_system_transactions.sql
\i database/queries/01_query_optimization.sql
\i database/testing/01_integration_and_validation_tests.sql

\echo '=== Integration Run Complete ==='
