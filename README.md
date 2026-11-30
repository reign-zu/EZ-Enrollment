# EZ Enroll — Student Enrollment System

**CS06: Object-Oriented Programming — Final Project (Section CS B), Group 10 — Student Enrollment**
Department of Computing and Information Science

EZ Enroll is a database-driven Laravel web application that replaces an in-person subject-enrollment process. A **student** browses subjects and requests a seat; a **teacher** reviews each request and approves or rejects it; either party can later record a drop. Every state change is checked by student-authored domain rules, executed inside a database transaction, and written to an audit trail.

## Group members and roles

| Member | Role |
|---|---|
| ESCOTO, Michael Ray Angelo Atibula | _to be filled in by the group_ |
| SABADO, Rainier Lloyd Javier | _to be filled in by the group_ |
| SANCHEZ, Princes Dea Flores | _to be filled in by the group_ |

Per-member work is recorded in [docs/CONTRIBUTIONS.md](docs/CONTRIBUTIONS.md).

- **GitHub repository:** <https://github.com/reign-zu/EZ-Enrollment>

## Problem statement and objectives

Manual enrollment is slow and error-prone: seats are oversold, prerequisites and schedule clashes go unnoticed, and nobody can say afterwards who approved or dropped a student. EZ Enroll aims to:

1. Let students request enrollment online, with eligibility checked automatically.
2. Give teachers control over approval of requests for the subjects they own.
3. Guarantee that seat counts, prerequisites, schedules, and state transitions can never be violated.
4. Keep a history of approvals, drops, and account events, and provide two operational reports.
5. Demonstrate encapsulation, inheritance, polymorphism, and abstraction in application-specific code (not just framework features).

Full scope and requirements: [docs/REQUIREMENTS.md](docs/REQUIREMENTS.md).

## Features at a glance

| Module | What it does |
|---|---|
| **User Management** | Register as student or teacher, edit profile, change password, self-deactivate (inactive accounts cannot log in). |
| **Master Data — Subjects** | Teachers create/read/update/delete their own subject offerings (code, name, units, capacity, day/time, term, active flag, description). Search and filter with pagination. |
| **Master Data — Academic Terms** | Teachers create/read/update/delete terms (year, semester, date window, active flag). A term in use cannot be deleted. |
| **Transactions — Enrollment** | request → pending → approved (*enrolled*) or *rejected* → *dropped*; students may cancel a pending request. |
| **Business Rules** | Duplicate, active-subject, term-open, capacity, prerequisite, schedule-conflict, ownership, and valid state-transition checks. |
| **Reports** | *Enrollment Per Subject* (enrolled vs. capacity) and *Drops by Date Range*, with date filters and a printable view. |
| **Audit Trail / Log** | Audit records for requests, decisions, cancellations, drops, and deactivation; a role-scoped **Log** page shows approvals and drops. |

Roles: **Student** and **Teacher**, enforced by `role` middleware and policies. There is no administrator role (see *Known limitations*).

## Technology

| Area | Used |
|---|---|
| Backend | PHP 8.3+, Laravel 13, MVC + service and domain layers |
| Database | MySQL / MariaDB (migrations and seeders) |
| Frontend | Blade templates with a custom stylesheet (`public/css/ez-enroll-ui.css`); Tailwind CSS 4 and Vite are configured |
| Security | Laravel authentication, `EnsureUserHasRole` middleware, `SubjectPolicy`, `EnrollmentPolicy` |
| Testing | Pest 5 (feature tests of business rules) |
| Dev environment | Laragon / Laravel Herd / XAMPP or equivalent |

### Third-party packages (acknowledgement)

Laravel Framework, Laravel Tinker, Tailwind CSS, Vite and `laravel-vite-plugin`, Pest and `pest-plugin-laravel`, Mockery, Faker, Laravel Pint, Laravel Pail, Laravel Boost, Laravel Pao, `nunomaduro/collision`, and `concurrently`. The authentication flow follows Laravel Breeze patterns (throttled `LoginRequest`). Exact versions are in `composer.json` and `package.json`.

## Installation

**Requirements:** PHP 8.3+, Composer, MySQL or MariaDB, Node.js + npm, Git.

```bash
# 1. Get the code
git clone https://github.com/reign-zu/EZ-Enrollment.git
cd EZ-Enrollment

# 2. PHP dependencies and environment file
composer install
cp .env.example .env          # Windows PowerShell: Copy-Item .env.example .env
php artisan key:generate
```

3. Create an empty database named `ez_enroll` in MySQL/MariaDB, then edit `.env`. `.env.example` defaults to SQLite, so change the database block:

```dotenv
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=ez_enroll
DB_USERNAME=root
DB_PASSWORD=
```

```bash
# 4. Tables + sample data (seeders), then frontend assets
php artisan migrate --seed
npm install
npm run build

# 5. Run
php artisan serve             # open the printed URL (usually http://127.0.0.1:8000)
```

With Laragon you can instead point a virtual host at the project's `public/` folder.

Never commit a real `.env`. `.env.example` is the sanitized sample; keep real credentials in `.env` only.

### Demonstration accounts (created by `EZEnrollSeeder`, local use only)

| Role | Email | Password |
|---|---|---|
| Teacher | `teacher.one@example.test` | `password` |
| Teacher | `teacher.two@example.test` | `password` |
| Student | `student.one@example.test` | `password` |
| Student | `student.two@example.test` | `password` |
| Student | `student.three@example.test` | `password` |

Seed data also includes two academic terms (one open, one future), ten subjects with schedules and prerequisites (e.g. CS101 → CS102/CS201 → CS301), and sample enrollments in every status plus drop and audit records.

## Running the tests

```bash
php artisan test --compact
```

The suite has 61 Pest tests covering authentication, role access, subject ownership, academic terms, search/filter/pagination, every enrollment rule and state transition, transaction rollback, drops, reports, and profile actions. The test plan, case list, and recorded results are in [docs/TEST_PLAN.md](docs/TEST_PLAN.md).

## Where the OOP is

| Principle | Where |
|---|---|
| Encapsulation | `app/Domain/Enrollment/SeatCounter.php` — private state; `reserveSeat()` / `releaseSeat()` protect the seat invariant |
| Inheritance | `EnrollmentRule` (abstract) → `ActiveSubjectRule`, `AcademicTermRule`, `CapacityRule`, `PrerequisiteRule`, `ScheduleConflictRule`, `DuplicateEnrollmentRule` |
| Polymorphism | `EnrollmentService::request()` / `decide()` call `check()` on a list of different rule objects |
| Abstraction | `EnrollmentRuleInterface` and the abstract `EnrollmentRule` |

Exact files, methods, and a request trace (route → controller → service → model) are in [docs/OOP_MAPPING.md](docs/OOP_MAPPING.md).

## Documentation index

| Document | Contents |
|---|---|
| [docs/REQUIREMENTS.md](docs/REQUIREMENTS.md) | Introduction, problem statement, objectives, scope, functional and non-functional requirements |
| [docs/CLASS_DIAGRAM.md](docs/CLASS_DIAGRAM.md) | Class diagram (attributes, methods, visibility, relationships) |
| [docs/ERD.md](docs/ERD.md) | ERD with keys and cardinalities ([draw.io source](docs/EZ-Enroll-ERD.drawio)) |
| [docs/OOP_MAPPING.md](docs/OOP_MAPPING.md) | The four OOP principles mapped to files, classes, methods; request trace |
| [docs/TEST_PLAN.md](docs/TEST_PLAN.md) | Test plan, test cases, results |
| [docs/USER_MANUAL.md](docs/USER_MANUAL.md) | Step-by-step guide for students and teachers |
| [docs/SCREENSHOTS.md](docs/SCREENSHOTS.md) | Screenshot checklist for every module |
| [docs/CONTRIBUTIONS.md](docs/CONTRIBUTIONS.md) | Individual contribution log with Git evidence |
| [docs/IMPLEMENTATION_SUMMARY.md](docs/IMPLEMENTATION_SUMMARY.md) | Compliance checklist against the assignment, with honest gaps |
| [docs/LOG.md](docs/LOG.md) | Chronological development log |

## Known limitations

- No administrator role: accounts can be edited or deactivated only by their owner, and nobody can reactivate an account from the UI.
- Subject prerequisites are loaded by the seeder; there is no screen to edit them.
- The audit trail is recorded in `audit_logs`, but the UI only surfaces approvals and drops (the **Log** page); there is no general audit-log viewer.
- Full CRUD screens exist for subjects and academic terms; enrollments follow a controlled workflow rather than generic CRUD, and users have self-service edit/deactivate rather than admin CRUD.
- The enrollment report counts rows currently in the *enrolled* state filtered by `enrolled_at`; it is not a historical as-of snapshot.
- `drop_requests` / `DropRequest` is a legacy table and model that the current workflow does not use.
- `.env.example` still defaults to SQLite and `APP_NAME=Laravel`; switch to MySQL in your local `.env` as shown above.

## Academic integrity

This project is original group work; third-party libraries are acknowledged above. Any AI assistance used during development or documentation must be disclosed according to the instructor's policy, and each member must be able to explain and defend the code they own.