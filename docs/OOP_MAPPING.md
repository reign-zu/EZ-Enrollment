# OOP Mapping

This document points to the **exact files, classes, and methods** that demonstrate the four mandatory OOP principles. All of it is student-authored, executed business logic in the enrollment workflow — not Laravel's built-in inheritance. Everything listed runs in the live request and approval flows and is covered by Pest tests.

## 1. Summary

| Principle | Class / file | Key members | Executed by |
|---|---|---|---|
| **Encapsulation** | `app/Domain/Enrollment/SeatCounter.php` | `private readonly int $capacity`, `private int $occupiedSeats`, constructor, `reserveSeat()`, `releaseSeat()` | `CapacityRule::checkRule()` and `DropService::drop()` |
| **Inheritance** | `app/Domain/Enrollment/EnrollmentRule.php` (abstract parent) | `final check()`, `abstract protected checkRule()` | Six child classes in `app/Domain/Enrollment/Rules/` |
| **Polymorphism** | `app/Services/EnrollmentService.php` | `requestRules()`, `approvalRules()`, loops in `request()` and `decide()` | Every enrollment request and approval |
| **Abstraction** | `app/Domain/Enrollment/EnrollmentRuleInterface.php` and `EnrollmentRule` | `check(User $student, Subject $subject): void` | `EnrollmentService` depends only on this contract |

## 2. Encapsulation

**File:** `app/Domain/Enrollment/SeatCounter.php`

- State is `private`: `$capacity` is also `readonly` (cannot change after construction); `$occupiedSeats` can change only through the two public methods.
- **Protected invariant:** `0 ≤ occupiedSeats ≤ capacity`.
  - The constructor rejects negative capacity or occupancy (`InvalidArgumentException`).
  - `reserveSeat()` throws `EnrollmentException` when `occupiedSeats >= capacity` — a full subject cannot take another seat.
  - `releaseSeat()` throws `EnrollmentException` when `occupiedSeats === 0` — occupancy can never go below zero.
- **Used in:** `app/Domain/Enrollment/Rules/CapacityRule.php::checkRule()` (builds a `SeatCounter` from the current enrolled count and calls `reserveSeat()`), and `app/Services/DropService.php::drop()` (calls `releaseSeat()` before marking an enrollment dropped).
- **Tests:** `tests/Feature/EnrollmentWorkflowTest.php` — *full and inactive subjects cannot be requested*; *dropping an enrollment frees a seat for another student*.

Other encapsulation examples: Eloquent `$fillable` lists on every model restrict mass assignment; `protected function casts()` hides conversion; `EnrollmentController::authenticatedUser()` and `EnrollmentService::requestRules()/approvalRules()` are private helpers; `Enrollment::$status` is cast to the `EnrollmentStatus` enum so only the four valid states can be held.

## 3. Inheritance

**Hierarchy**

```
EnrollmentRuleInterface            (interface)
        ▲ implements
EnrollmentRule                     (abstract; shared template method)
        ▲ extends
 ├── ActiveSubjectRule
 ├── AcademicTermRule
 ├── CapacityRule
 ├── PrerequisiteRule
 ├── ScheduleConflictRule
 └── DuplicateEnrollmentRule
```

**Files:** `app/Domain/Enrollment/EnrollmentRule.php` and `app/Domain/Enrollment/Rules/*.php`.

- `EnrollmentRule::check()` is `final public`: it performs the behavior **common to every rule** — rejecting any user who is not a student (`EnrollmentException`) — and then calls the abstract hook `checkRule()`.
- Each child overrides only `protected function checkRule(User $student, Subject $subject): void` and throws `EnrollmentException` when its own rule fails.
- **Justification:** all six rules share the same signature, the same precondition, and the same failure type, but differ in what they verify. A parent class removes six copies of the role check and makes it impossible for a child to skip it (the template method is `final`). This is a genuine "is-a" relationship (a `CapacityRule` *is an* enrollment rule), not an artificial hierarchy.
- **Test:** *enrollment rule inheritance enforces a shared student-role precondition* — passing a teacher to `CapacityRule::check()` throws the parent's message.

## 4. Polymorphism

**File:** `app/Services/EnrollmentService.php`

```php
foreach ($this->requestRules() as $rule) {   // list<EnrollmentRuleInterface>
    $rule->check($student, $subject);        // same call, different behaviour
}
```

- `request()` runs six rules (`ActiveSubjectRule`, `AcademicTermRule`, `CapacityRule`, `PrerequisiteRule`, `ScheduleConflictRule`, `DuplicateEnrollmentRule`).
- `decide()` runs five of them (`approvalRules()` — all except the duplicate check, because the pending request itself already exists) when a teacher approves.
- The service never tests which concrete class it holds; each object answers `check()` in its own way — a capacity rule counts seats, a prerequisite rule queries completed subjects, a schedule rule compares times.
- **Real workflow:** a student presses *Request Enrollment* → `EnrollmentController::store()` → `EnrollmentService::request()` → the rule list. A new rule can be added by creating one class and listing it in `requestRules()`, without changing the loop.
- **Tests:** the enrollment workflow tests for capacity, inactive subjects, term window, prerequisites, schedule conflicts, and duplicates each exercise a different concrete rule through the same call.

## 5. Abstraction

- **Interface:** `app/Domain/Enrollment/EnrollmentRuleInterface.php` — a single method, `check(User $student, Subject $subject): void`. It hides *how* any rule decides; callers only know that a violation throws `EnrollmentException`.
- **Abstract class:** `EnrollmentRule` implements the interface, supplies the shared `check()`, and leaves `checkRule()` abstract so each child must supply its own logic.
- `EnrollmentService::requestRules()` and `approvalRules()` are typed `list<EnrollmentRuleInterface>`, so the service is decoupled from concrete rules.
- **Service layer abstraction:** controllers call `EnrollmentService`, `DropService`, and `ReportService` and do not contain SQL or business rules.

## 6. Request trace (route → controller → service → model)

**Student requests enrollment**

1. `routes/web.php` — `POST /subjects/{subject}/enrollments` (`enrollments.store`) inside `auth` + `role:student`.
2. `app/Http/Middleware/EnsureUserHasRole.php::handle()` — 403 unless role is `student`.
3. `app/Http/Controllers/EnrollmentController.php::store()` — resolves `EnrollmentService`, catches `EnrollmentException` and flashes the message.
4. `app/Services/EnrollmentService.php::request()` — opens `DB::transaction`, locks the `Subject` row, runs the polymorphic rules, creates the `Enrollment` (`status = pending`) and an `AuditLog` row.
5. Models: `app/Models/Enrollment.php`, `Subject.php`, `AuditLog.php`.

**Teacher approves**

`PATCH /teacher/enrollments/{enrollment}` → `role:teacher` → `can:decide,enrollment` (`EnrollmentPolicy::decide()`) → `EnrollmentController::decide()` (validates `decision`) → `EnrollmentService::decide()` (locks rows, verifies `pending` state and ownership, re-runs `approvalRules()`, sets `status`, `decided_by`, `decided_at`, `enrolled_at`, writes an audit entry).

**Drop**

`DELETE /enrollments/{enrollment}` (student) or `DELETE /teacher/enrollments/{enrollment}/drop` (teacher) → `EnrollmentPolicy::drop()` / `dropAsTeacher()` → `EnrollmentController::destroy()` / `teacherDrop()` → `DropService::drop()` (transaction; `SeatCounter::releaseSeat()`; `status = dropped`; `DropLog` + `AuditLog`). A student cancelling a *pending* request deletes the row and writes only an audit entry.

## 7. Validation, authorization, and invalid-transaction prevention

| Concern | Where |
|---|---|
| Input validation | `$request->validate()` in `AuthController::register()`, `SubjectController::store()/update()/index()`, `AcademicTermController::store()/update()`, `EnrollmentController::decide()/teacherDrop()`, `ReportController::index()`, `ProfileController`; `LoginRequest` for login |
| Authentication | `auth` / `guest` middleware in `routes/web.php`; `LoginRequest::authenticate()` (throttled, rejects inactive users) |
| Authorization | `EnsureUserHasRole` (role gate); `SubjectPolicy` (`view`, `create`, `update`, `delete`); `EnrollmentPolicy` (`drop`, `dropAsTeacher`, `decide`) |
| Invalid transitions | `EnrollmentService::decide()` accepts only `pending → enrolled/rejected`; `DropService::drop()` accepts only `enrolled → dropped` or a student cancelling `pending`; `EnrollmentStatus` enum limits values |
| Atomicity / concurrency | `DB::transaction()` + `lockForUpdate()` in both services; test *drop logging failure rolls back the enrollment drop and drop log* |

## 8. Other application mappings

| Feature | Files |
|---|---|
| Authentication flow | `routes/web.php` → `Http/Requests/Auth/LoginRequest.php::authenticate()` → `Http/Controllers/AuthController.php` (`login`, `register`, `logout`) → `Models/User.php` |
| Profile and deactivation | `Http/Controllers/ProfileController.php` (`edit`, `update`, `deactivate`) → `Models/User.php`, `Models/AuditLog.php` |
| Academic terms | `Models/AcademicTerm.php` (`isEnrollmentOpen()`, `enrollmentAvailabilityMessage()`), `Http/Controllers/AcademicTermController.php`, `Domain/Enrollment/Rules/AcademicTermRule.php` |
| Subject management/search | `Http/Controllers/SubjectController.php` (`index`, `create`, `store`, `show`, `edit`, `update`, `destroy`), `Policies/SubjectPolicy.php` |
| Dashboards | `Http/Controllers/DashboardController.php::index()` → `resources/views/welcome.blade.php` |
| Log | `Http/Controllers/DropLogController.php::index()` → `resources/views/drop_logs/index.blade.php` |
| Reports | `Http/Controllers/ReportController.php::index()` → `Services/ReportService.php` (`enrollmentPerSubject()`, `dropsByDateRange()`) → `resources/views/reports/index.blade.php` |
| Eloquent relationships | `User` (`enrollments()`, `teachingSubjects()`, `dropLogs()`, `performedDropLogs()`, `auditLogs()`), `Subject` (`teacher()`, `academicTerm()`, `enrollments()`, `prerequisites()`, `requiredFor()`), `Enrollment` (`student()`, `subject()`, `decidedBy()`, `dropLog()`), `DropLog`, `AuditLog`, `AcademicTerm` |

## 9. Honest notes for the defense

- `SeatCounter` is created on demand from a database count rather than stored on the `Subject`; the invariant is guaranteed inside the object, and the database row lock (`lockForUpdate`) prevents two requests from reading the same count at once.
- Classes vs. objects: `CapacityRule` is a class; `new CapacityRule` inside `requestRules()` is an object (instance) with its own behavior; `SeatCounter` instances hold separate state per subject.
- `app/Models/DropRequest.php` and `Http/Controllers/DropRequestController.php` (empty) are legacy and are **not** part of the OOP evidence.
