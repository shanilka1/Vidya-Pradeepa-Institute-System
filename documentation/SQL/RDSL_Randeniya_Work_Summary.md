# Overall Leader Deliverables — RDSL Randeniya (36898)

**Project:** Vidya Pradeepa – Institute Management & POS System (Cs304.3 Advanced Database Management Systems — Group G)  
**Role:** Overall Leader (`Overall System Coordination, SQL Integration & Team Supervision`)

---

## 1. Completed Responsibilities Mapping (PDF Alignment)

| PDF Assignment | Status | Deliverable File(s) |
| :--- | :--- | :--- |
| **Database Design Overall Supervision & Naming Contract** (`Database design එකේ overall supervision` / `Database structure consistency පවත්වා ගැනීම`) | Done | [00_database_init_and_architecture.sql](../../database/schema/00_database_init_and_architecture.sql) |
| **`Users` Table** (shared with `WPSK Perera`) | Done | [01_users_table.sql](../../database/schema/01_users_table.sql), [0001_01_01_000000_create_users_table.php](../../backend/database/migrations/0001_01_01_000000_create_users_table.php), [User.php](../../backend/app/Models/User.php) |
| **Security & Constraints** (shared with `WPSK Perera`) | Done | [02_security_and_constraints.sql](../../database/schema/02_security_and_constraints.sql) |
| **Views** (System & Cross-Team Integration Views; Team 02/03 leaders own their portal views) | Done | [01_core_users_views.sql](../../database/views/01_core_users_views.sql), [02_cross_team_integration_views.sql](../../database/views/02_cross_team_integration_views.sql) |
| **Indexes** (Core `users` + full 17-table system indexing plan) | Done | [01_core_users_indexes.sql](../../database/indexes/01_core_users_indexes.sql), [02_system_wide_indexes.sql](../../database/indexes/02_system_wide_indexes.sql) |
| **Query Optimization** (`EXPLAIN ANALYZE` benchmarks & rewrite standards) | Done | [01_query_optimization.sql](../../database/queries/01_query_optimization.sql) |
| **Transactions** (shared with `WD Chathmal` — ACID `BEGIN`/`SAVEPOINT`/`COMMIT` workflows) | Done | [01_system_transactions.sql](../../database/transactions/01_system_transactions.sql) |
| **SQL Integration & Final System Database Testing** (`Teams 3ම coordinate කිරීම`, `Final database integration & testing`) | Done | [integrate_all.sql](../../database/integrate_all.sql), [01_integration_and_validation_tests.sql](../../database/testing/01_integration_and_validation_tests.sql) |
| **Backend PostgreSQL & API Integration Foundation** | Done | [.env.example](../../backend/.env.example), [api.php](../../backend/routes/api.php), [SystemHealthAndUserTest.php](../../backend/tests/Feature/SystemHealthAndUserTest.php) |
| **Team Leaders Work Distribution Guide** | Done | [Team_Leaders_Work_Distribution.md](../proposal/Team_Leaders_Work_Distribution.md) |

---

## 2. How to Run RDSL Randeniya's PostgreSQL Scripts

1. Ensure PostgreSQL 15+ is running and create the database:
   ```sql
   CREATE DATABASE vidya_pradeepa;
   ```
2. Run the master integration script from the repository root:
   ```bash
   psql -U postgres -d vidya_pradeepa -f database/integrate_all.sql
   ```
   - **Phase 1 (active now):** Initializes extensions (`pgcrypto`, `pg_trgm`), `set_updated_at()` trigger function, `users` table, `users` indexes, core views, roles & Row-Level Security (RLS) policies, core transaction check, `EXPLAIN ANALYZE` query checks, and constraint validation tests.
   - **Phase 2 (after Teams 01–03 merge):** Uncomment the Phase 2 lines in `database/integrate_all.sql` to execute all 17 tables, cross-team views, and `02_system_wide_indexes.sql`.
