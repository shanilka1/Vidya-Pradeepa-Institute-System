# Team Leaders Work Distribution & Integration Guide (Group G)

**Project:** Vidya Pradeepa – Institute Management & POS System (Cs304.3 Advanced Database Management Systems)  
**Overall Leader:** RDSL Randeniya (`36898`) — *Overall Coordination, SQL Integration, Security & Constraints, Indexes, Query Optimization, Transactions, Views & Final Testing*  
**Target Submission Date:** Friday, 30th October 2026

> [!IMPORTANT]
> **RDSL Randeniya's core foundation is already prepared** in `develop` (`users` table, PostgreSQL security/RLS roles, indexes, query optimization standards, ACID transaction templates, integration views, backend `/api/health` + `pgsql` config, and `database/integrate_all.sql`).  
> Each Team Leader below should pull from `develop`, work in their assigned branch, and follow the exact naming contract so all 3 teams integrate cleanly.

---

## 1. Mandatory Naming & Schema Rules (සියලු Teams අනුගමනය කළ යුතු නීති)

Before creating any SQL file or Laravel migration, every team **must** follow [00_database_init_and_architecture.sql](../../database/schema/00_database_init_and_architecture.sql):

1. **Table names:** lowercase plural `snake_case` (e.g., `students`, `class_schedules`, `teacher_payments`).
2. **Primary keys:** `<singular>_id BIGINT GENERATED ALWAYS AS IDENTITY PRIMARY KEY` (e.g., `student_id`, `payment_id`).
3. **Foreign keys:** `fk_<table>_<ref_table>` (reference `users(user_id)` for account logins).
4. **Constraint naming:** `uq_<table>_<col>` for `UNIQUE`, `chk_<table>_<col>` for `CHECK`.
5. **SQL file placement:**
   - Tables / Constraints → `database/schema/`
   - Seed data → `database/sample_data/`
   - Views → `database/views/`
   - Functions → `database/functions/`
   - Stored Procedures → `database/procedures/`
   - Triggers → `database/triggers/`
   - Team SQL queries (CRUD, JOIN, CTE, Window Functions, etc.) → `database/queries/`
6. **Backend API routes:** Register inside your team's prefix in [backend/routes/api.php](../../backend/routes/api.php) (`/api/admin/...`, `/api/teacher/...`, `/api/student/...`, `/api/parent/...`).

---

## 2. Team 01 — Admin, Class & POS Management

- **Team Leader:** **LMMD Silva (`37196`)**
- **Git Branch:** `admin-pos`
- **Frontend Folder:** `frontend/src/admin/`

### Member Task Breakdown

#### 👤 Leader 01 — LMMD Silva (`37196`)
- **Module:** Admin Dashboard & Database Coordination
- **Responsibilities:**
  - Admin Dashboard develop කිරීම (`frontend/src/admin/`).
  - User Management (Admin Users) පාලනය.
  - System Database Schema එක සියලු Teams සමඟ coordinate කිරීම & Database Integration පාලනය.
  - Admin Reports & Overall database design review.
- **Database Tables Owned:** `subjects`, `classes`, `enrollments`, `class_schedules`, `expenses`
- **SQL Types Owned:** `Basic CRUD Queries`, `JOIN Queries` (with DANK Dissanayaka)

#### 👤 Member 02 — WPSK Perera (`36041`)
- **Module:** Student Registration & Parent Management (Admin-side)
- **Responsibilities:**
  - Student Registration, Student Details Management, Parent Details Management.
  - Student ID Generation & QR Code generation සඳහා student records සකස් කිරීම.
  - Student සහ Parent Tables implement කිරීම.
- **Database Tables Owned:** `roles`, `students`, `parents` (+ `users` table shared with RDSL Randeniya — `users` DDL already created in `01_users_table.sql`)
- **SQL Types Owned:** `Basic CRUD Queries`, `Subqueries` (with MKS Sammani), `Constraints & Foreign Keys` (`Security & Constraints` shared with RDSL Randeniya), Student Search Queries.

#### 👤 Member 03 — WD Chathmal (`37281`)
- **Module:** POS Billing & Payment Management
- **Responsibilities:**
  - POS Payment Interface, Fee Collection, Receipt Generation, Payment History.
  - Institute Commission Calculation & Teacher Income Calculation.
- **Database Tables Owned:** `payments`, `payment_details`, `receipts`, `commission_rates` (shared with TLAH Sandaruwan), `teacher_payments` (shared integration)
- **SQL Types Owned:** `Stored Procedures`, `Functions` (with TLAH Sandaruwan), `Triggers` (with TD Nayomi), `Transactions` (with RDSL Randeniya — template ready in `database/transactions/01_system_transactions.sql`), Commission Calculation Queries.

### Team 01 Demonstration Checklist (Database Viva)
- [ ] Student Registration SQL & Student Search
- [ ] Class Enrollment
- [ ] POS Payment & Receipt Generation
- [ ] Commission Calculation
- [ ] Transaction Demonstration (`BEGIN` / `SAVEPOINT` / `COMMIT` / `ROLLBACK`)
- [ ] Admin Income Reports

---

## 3. Team 02 — Teacher Management

- **Team Leader:** **WVPDC Wickramasinghe (`37340`)**
- **Git Branch:** `teacher-panel`
- **Frontend Folder:** `frontend/src/teacher/`

### Member Task Breakdown

#### 👤 Leader 02 — WVPDC Wickramasinghe (`37340`)
- **Module:** Teacher Dashboard & Management
- **Responsibilities:**
  - Teacher Dashboard, Teacher Login, Assigned Classes, Daily Income Dashboard, Monthly Reports.
  - Teacher Management Database Integration.
- **Database Tables Owned:** `teachers`
- **SQL Types Owned:** `Views` (Teacher Dashboard Views — place in `database/views/03_teacher_views.sql`), Teacher-Class Relationships Integration, Teacher Income Queries, Monthly Income Reports, JOIN and Aggregate Queries.

#### 👤 Member 06 — SSD Weerasinghe (`36957`)
- **Module:** Teacher Attendance & Class Reports
- **Responsibilities:**
  - Teacher Class Attendance Reports, Daily Attendance Summary, Student Attendance Reports for Teachers, Class-wise Attendance, Monthly Attendance Analysis.
- **Database Tables Owned:** `attendance` (integration & queries)
- **SQL Types Owned:** `GROUP BY / HAVING`, `CTE` (with TLAH Sandaruwan), Attendance Views, Attendance Percentage Calculation, Monthly Attendance Reports.

#### 👤 Member 07 — TLAH Sandaruwan (`37301`)
- **Module:** Teacher Income, Commission & Financial Reporting
- **Responsibilities:**
  - Teacher Net Income, Institute Commission Reports, Teacher Payment History, Monthly Teacher Earnings, Financial Summary Reports, Income Ranking.
- **Database Tables Owned:** `teacher_payments`, `commission_rates` (shared with WD Chathmal)
- **SQL Types Owned:** `Window Functions`, `CTE` (with SSD Weerasinghe), `Functions` for Income Calculations (with WD Chathmal), Monthly Financial Views, Income Ranking Queries, Advanced Financial SQL Queries.

### Team 02 Demonstration Checklist (Database Viva)
- [ ] Teacher Class Reports
- [ ] Attendance Reports (`GROUP BY / HAVING`)
- [ ] Monthly Income Reports & Teacher Net Income
- [ ] CTE Queries
- [ ] Window Functions

---

## 4. Team 03 — Student & Parent Management

- **Team Leader:** **DANK Dissanayaka (`36555`)**
- **Git Branch:** `student-parent`
- **Frontend Folders:** `frontend/src/student/`, `frontend/src/parent/`

### Member Task Breakdown

#### 👤 Leader 03 — DANK Dissanayaka (`36555`)
- **Module:** Student Portal & Team Coordination
- **Responsibilities:**
  - Student Dashboard, Student Login, Enrolled Classes, Student Profile, Class Schedule.
  - Student Portal Integration & Student-side Database Integration.
- **SQL Types Owned:** `Views` (Student Dashboard Views — place in `database/views/04_student_views.sql`), `JOIN Queries` (with LMMD Silva), Enrolled Class Queries, Student Profile Queries, Payment & Attendance History Integration.

#### 👤 Member 09 — MKS Sammani (`36920`)
- **Module:** Student Attendance & Payment History
- **Responsibilities:**
  - Student Attendance History, Student Attendance Summary, Payment History, Paid / Unpaid Fee Status, Monthly Fee Status, Attendance Percentage.
- **SQL Types Owned:** `Subqueries` (with WPSK Perera), `Views`, Attendance History Queries, Payment History Queries, Student-wise Reports, Date-based Queries, Attendance Percentage SQL.

#### 👤 Member 10 — TD Nayomi (`37211`)
- **Module:** Parent Notification & Alert Management
- **Responsibilities:**
  - Parent Attendance Notifications, Attendance Absence Alerts, Payment Confirmation Notifications, Notification History, Parent Dashboard / Notification Interface.
- **Database Tables Owned:** `notifications`
- **SQL Types Owned:** `Triggers` (with WD Chathmal — event/attendance/payment notifications), Notification Views, Notification SQL & History Queries, Attendance Alert Query, Unpaid Student Query.

### Team 03 Demonstration Checklist (Database Viva)
- [ ] Student Dashboard Queries
- [ ] Payment History & Unpaid Fee Queries
- [ ] Attendance History
- [ ] Notification Records
- [ ] Views & Subqueries

---

## 5. GitHub Handoff & Merge Workflow (Leader Coordination)

1. **Sync your team branch from `develop`:**
   ```bash
   git checkout <your-team-branch>   # admin-pos | teacher-panel | student-parent
   git pull origin develop
   ```
2. **Commit SQL scripts to `database` branch (or PR to `develop`)** using the exact file prefixes so `database/integrate_all.sql` can run them in order without conflicts.
3. **Review with Overall Leader (RDSL Randeniya)** before merging:
   - Do all tables follow `<singular>_id` PKs and `fk_<table>_<ref_table>` FKs?
   - Are `CHECK` and `UNIQUE` constraints defined?
   - Do queries avoid `SELECT *` and use indexed columns / sargable date ranges (per [01_query_optimization.sql](../../database/queries/01_query_optimization.sql))?
   - Do multi-table updates use `BEGIN ... COMMIT` transactions?

---

## 6. Shared Group Responsibilities (සියලු Members එකතු වී කළ යුතු දේ)

- [ ] Requirement Analysis & Final ER Diagram (`documentation/ERD/`)
- [ ] Database Normalization (`documentation/normalization/`)
- [ ] Database Schema Review (`database/schema/`)
- [ ] Database Integration & SQL Testing (`database/integrate_all.sql` + `database/testing/`)
- [ ] Final System Testing (`documentation/test_cases/`)
- [ ] Project Documentation, Screenshots, Presentation & Database Viva Preparation (`documentation/final_report/`)
