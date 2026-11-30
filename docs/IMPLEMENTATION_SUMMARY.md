# EZ Enroll — Implementation Summary and Assignment Compliance

This document maps the project to the CS06 Final Project Assignment (Sections 3, 4, 5, 6, 10, and 12) and separates what is implemented from what is still open. It supports the oral defense; it does not claim that every criterion is complete.

## 1. Project purpose

A student requests a seat in a subject; the owning teacher approves or rejects the request; an enrolled student or the owning teacher can drop. Rules (term open, active subject, capacity, prerequisites, schedule, duplicates) are enforced by domain classes in a database transaction, and every important event is audited.

## 2. Section 3 — technology and minimum specifications

| Requirement | Status | Evidence / gap |
|---|---|---|
| PHP, Laravel, MVC | Met | `routes/web.php`, `app/Http/Controllers`, `app/Models`, `resources/views`, plus `app/Services` and `app/Domain`. |
| MySQL/MariaDB, migrations, seeders | Met | `database/migrations/*`, `EZEnrollSeeder`. `.env.example` still defaults to SQLite — set MySQL in `.env` (see README). |
| Blade + Bootstrap or Tailwind | Met (verify at demo) | Blade views styled by `public/css/ez-enroll-ui.css`; Tailwind 4 + Vite configured (`package.json`, `vite.config.js`). |
| Laravel authentication; Gates/Policies/middleware | Met | `AuthController`, `LoginRequest`, `EnsureUserHasRole`, `SubjectPolicy`, `EnrollmentPolicy`. |
| Git/GitHub with individual contributions | **Open** | Git history is dominated by one account; see [CONTRIBUTIONS.md](CONTRIBUTIONS.md). |
| PHPUnit/Pest business-rule tests | Met | 61 Pest tests; see [TEST_PLAN.md](TEST_PLAN.md). Re-run and record the final result. |
| Laragon/Herd/XAMPP | Met | Developed on Laragon. |
| ≥ 5 modules excluding authentication | Met | User Management, Master Data (subjects, terms), Transactions, Business Rules, Reports, Audit Trail/Log — see section 4. |
| ≥ 5 application-specific classes | Met | `SeatCounter`, `EnrollmentRule` + 6 rule classes, `EnrollmentService`, `DropService`, `ReportService`, policies, `AcademicTerm::isEnrollmentOpen()`. |
| ≥ 5 related business tables | Met | `users`, `academic_terms`, `subjects`, `subject_prerequisites`, `enrollments`, `drop_logs`, `audit_logs`. |
| Two roles, different permissions | Met | Student / Teacher. |
| CRUD for ≥ 3 major entities | **Partly met** | Full CRUD: **Subject**, **AcademicTerm**. **Enrollment** is a controlled transaction (create, approve/reject, cancel, drop) rather than generic CRUD. **User** has create (register), update (profile), and deactivate, but no admin-managed list or reactivation. Be ready to explain this at the defense, or add an admin user screen. |
| End-to-end transaction with enforced rules and valid state changes | Met | request → pending → enrolled/rejected → dropped. |
| Search, filtering, pagination, error handling | Met | Subject search/filter/pagination; report date validation; `EnrollmentException` messages flashed to the user; policy 403s. |
| Two operational reports, date filters, printable | Met | `ReportController` / `ReportService`; browser print. |
| Responsive interface | **Verify** | Viewport meta tag and fluid layout in the shared stylesheet, which has only a few `@media` rules; check each page at phone width and record a screenshot. |
| Automated core business-rule tests | Met | Rules, transitions, authorization, rollback, reports. |

## 3. Section 4 — mandatory OOP requirements

| Principle | Evidence | Status |
|---|---|---|
| Encapsulation | `SeatCounter` — private `capacity`/`occupiedSeats`; `reserveSeat()` and `releaseSeat()` protect `0 ≤ occupied ≤ capacity`. | Met |
| Inheritance | `EnrollmentRule` (abstract, final `check()` + abstract `checkRule()`) → six rule classes. | Met |
| Polymorphism | `EnrollmentService::request()` / `decide()` call `check()` on a list of different rule objects. | Met |
| Abstraction | `EnrollmentRuleInterface` and abstract `EnrollmentRule`. | Met |

Exact files and methods, plus a request trace: [OOP_MAPPING.md](OOP_MAPPING.md). Controllers stay thin; business logic lives in services and domain classes. Unused code (`DropRequest`, `DropRequestController`) is legacy and not counted as OOP evidence.

## 4. Section 5 — required modules

| Module | Implementation | Status |
|---|---|---|
| User Management | Register with role, profile, password change, self-deactivation; inactive users cannot log in. | Partial — no admin screen to list users or reactivate. |
| Master Data | Subject and academic-term CRUD with validation, search, filtering, pagination. | Met (prerequisites are seed-only). |
| Transactions | Request, cancel, approve/reject, drop; pending-request queue; dashboards. | Met |
| Business Rules | Duplicate, active subject, term window, capacity, prerequisites, schedule, ownership, state transitions. | Met |
| Reports | *Enrollment Per Subject* and *Drops by Date Range* with date filters and print. | Met |
| Audit Trail | `audit_logs` for requests, decisions, cancellations, drops, deactivation; **Log** page shows approvals and drops. | Partial — subject/term CRUD and profile edits are not audited; no general audit viewer. |

## 5. Section 6 — UML and design deliverables

| Deliverable | File | Status |
|---|---|---|
| Class diagram | [CLASS_DIAGRAM.md](CLASS_DIAGRAM.md) | Present — classes, attributes, methods, visibility, relationships. |
| ERD | [ERD.md](ERD.md), [EZ-Enroll-ERD.drawio](EZ-Enroll-ERD.drawio) | Present — keys and cardinalities. The draw.io file was not regenerated in this revision; confirm it still matches the migrations. |
| OOP mapping | [OOP_MAPPING.md](OOP_MAPPING.md) | Present |

## 6. Section 10 — submission checklist

| Item | Location | Status |
|---|---|---|
| Title page with members and roles | README (roles to be filled in) | Fill in roles |
| Introduction, problem statement, objectives, scope | [REQUIREMENTS.md](REQUIREMENTS.md) | Done |
| Functional and non-functional requirements | [REQUIREMENTS.md](REQUIREMENTS.md) | Done |
| UML diagrams and ERD | CLASS_DIAGRAM.md, ERD.md | Done |
| Four OOP principles with file/class/method references | OOP_MAPPING.md | Done |
| Screenshots of all modules | [SCREENSHOTS.md](SCREENSHOTS.md) (checklist) | **To capture** |
| Test plan, cases, results | [TEST_PLAN.md](TEST_PLAN.md) | Plan/cases done; **record final run** |
| Installation instructions | README | Done |
| User manual | [USER_MANUAL.md](USER_MANUAL.md) | Done |
| GitHub URL | README | Done |
| Individual contribution log | [CONTRIBUTIONS.md](CONTRIBUTIONS.md) | **Members must complete** |
| Complete source, migrations, seeders, tests, README | Repository | Present |
| Sanitized `.env.example` | `.env.example` | Present; consider MySQL defaults and `APP_NAME=EZ Enroll` |
| No real `.env` / secrets / dumps | `.gitignore` excludes `.env*` except `.env.example` | Met |

## 7. Section 12 — final acceptance criteria

| Criterion | Status |
|---|---|
| Installs and runs in the development environment | Met per README steps; confirm on a clean machine. |
| Role-based access and ≥ 5 modules function | Met |
| ≥ 1 end-to-end transaction enforcing constraints | Met |
| All four OOP principles demonstrable in application-specific code | Met |
| Migrations, relationships, reports, diagrams, documentation complete | Mostly — see open items below. |
| Automated tests cover critical rules; each student prepared | Tests met; defense preparation is each member's responsibility. |

## 8. Roles and workflows (summary)

- **Student:** register → browse/search/filter subjects → request → see pending/enrolled → cancel or drop → view Log.
- **Teacher:** manage terms and own subjects → review pending requests → approve/reject → drop students with a reason → Log and Reports.
- There is no administrator role. Deactivation is self-service and preserves history.

## 9. Enrollment and drop transaction

1. `POST /subjects/{subject}/enrollments` → `EnrollmentController::store()`.
2. `EnrollmentService::request()` — transaction, row lock, six request rules, `pending` enrollment, audit row.
3. `PATCH /teacher/enrollments/{enrollment}` → `EnrollmentService::decide()` — only `pending → enrolled|rejected`, ownership check, five approval rules, audit row.
4. `DELETE …` → `DropService::drop()` — `enrolled → dropped`, `SeatCounter::releaseSeat()`, `drop_logs` + audit row in one transaction; a student cancelling a pending request deletes it and writes only an audit entry.

## 10. Known open items (priority order)

1. **Git evidence** — each member needs their own attributable commits; merge or reconcile branch `dea`; see CONTRIBUTIONS.md.
2. **Three-entity CRUD** — decide whether Subject + AcademicTerm + (Enrollment workflow / User self-service) is acceptable to the instructor, or add admin user management and/or prerequisite management to make the third entity unambiguous.
3. **Screenshots and final test run** — capture per SCREENSHOTS.md and record the result in TEST_PLAN.md.
4. **Responsive check** — test every page at phone width; add `@media` rules where needed.
5. **Audit coverage** — optionally audit subject/term CRUD and add an audit-log viewer.
6. **Housekeeping** — remove or document the legacy `drop_requests` table/model/controller; set `.env.example` to MySQL and `APP_NAME`.
7. **Draw.io ERD** — re-sync with the migrations if the schema changes.

The chronological record of changes is in [LOG.md](LOG.md).
