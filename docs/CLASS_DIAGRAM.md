# EZ Enroll — Class Diagram

Visibility: `+` public, `#` protected, `-` private. Types follow the source. This diagram matches the code in `app/`. Laravel framework base classes (`Model`, `Controller`, `Authenticatable`, `FormRequest`) are omitted except where noted; the legacy `DropRequest` model/controller are listed at the end and are not part of the workflow.

## 1. Domain layer (OOP core)

```mermaid
classDiagram
    direction TB
    class EnrollmentRuleInterface {
        <<interface>>
        +check(User student, Subject subject) void
    }
    class EnrollmentRule {
        <<abstract>>
        +check(User student, Subject subject) void
        #checkRule(User student, Subject subject)* void
    }
    class ActiveSubjectRule {
        #checkRule(User student, Subject subject) void
    }
    class AcademicTermRule {
        #checkRule(User student, Subject subject) void
    }
    class CapacityRule {
        #checkRule(User student, Subject subject) void
    }
    class PrerequisiteRule {
        #checkRule(User student, Subject subject) void
    }
    class ScheduleConflictRule {
        #checkRule(User student, Subject subject) void
    }
    class DuplicateEnrollmentRule {
        #checkRule(User student, Subject subject) void
    }
    class SeatCounter {
        -int capacity
        -int occupiedSeats
        +__construct(int capacity, int occupiedSeats)
        +reserveSeat() void
        +releaseSeat() void
    }
    class EnrollmentException {
    }
    class EnrollmentStatus {
        <<enumeration>>
        Pending
        Enrolled
        Rejected
        Dropped
    }

    EnrollmentRuleInterface <|.. EnrollmentRule : implements
    EnrollmentRule <|-- ActiveSubjectRule
    EnrollmentRule <|-- AcademicTermRule
    EnrollmentRule <|-- CapacityRule
    EnrollmentRule <|-- PrerequisiteRule
    EnrollmentRule <|-- ScheduleConflictRule
    EnrollmentRule <|-- DuplicateEnrollmentRule
    CapacityRule ..> SeatCounter : creates and reserves
    EnrollmentRule ..> EnrollmentException : throws
    SeatCounter ..> EnrollmentException : throws
```

`EnrollmentException` extends PHP's `DomainException`. `check()` is `final` in `EnrollmentRule` (template method); `capacity` is also `readonly`.

## 2. Services, controllers, policies, middleware

```mermaid
classDiagram
    direction LR
    class EnrollmentService {
        +request(User student, Subject subject) Enrollment
        +decide(User teacher, Enrollment enrollment, EnrollmentStatus decision) Enrollment
        -requestRules() list~EnrollmentRuleInterface~
        -approvalRules() list~EnrollmentRuleInterface~
    }
    class DropService {
        +drop(User actor, Enrollment enrollment, string reason) bool
    }
    class ReportService {
        +enrollmentPerSubject(User teacher, string from, string to) Collection
        +dropsByDateRange(User teacher, string from, string to) Collection
    }

    class EnrollmentController {
        +pending(Request) View
        +store(Request, Subject, EnrollmentService) RedirectResponse
        +destroy(Request, Enrollment, DropService) RedirectResponse
        +teacherDrop(Request, Enrollment, DropService) RedirectResponse
        +decide(Request, Enrollment, EnrollmentService) RedirectResponse
        -authenticatedUser(Request) User
    }
    class SubjectController {
        +index(Request) View
        +create() View
        +store(Request) RedirectResponse
        +show(Subject) View
        +edit(Subject) View
        +update(Request, Subject) RedirectResponse
        +destroy(Subject) RedirectResponse
        -applySearch(Builder, string) void
        -applyTermFilter(Builder, string) void
        -applyAvailabilityFilter(Builder, string) void
    }
    class AcademicTermController {
        +index() View
        +create() View
        +store(Request) RedirectResponse
        +edit(AcademicTerm) View
        +update(Request, AcademicTerm) RedirectResponse
        +destroy(AcademicTerm) RedirectResponse
    }
    class AuthController {
        +showLogin() View
        +login(LoginRequest) RedirectResponse
        +showRegistration() View
        +register(Request) RedirectResponse
        +logout(Request) RedirectResponse
    }
    class ProfileController {
        +edit(Request) View
        +update(Request) RedirectResponse
        +deactivate(Request) RedirectResponse
    }
    class DashboardController {
        +index(Request) View
    }
    class DropLogController {
        +index(Request) View
    }
    class ReportController {
        +index(Request, ReportService) View
    }

    class SubjectPolicy {
        +viewAny(User) bool
        +view(User, Subject) bool
        +create(User) bool
        +update(User, Subject) bool
        +delete(User, Subject) bool
    }
    class EnrollmentPolicy {
        +viewAny(User) bool
        +drop(User, Enrollment) bool
        +dropAsTeacher(User, Enrollment) bool
        +decide(User, Enrollment) bool
    }
    class EnsureUserHasRole {
        +handle(Request, Closure, string... roles) Response
    }
    class LoginRequest {
        +authenticate() void
    }

    EnrollmentController ..> EnrollmentService : request, decide
    EnrollmentController ..> DropService : drop
    ReportController ..> ReportService
    AuthController ..> LoginRequest
    EnrollmentController ..> EnrollmentPolicy : route can middleware
    SubjectController ..> SubjectPolicy : route can middleware
```

`EnrollmentService` depends on the rule classes from section 1 (see below); `DropService` depends on `SeatCounter`.

```mermaid
classDiagram
    direction LR
    class EnrollmentService
    class DropService
    class EnrollmentRuleInterface {
        <<interface>>
    }
    class SeatCounter
    class AuditLog
    class DropLog
    class Enrollment
    EnrollmentService ..> EnrollmentRuleInterface : iterates rule objects
    EnrollmentService ..> Enrollment : creates, updates
    EnrollmentService ..> AuditLog : writes
    DropService ..> SeatCounter : releaseSeat
    DropService ..> DropLog : writes
    DropService ..> AuditLog : writes
    DropService ..> Enrollment : updates or deletes
```

## 3. Models and relationships

```mermaid
classDiagram
    direction TB
    class User {
        +int id
        +string name
        +string email
        -string password
        +string role
        +string course
        +bool is_active
        +enrollments() HasMany
        +teachingSubjects() HasMany
        +dropLogs() HasMany
        +performedDropLogs() HasMany
        +auditLogs() HasMany
    }
    class AcademicTerm {
        +int id
        +string academic_year
        +string semester
        +date start_date
        +date end_date
        +bool is_active
        +subjects() HasMany
        +isEnrollmentOpen() bool
        +enrollmentAvailabilityMessage() string
    }
    class Subject {
        +int id
        +string subject_code
        +string subject_name
        +string description
        +int units
        +int capacity
        +string schedule_day
        +time start_time
        +time end_time
        +int teacher_id
        +int academic_term_id
        +bool is_active
        +teacher() BelongsTo
        +academicTerm() BelongsTo
        +enrollments() HasMany
        +prerequisites() BelongsToMany
        +requiredFor() BelongsToMany
    }
    class Enrollment {
        +int id
        +int student_id
        +int subject_id
        +int decided_by
        +EnrollmentStatus status
        +datetime requested_at
        +datetime decided_at
        +datetime enrolled_at
        +student() BelongsTo
        +subject() BelongsTo
        +decidedBy() BelongsTo
        +dropLog() HasOne
    }
    class DropLog {
        +int id
        +int enrollment_id
        +int student_id
        +int subject_id
        +int dropped_by
        +string dropped_by_role
        +string reason
        +datetime dropped_at
        +enrollment() BelongsTo
        +student() BelongsTo
        +subject() BelongsTo
        +droppedBy() BelongsTo
    }
    class AuditLog {
        +int id
        +int user_id
        +string action
        +string entity_type
        +int entity_id
        +array details
        +string description
        +user() BelongsTo
        +enrollment() BelongsTo
    }
    class EnrollmentStatus {
        <<enumeration>>
        Pending
        Enrolled
        Rejected
        Dropped
    }

    User "0..1" --> "0..*" Subject : teaches
    AcademicTerm "1" --> "0..*" Subject : offers
    Subject "0..*" --> "0..*" Subject : prerequisite of
    User "1" --> "0..*" Enrollment : requests as student
    User "0..1" --> "0..*" Enrollment : decides as teacher
    Subject "1" --> "0..*" Enrollment : receives
    Enrollment "1" --> "0..1" DropLog : completed drop
    User "1" --> "0..*" DropLog : dropped student
    User "0..1" --> "0..*" DropLog : performed drop
    Subject "1" --> "0..*" DropLog : dropped subject
    User "0..1" --> "0..*" AuditLog : actor
    Enrollment --> EnrollmentStatus : status
```

`User` extends Laravel's `Authenticatable`; the other models extend `Model`. `AuditLog::enrollment()` links through `entity_id` for enrollment events. `password` is hidden and hashed by the model.

## 4. Legacy classes (unused by the workflow)

`App\Models\DropRequest` (table `drop_requests`; relations `enrollment()`, `student()`, `teacher()`) and `App\Http\Controllers\DropRequestController` (empty). Approvals are stored on `enrollments`; completed drops are stored in `drop_logs`. They remain only because the original migration exists.
