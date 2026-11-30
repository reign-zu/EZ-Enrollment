# EZ Enroll Implementation Summary

This document summarizes the application work completed so far and separates implemented behavior from known gaps. It is intended to support project review and oral defense; it is not a claim that every assignment acceptance criterion is complete.

## Project purpose

EZ Enroll supports university subject enrollment without an in-person request process. A student requests a seat, a teacher decides the request, and an enrolled student or the student's teacher can record a drop. The application records transaction history so users can see who performed an approval or drop.

## Section 3 technology and minimum-specification checklist

| Requirement | Current status | Evidence or gap |
|---|---|---|
| PHP, Laravel, MVC | Met | Laravel routes, controllers, models, and services implement the application workflow. |
| MySQL/MariaDB, migrations, seeders | Met in the local setup | Migrations and `EZEnrollSeeder` define and populate the schema. The committed `.env.example` still defaults to SQLite, so configure `.env` for MySQL as described in the README. |
| Blade with Bootstrap or Tailwind | Partial | Pages use Blade and Tailwind is configured; most application pages remain minimally styled. |
| Laravel authentication and authorization | Met | Login and registration are implemented; role middleware and policies enforce student/teacher access. |
| Git/GitHub with individual contributions | Not demonstrated yet | This local checkout shows one initial commit and uncommitted project changes. Each member needs real, attributable commits pushed to the group repository. |
| PHPUnit or Pest business-rule tests | Met in the current checkout | Pest feature tests cover academic-term availability, subject search and filters, enrollment rules, state changes, authorization, drops, reports, and account actions; the latest full run passed 61 tests and 375 assertions. |
| Laragon or equivalent | Met | The project is developed for Laragon on Windows. |
| Five functional modules excluding authentication | Present, but some are incomplete | Subject management, enrollment transactions, business rules, reports, activity logging, and profile controls exist; see the gaps below for missing functions within some modules. |
| Five application-specific classes | Met | Domain rules, `SeatCounter`, enrollment/drop/report services, controllers, policies, and models provide more than five application-specific classes. |
| Five related business tables | Met | The current business schema includes users, subjects, subject prerequisites, enrollments, drop logs, and audit logs. |
| Two roles with different permissions | Met | Student and teacher routes/actions are separated; teacher subject ownership is enforced. |
| CRUD for at least three major entities | Not clearly met | Subject CRUD exists but its form omits capacity and schedule fields. User management is self-service rather than administrator CRUD, and enrollments use a constrained transaction workflow rather than full generic CRUD. |
| End-to-end transaction with enforced rules and valid states | Met | The request → teacher decision → enrolled → drop flow uses services, rules, authorization, and database transactions. |
| Search, filtering, pagination, and error handling | Met for subject browsing and reports | Subject search supports code, name, and description, with term and availability filters and query-preserving pagination. Report date input is validated; domain and form errors are surfaced. |
| Two operational reports with date filters and print support | Met | Enrollment-versus-capacity and drop reports share inclusive date filters and have a browser print action. Enrollment counts filter currently enrolled records by `enrolled_at`; this is not an historical as-of report. |
| Responsive interface | Not sufficiently demonstrated | Viewport metadata exists, but most pages lack responsive layout rules and remain minimally styled. |

## Roles and workflows

### Student

- Registers and signs in as a student.
- Updates their profile and course, changes their password, or deactivates their own account.
- Browses active subjects and sees the offering teacher, assigned term, and availability.
- Searches by subject code, name, or description; filters by academic term and availability. Future offerings remain visible as “Not available yet.”
- Requests enrollment, then sees the pending or enrolled state.
- Cancels a pending request or drops an enrolled subject from the subject list.
- Views their own approval and drop history in **Log**.

### Teacher

- Registers and signs in as a teacher.
- Creates and manages academic terms, then creates, edits, and deletes their own subject offerings assigned to a term.
- Searches subjects by code, name, or description and filters by term.
- Reviews pending enrollment requests for owned subjects and approves or rejects them.
- Sees enrolled students on the dashboard and can drop a student with a reason.
- Views activity in **Log** and operational data in **Reports**.

There is no administrator role or account-management page. Deactivation is self-service and preserves historical records; teachers and students cannot reactivate accounts themselves.

## Enrollment and drop transaction

The main workflow is:

1. `POST /subjects/{subject}/enrollments` enters through `EnrollmentController`.
2. `EnrollmentService::request()` checks the student role and executes the request rules inside a database transaction.
3. A valid request creates a `pending` enrollment and an audit event.
4. A teacher's decision goes through the enrollment controller and `EnrollmentService::decide()`. It accepts only `pending → enrolled` or `pending → rejected`, verifies subject ownership, and checks approval rules before changing state.
5. A drop goes through `DropService::drop()`. It permits an enrolled record to become `dropped`, writes a `drop_logs` record and an audit event in the same transaction, and releases the seat invariant. A student may cancel their own pending request without creating a drop-log entry.

The checks cover duplicate pending/enrolled requests, active subjects, capacity, prerequisites, schedule conflicts, academic-term availability, role and ownership, and valid state changes. Enrollment is allowed only when the assigned term is active and today's date is inside its inclusive date range. Controllers handle HTTP input and responses; service and domain classes enforce the transaction rules.

## Log and Reports

- **Log** is an event history: it displays individual enrollment approvals and drops, including the student, course, subject, actor, and time, with role-based visibility.
- **Reports** are teacher-only summaries. Enrollment Per Subject shows currently enrolled records by subject against capacity for the teacher's subjects. Drops by Date Range filters drop records inclusively and shows the student, course, subject, actor, actor role, and reason. The same optional from/to date range filters enrollment counts by `enrolled_at` and drop rows by `dropped_at`. The page has a browser print action.

The enrollment report is a date-filtered count of records currently in the enrolled state, not an historical as-of report. The date range uses enrollment time; drop rows use drop time.

## Section 4 mandatory OOP requirements

| Principle | Implemented evidence | Assessment |
|---|---|---|
| Encapsulation | `SeatCounter` keeps capacity and occupied seats private. `reserveSeat()` refuses to exceed capacity, and `releaseSeat()` refuses to decrement below zero when used with a valid starting count. | Met; both operations are used by enrollment/drop workflows. |
| Inheritance | Concrete enrollment rules extend `EnrollmentRule`, which implements the shared final `check()` precondition and delegates to each subclass's `checkRule()`. | Met: the abstract parent centralizes student-role validation while each concrete rule supplies its own rule check. |
| Polymorphism | `EnrollmentService` runs request/approval lists of rule objects through the `EnrollmentRuleInterface` and calls the same `check()` method. | Met; each concrete rule performs a distinct check. |
| Abstraction | `EnrollmentRuleInterface` defines the common `check()` contract used by the service and rule classes. | Met. |

The exact file and method mapping is maintained in [OOP_MAPPING.md](OOP_MAPPING.md). The common role check is executed before every concrete rule check, and the rule set is used by live workflows and covered by feature tests.

## Section 5 required modules

| Module | Current implementation | Assessment |
|---|---|---|
| User Management | Student/teacher registration, role selection, profile/password changes, and self-deactivation. | Partial: no administrator interface to manage accounts or reactivate users. |
| Master Data | Teachers manage terms and create, edit, view, and delete their own subject offerings; subject records include capacity, schedule, units, active state, and term. Subject lists support search, term/availability filters, and pagination. | Implemented for the current subject and term scope. |
| Transactions | Students request/cancel enrollment; teachers approve/reject; enrolled records can be dropped and tracked. | Met for the implemented enrollment workflow. |
| Business Rules | Duplicate, active-subject, capacity, prerequisite, schedule, ownership, and state-transition checks. | Met and covered by feature tests. |
| Reports | Enrollment-versus-capacity and date-filtered drops with a shared date range and browser print support. | Implemented; enrollment counts are filtered by enrollment date and still represent rows currently in the enrolled state. |
| Audit Trail | Enrollment requests/decisions/cancellations/drops and account deactivation create audit events. | Partial: subject CRUD and ordinary profile changes are not currently audited. |

Authentication is not counted as a module. Six functional areas are present, but that count alone does not satisfy the missing functions noted above.

## Data model

The main business tables are:

- `users`
- `academic_terms`
- `subjects`
- `subject_prerequisites`
- `enrollments`
- `drop_logs`
- `audit_logs`

`drop_requests` remains as a legacy table. The current approval workflow stores decisions on `enrollments`; completed drops are stored in `drop_logs`. See the [ERD](ERD.md) and its [editable draw.io source](EZ-Enroll-ERD.drawio) for keys and cardinalities.

## Authorization and audit

Authenticated routes use role middleware, and policies enforce subject/enrollment ownership. Inactive users are rejected during login. Enrollment requests, decisions, cancellations, drops, and account deactivation create audit events. Subject CRUD and ordinary profile edits are not currently audited.

## Verification

The latest `php artisan test --compact` run passed **61 tests with 375 assertions**. Focused feature tests cover academic-term management and availability, subject search and filters, enrollment rules and state transitions, reports, and existing authentication, authorization, drop, audit, and profile workflows.

## Remaining work against the assignment

The current implementation is functional but should not yet be described as fully compliant:

1. Clarify and implement full CRUD for at least three major entities; add an appropriate account-management/activation workflow if required by the instructor.
2. Improve responsive layouts and verify them at narrow screen sizes.
3. Finish project submission materials: user instructions, requirements/scope, screenshots, test plan/results, third-party library acknowledgments, and individual contribution records.
4. Record each student's real contributions in Git commits and push them to the group repository. The local checkout currently does not provide sufficient per-member commit evidence.

The chronological record of changes is in [LOG.md](LOG.md).
