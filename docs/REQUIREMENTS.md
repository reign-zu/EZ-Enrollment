# EZ Enroll — Introduction, Scope, and Requirements

**Course:** CS06 Object-Oriented Programming — Final Project, Section CS B
**Group 10 — Student Enrollment** (ESCOTO, Michael Ray Angelo Atibula · SABADO, Rainier Lloyd Javier · SANCHEZ, Princes Dea Flores)
**Repository:** <https://github.com/reign-zu/EZ-Enrollment>

## 1. Introduction

EZ Enroll is a student enrollment system developed as the final project for 
CS06 Object-Oriented Programming. It allows students to browse available 
subjects, submit enrollment requests, and drop subjects online, while 
teachers can manage their subjects and approve or reject requests. The 
system also records enrollment decisions and drops so that both students 
and teachers can review relevant activity.

## 2. Problem statement

When enrollment requests, approvals, and subject drops are handled in 
person at the administration building, students often struggle to track the 
status of their requests, and the process is tedious. EZ Enroll addresses 
this problem by bringing subject selection, enrollment decisions, and drop 
history into one application, with built-in rules that help prevent invalid 
enrollment actions.

## 3. Objectives

We set out to help the in-person enrollment process with a single online 
system where students can enroll and drop subjects, teachers can make 
decisions. Every action is recorded such as approvals and drops, provide 
reports on current subject enrollment and dated drops, and demonstrate 
object-oriented programming through application-specific classes and logic.

## 4. Scope

### In scope

- Registration, login, logout, profile editing, password change, self-deactivation (student and teacher).
- Subject offerings and academic terms.
- Enrollment transaction: request, cancel (pending), approve/reject, drop (by student or by owning teacher).
- Student and teacher dashboards; role-scoped Log; teacher reports.
- Audit records of important events.
- Seeders with sample data; Pest feature tests.

### Out of scope (current version)

- Administrator role and account-management/reactivation screens.
- Grades, payments/assessment of fees, email notifications.
- A user interface for editing subject prerequisites (they are seeded).
- A general audit-log viewer.

## 5. Users and roles

| Role | Description | Permissions |
|---|---|---|
| **Student** | Registers with a course. | Browse active, teacher-owned subjects; search/filter; request enrollment; cancel a pending request; drop own enrolled subject; view own Log; edit own profile. |
| **Teacher** | Registers without a course. | Manage own subjects; manage academic terms; approve/reject pending requests for own subjects; drop students from own subjects (with a reason); view Log and Reports; edit own profile. |

## 6. Functional requirements

| ID | Requirement |
|---|---|
| FR-01 | A visitor can register as a student (course required) or a teacher (course not allowed); passwords are hashed and must be confirmed (min. 8 characters). |
| FR-02 | A user can log in and out; failed logins are throttled; deactivated accounts cannot log in. |
| FR-03 | A user can edit their name/email (and course for students), change their password with the current password, and deactivate their account with the current password. |
| FR-04 | A teacher can create, view, edit, and delete subjects they own, with code (unique), name, units, capacity, day, start/end time, academic term, active flag, and description. |
| FR-05 | A teacher can create, edit, and delete academic terms; year + semester must be unique; end date must not precede start date; a term assigned to subjects cannot be deleted. |
| FR-06 | A student can list active subjects taught by a teacher and search by code, name, or description, and filter by term and availability; results are paginated and keep their filters. |
| FR-07 | A student can request enrollment in a subject; the request is accepted only if all request rules pass (FR-12). |
| FR-08 | A student can cancel a pending request (no drop-log entry) and drop an enrolled subject (drop-log entry). |
| FR-09 | A teacher can list pending requests for their own subjects and approve or reject each one; approval re-checks the approval rules. |
| FR-10 | A teacher can drop an enrolled student from their own subject, supplying a reason. |
| FR-11 | Students see their own approvals/drops in **Log**; teachers see approvals/drops for their subjects. |
| FR-12 | Business rules: subject active and owned by a teacher; term active and today inside its inclusive date range; seat available; all prerequisites completed; no schedule overlap with enrolled subjects; no duplicate pending/enrolled request. |
| FR-13 | Valid state transitions only: `pending → enrolled`, `pending → rejected`, `enrolled → dropped`; pending requests may be cancelled by their student. |
| FR-14 | Teachers can open **Enrollment Per Subject** (enrolled vs. capacity) and **Drops by Date Range**, filtered by optional inclusive from/to dates, and print the page. |
| FR-15 | Requests, decisions, cancellations, drops, and account deactivations are written to `audit_logs`. |
| FR-16 | Students cannot reach teacher routes; teachers cannot act on another teacher's subjects or enrollments. |

## 7. Non-functional requirements

| ID | Category | Requirement |
|---|---|---|
| NFR-01 | Security | Authentication on all non-public routes; authorization by role middleware and policies; CSRF protection; hashed passwords; no secrets in the repository. |
| NFR-02 | Data integrity | Enrollment state changes run in database transactions with row locks (`lockForUpdate`) so concurrent requests cannot oversell seats; a failure rolls back the whole transaction. |
| NFR-03 | Maintainability | MVC with thin controllers; business logic in `app/Services` and `app/Domain`; PSR-4 autoloading; Laravel Pint style. |
| NFR-04 | Testability | Core business rules covered by automated Pest tests using an isolated test database. |
| NFR-05 | Usability | Consistent navigation, clear validation and error messages, confirmation on destructive actions. |
| NFR-06 | Responsiveness | Pages declare a viewport and use fluid layouts so they remain usable on narrow screens (verify during demo). |
| NFR-07 | Portability | Runs on PHP 8.3+, MySQL/MariaDB, under Laragon/Herd/XAMPP. |
| NFR-08 | Performance | Lists are paginated (10 per page); queries eager-load relations to avoid N+1 queries. |
| NFR-09 | Auditability | Important events are timestamped with the acting user. |

## 8. Assumptions and constraints

- One teacher owns each subject offering; each offering belongs to one academic term.
- "Completed prerequisite" is currently interpreted as a prerequisite subject in the student's `enrolled` state, because the system has no grading module.
- Demonstration data is created by seeders; there are no production data dumps in the repository.
