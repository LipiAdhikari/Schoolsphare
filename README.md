# SchoolSphere — Smart School Management System

A web-based School Management System built with **Laravel 12**, **PHP 8.2**, **MySQL (XAMPP)**, **Tailwind CSS v4**, and **Blade Templates**. Designed to centralize school administration, academic structures, student and teacher records, attendance, examinations, fee management, timetables, and reporting.

---

## 1. Technology Stack

* **Backend:** PHP 8.2.12 & Laravel 12.x
* **Database:** MySQL / MariaDB 10.4 (via XAMPP)
* **Frontend:** Laravel Blade, Tailwind CSS v4 (`@tailwindcss/vite`), Vanilla JS
* **Build System:** Vite 7.x & npm 11.x
* **Testing:** PHPUnit 11.x

---

## 2. Documentation Index

Detailed architectural and database design specifications are maintained in the [`docs/`](./docs) directory:

* [System Architecture & Route Plan](./docs/architecture.md): MVC design, security strategy, authorization matrix, and full route hierarchy.
* [Database ERD & Schema Specification](./docs/erd.md): Entity relationship diagram, foreign keys, unique constraints, and schema tables.
* [Development Instructions](./docs/development/instruction.md): Project conventions, module requirements, phase history, testing rules, and delivery guidelines.
* [Railway Deployment Guide](./DEPLOYMENT.md): Production environment variables, build/start commands, data migration, and manual Railway configuration.
* [MVP Specification](./smsapp/mvp.md): Core functional requirements and minimum viable product scope.
* [Product Requirements (PRD)](./smsapp/prd.md): Product vision, user stories, and comprehensive feature specification.

---

## 3. Project Setup & Local Run

### Prerequisites
* Windows 11 with XAMPP (Apache & MySQL running on default port `3306`)
* PHP 8.2.12 with `pdo_mysql`, `mbstring`, `openssl`, and `gd` enabled
* Composer 2.x
* Node.js v24.x (pinned via `package.json` `engines` and `.nvmrc`) & npm 11.x

### Quickstart
1. Clone or open the repository in VS Code / PowerShell.
2. Verify environment configuration:
   ```powershell
   Copy-Item .env.example .env # if .env does not exist
   php artisan key:generate
   ```
3. Verify MySQL connection (`DB_DATABASE=schoolsphere`):
   ```powershell
   php artisan migrate:status
   ```
4. Build frontend assets:
   ```powershell
   npm run build
   ```
5. Run automated baseline tests:
   ```powershell
   php artisan test
   ```
6. Start local development servers:
   ```powershell
   # Terminal 1: Laravel Backend
   php artisan serve

   # Terminal 2: Vite HMR (Development)
   npm run dev
   ```

---

## 4. Development Phase Tracker

| Phase | Description | Status |
| :--- | :--- | :--- |
| **Phase 0** | Project Audit & Baseline Verification | **Completed** |
| **Phase 1** | Architecture, ERD & Design System | **Completed** |
| **Phase 2** | Frontend Foundation & Dashboard Layout | **Completed** |
| **Phase 3** | Authentication & Role-Based Access | **Completed** |
| **Phase 4** | Academic Structure (Classes, Sections, Subjects) | **Completed** |
| **Phase 5** | Student, Teacher & Guardian Management | **Completed** |
| **Phase 6** | Attendance Management | **Completed** |
| **Phase 7** | Examinations & Results | **Completed** |
| **Phase 8** | Fees & Payment Processing | **Completed** |
| **Phase 9** | Timetables & School Announcements | **Completed** |
| **Phase 10**| Reports, Exports & Audit Logs | **Completed** |
| **Phase 11**| Integration, Security Hardening & QA | **Completed** |
| **Phase 12**| Final Documentation & Delivery | **Completed** |

### Delivered Modules

* **Academic structure:** academic years, classes, sections, subjects, class-subject mappings, teaching assignments, and per-year enrollments.
* **People:** student admission and profiles, teacher profiles, guardian profiles with many-to-many student links.
* **Attendance:** session-based bulk attendance with present/absent/late/excused states and duplicate prevention.
* **Examinations:** exams, subject papers, configurable grading scales, server-calculated marks/grades, publication workflow, report cards.
* **Fees:** fee categories, itemised invoices with server-recalculated totals, full/partial payments, balance tracking, printable receipts, payment reversal, invoice cancellation.
* **Timetable:** weekly schedule builder with teacher/section overlap rejection, per-year assignment checks, and role-specific views.
* **Announcements:** draft/publish workflow, audience targeting (all/admin/teacher/student/parent), expiry, and read-only role feeds.
* **Reports & audit:** student, enrollment, attendance, results, fees, outstanding, and teacher-assignment reports with CSV export; append-only audit trail for sensitive actions; per-role live dashboards.

---

## 5. Security & Data Integrity Highlights

* **Role Isolation:** Built-in server-side authorization ensuring teachers, students, and guardians can only access explicitly assigned resources.
* **Admin-Issued Accounts:** Public self-registration is disabled. Administrators create student, teacher, and parent accounts from the admin portal; there is no public `/register` route.
* **Account Status Validation:** Inactive accounts are immediately denied entry without destroying historical data.
* **Relational Integrity:** Foreign keys, composite unique constraints, and database transactions for all multi-step financial and academic operations.

---

## 6. Database Setup, Migrations & Seeders

1. Create an empty MySQL database (XAMPP defaults to `3306`):
   ```sql
   CREATE DATABASE schoolsphere CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
   ```
2. Configure the connection in `.env` (`.env.example` ships with SQLite defaults, so set the MySQL values explicitly):
   ```env
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=schoolsphere
   DB_USERNAME=root
   DB_PASSWORD=
   ```
3. Run migrations and seed demo data:
   ```powershell
   php artisan migrate
   php artisan db:seed
   ```
4. To rebuild from scratch in a disposable local database only (destroys all rows):
   ```powershell
   php artisan migrate:fresh --seed
   ```

`DatabaseSeeder` creates the demo accounts below and then runs `AcademicSeeder`, `UserProfilesSeeder`, `AttendanceSeeder`, `ExamSeeder`, `FeeSeeder`, `TimetableSeeder`, and `AnnouncementSeeder`. All seed data is fictional and intended for local demonstration only. Every demo seeder is individually guarded: outside `local`/`testing` it throws before any database write and makes the Artisan command exit with a non-zero status, including when invoked with `db:seed --class=...`.

---

## 7. Demo Accounts

All demo accounts use the password `password` (fictional credentials, local use only):

| Role | Email |
| :--- | :--- |
| Administrator | `admin@schoolsphere.test` |
| Teacher | `teacher@schoolsphere.test` |
| Student | `student@schoolsphere.test` |
| Parent / Guardian | `parent@schoolsphere.test` |
| Inactive (access-denied demo) | `inactive@schoolsphere.test` |

---

## 8. Testing & Production Build

```powershell
# Full automated suite (SQLite in-memory, isolated from local data)
php artisan test

# Production asset build
npm run build

# Development servers
php artisan serve
npm run dev
```

The suite covers authentication/role isolation, academic structure integrity, attendance, exam grading and publication, fee totals/payments/reversals, timetable conflicts, announcement visibility, report accuracy, CSV export authorization, and audit logging.

---

## 9. Deployment

SchoolSphere is prepared for deployment on [Railway](https://railway.com) with a Railway MySQL service. Railpack auto-detects the Laravel application and the Vite build; no Dockerfile or Railway config file is required.

* Full instructions, environment variables, build/start commands, and the manual Railway checklist: [`DEPLOYMENT.md`](./DEPLOYMENT.md)
* Production environment template: [`.env.production.example`](./.env.production.example)
* Health endpoint: `GET /up`

Before production: confirm `composer audit` reports no advisories, set a fresh `APP_KEY`, configure a real mail transport, disable `APP_DEBUG`, import any existing data, and never run the demo seeders in production. Public registration is disabled; create real accounts from the admin portal after the first administrator is provisioned.

---

## 10. Known Limitations

* **Single-institution model:** The schema assumes one school; there is no multi-tenant or campus partitioning.
* **No online payment gateway:** Payments are recorded manually by administrators; there is no card/bank integration or automated reconciliation.
* **No real-time notifications:** Announcements are pull-based. There is no email/SMS/push delivery or per-user read receipt yet.
* **CSV exports stream synchronously:** Large datasets are chunked with `lazy(500)`, but exports run within the request rather than as queued jobs.
* **Fixed grading/attendance models:** Grading scales are configurable, but report-card layout, promotion rules, and attendance policies are not yet user-configurable.
* **MySQL credentials are environment-specific:** `migrate` requires valid `DB_*` values in `.env`; the automated tests intentionally use SQLite in-memory and do not depend on the local MySQL server.

---

## 11. Future Enhancements

* Online fee payment gateway with webhook reconciliation and automatic receipts.
* Email/SMS announcement delivery, scheduled publishing, and read receipts.
* Queued, resumable report exports (Excel/PDF) with date-range presets.
* Configurable report-card templates, promotion/retention workflows, and transcript generation.
* Multi-campus/multi-tenant support with per-branch scoping.
* Two-factor authentication, audit-log retention policies, and fine-grained permission roles beyond the four base roles.
* Dashboard charts/analytics and attendance/collection trend visualisations.
