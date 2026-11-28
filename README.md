<div align="center">

# 🎓 Vidya Pradeepa Institute System

**A Full-Stack Institute Management & Academic Operations Platform**

Built with **React (Vite)**, **Laravel**, and **PostgreSQL** — featuring dedicated portals for Administrators, Teachers, Students, and Parents.

<p align="center">
  <img src="https://img.shields.io/badge/React-2026-blue?style=for-the-badge&logo=react&logoColor=61DAFB" alt="React" />
  <img src="https://img.shields.io/badge/Laravel-Backend-FF2D20?style=for-the-badge&logo=laravel&logoColor=white" alt="Laravel" />
  <img src="https://img.shields.io/badge/PostgreSQL-Database-4169E1?style=for-the-badge&logo=postgresql&logoColor=white" alt="PostgreSQL" />
  <img src="https://img.shields.io/badge/Git-Version_Control-F05032?style=for-the-badge&logo=git&logoColor=white" alt="Git" />
  <img src="https://img.shields.io/badge/GitHub-Collaboration-181717?style=for-the-badge&logo=github&logoColor=white" alt="GitHub" />
</p>

<p align="center">
  <img src="https://img.shields.io/badge/Vite-Frontend_Build-646CFF?style=flat-square&logo=vite&logoColor=white" alt="Vite" />
  <img src="https://img.shields.io/badge/PHP-8.5-777BB4?style=flat-square&logo=php&logoColor=white" alt="PHP" />
  <img src="https://img.shields.io/badge/Architecture-REST_API_%2B_SPA-0EA5E9?style=flat-square" alt="Architecture" />
  <img src="https://img.shields.io/badge/Status-Active_Development-22C55E?style=flat-square" alt="Status" />
</p>

---

[Overview](#-overview) •
[Portals & Modules](#-portals--modules) •
[Tech Stack](#-tech-stack) •
[Project Structure](#-project-structure) •
[Database Layer](#-database-layer) •
[Getting Started](#-getting-started) •
[Git Workflow](#-git-branching-workflow)

</div>

---

## 📌 Overview

The **Vidya Pradeepa Institute System** is a centralized web platform designed to streamline academic, administrative, and financial workflows across an educational institute. It separates responsibilities cleanly into a **Laravel REST API backend**, a **role-based React + Vite SPA frontend**, a **PostgreSQL relational database layer** (with views, stored procedures, functions, triggers, and transaction scripts), and complete **project documentation**.

---

## 🧩 Portals & Modules

<table>
  <thead>
    <tr>
      <th align="left">Portal</th>
      <th align="left">Frontend Module</th>
      <th align="left">Key Responsibilities</th>
    </tr>
  </thead>
  <tbody>
    <tr>
      <td>🛡️ <strong>Admin &amp; POS</strong></td>
      <td><code>frontend/src/admin/</code></td>
      <td>Institute administration, user &amp; course management, fee billing/POS, and reporting.</td>
    </tr>
    <tr>
      <td>👩‍🏫 <strong>Teacher Panel</strong></td>
      <td><code>frontend/src/teacher/</code></td>
      <td>Class schedules, attendance marking, grading, and learning material management.</td>
    </tr>
    <tr>
      <td>🎒 <strong>Student Portal</strong></td>
      <td><code>frontend/src/student/</code></td>
      <td>Course enrollments, timetable access, exam results, and attendance tracking.</td>
    </tr>
    <tr>
      <td>👨‍👩‍👧 <strong>Parent Portal</strong></td>
      <td><code>frontend/src/parent/</code></td>
      <td>Student progress monitoring, attendance alerts, and fee payment status.</td>
    </tr>
  </tbody>
</table>

---

## 🛠️ Tech Stack

<table>
  <thead>
    <tr>
      <th align="left">Layer</th>
      <th align="left">Technology</th>
      <th align="left">Purpose</th>
    </tr>
  </thead>
  <tbody>
    <tr>
      <td><strong>Frontend</strong></td>
      <td>
        <img src="https://img.shields.io/badge/React-19.3-61DAFB?style=flat-square&logo=react&logoColor=black" alt="React" />
        <img src="https://img.shields.io/badge/Vite-8.4-646CFF?style=flat-square&logo=vite&logoColor=white" alt="Vite" />
      </td>
      <td>Fast SPA UI organized by role modules, shared components, and API services.</td>
    </tr>
    <tr>
      <td><strong>Backend</strong></td>
      <td>
        <img src="https://img.shields.io/badge/Laravel-13.x-FF2D20?style=flat-square&logo=laravel&logoColor=white" alt="Laravel" />
        <img src="https://img.shields.io/badge/PHP-8.5-777BB4?style=flat-square&logo=php&logoColor=white" alt="PHP" />
      </td>
      <td>RESTful API endpoints, authentication, validation, business logic, and testing.</td>
    </tr>
    <tr>
      <td><strong>Database</strong></td>
      <td>
        <img src="https://img.shields.io/badge/PostgreSQL-Relational_DB-4169E1?style=flat-square&logo=postgresql&logoColor=white" alt="PostgreSQL" />
      </td>
      <td>Normalized schema, views, functions, procedures, triggers, indexes, and ACID transactions.</td>
    </tr>
    <tr>
      <td><strong>Collaboration</strong></td>
      <td>
        <img src="https://img.shields.io/badge/Git-F05032?style=flat-square&logo=git&logoColor=white" alt="Git" />
        <img src="https://img.shields.io/badge/GitHub-181717?style=flat-square&logo=github&logoColor=white" alt="GitHub" />
      </td>
      <td>Feature-branch workflow across backend, frontend portals, and database modules.</td>
    </tr>
  </tbody>
</table>

---

## 📁 Project Structure

<details open>
<summary><strong>Click to expand / collapse full repository tree</strong></summary>

```text
Vidya-Pradeepa-Institute-System/
│
├── backend/                  # Laravel (PHP) API & server-side application
│   ├── app/                  # Models, Controllers, Middleware, Services
│   ├── routes/               # API & Web route definitions
│   ├── database/             # Laravel migrations, factories & seeders
│   ├── config/               # Application & database configuration
│   ├── tests/                # Feature & Unit test suites
│   └── .env.example          # Environment configuration template
│
├── frontend/                 # React (Vite) SPA client
│   ├── src/
│   │   ├── admin/            # Admin & POS dashboard views
│   │   ├── teacher/          # Teacher panel views
│   │   ├── student/          # Student portal views
│   │   ├── parent/           # Parent portal views
│   │   ├── components/       # Reusable UI components
│   │   ├── services/         # API client & service modules
│   │   └── assets/           # Images, icons & static assets
│   └── package.json
│
├── database/                 # Standalone SQL scripts & DB artifacts
│   ├── schema/               # Table definitions & constraints (DDL)
│   ├── sample_data/          # Seed & test datasets (DML)
│   ├── queries/              # Analytical & operational queries
│   ├── views/                # Database views
│   ├── functions/            # User-defined SQL functions
│   ├── procedures/           # Stored procedures
│   ├── triggers/             # Audit & integrity triggers
│   ├── indexes/              # Performance indexing scripts
│   ├── transactions/         # ACID transaction workflows
│   └── testing/              # SQL verification & test scripts
│
├── documentation/            # Project documentation & deliverables
│   ├── proposal/             # Project proposal
│   ├── ERD/                  # Entity-Relationship Diagrams
│   ├── normalization/        # Normalization steps (1NF–3NF/BCNF)
│   ├── SQL/                  # SQL reference documentation
│   ├── screenshots/          # UI & system screenshots
│   ├── test_cases/           # QA & system test cases
│   └── final_report/         # Final project report
│
├── .gitignore
└── README.md
```

</details>

---

## 🗄️ Database Layer

The `database/` directory holds standalone PostgreSQL engineering artifacts separate from Laravel's application migrations, organized cleanly by responsibility:

| Directory | Contents |
| :--- | :--- |
| `database/schema/` | Core tables, primary/foreign keys, check constraints, and sequences |
| `database/sample_data/` | Sample `INSERT` scripts for development and evaluation |
| `database/queries/` | Analytical and operational SQL queries |
| `database/views/` | Read-optimized views for dashboards and reporting |
| `database/functions/` | Reusable PostgreSQL functions (e.g., fee/grade calculations) |
| `database/procedures/` | Stored procedures for multi-step institute workflows |
| `database/triggers/` | Automated auditing, validation, and derived updates |
| `database/indexes/` | Composite and partial indexes for query optimization |
| `database/transactions/` | Explicit `BEGIN` / `COMMIT` / `ROLLBACK` workflow scripts |
| `database/testing/` | Integrity checks and database test cases |

---

## 🚀 Getting Started

### Prerequisites

- **PHP** `>= 8.3` & **Composer**
- **Node.js** `>= 20` & **npm**
- **PostgreSQL** `>= 15` (for PostgreSQL setup)

### 1. Clone the Repository

```bash
git clone https://github.com/shanilka1/Vidya-Pradeepa-Institute-System.git
cd Vidya-Pradeepa-Institute-System
```

### 2. Backend Setup (Laravel)

```bash
cd backend
cp .env.example .env
composer install
php artisan key:generate
```

> [!TIP]
> **Using PostgreSQL:** Update `backend/.env` with your PostgreSQL credentials before running migrations:
> ```env
> DB_CONNECTION=pgsql
> DB_HOST=127.0.0.1
> DB_PORT=5432
> DB_DATABASE=vidya_pradeepa
> DB_USERNAME=postgres
> DB_PASSWORD=your_password
> ```

Run migrations and start the Laravel development server:

```bash
php artisan migrate
php artisan serve
```

Run backend tests:

```bash
php artisan test
```

### 3. Frontend Setup (React + Vite)

```bash
cd frontend
npm install
npm run dev
```

Build and lint the frontend:

```bash
npm run build
npm run lint
```

---

## 🌿 Git Branching Workflow

> [!NOTE]
> Active development branches are integrated into `develop` before being promoted to `main`.

| Branch | Purpose |
| :--- | :--- |
| `main` | Production-ready stable release branch |
| `develop` | Integration branch for completed features |
| `admin-pos` | Admin dashboard & POS billing module |
| `teacher-panel` | Teacher portal features |
| `student-parent` | Student & Parent portal features |
| `database` | PostgreSQL schema, views, procedures, triggers & SQL scripts |

---

<div align="center">

Made with ❤️ for **Vidya Pradeepa Institute**

</div>
