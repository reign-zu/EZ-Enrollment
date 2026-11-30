# EZ-Enroll Class Diagram

The diagram shows the implemented model, authorization, student enrollment/drop workflow, and reporting classes.

```mermaid
classDiagram
    class User {
        +enrollments() HasMany
        +teachingSubjects() HasMany
        +dropLogs() HasMany
        +performedDropLogs() HasMany
        +auditLogs() HasMany
    }
    class Subject {
        +teacher() BelongsTo
        +academicTerm() BelongsTo
        +enrollments() HasMany
        +prerequisites() BelongsToMany
        +requiredFor() BelongsToMany
    }
    class AcademicTerm {
        +subjects() HasMany
        +isEnrollmentOpen() bool
        +enrollmentAvailabilityMessage() ?string
    }
    class Enrollment {
        +status EnrollmentStatus
        +student() BelongsTo
        +subject() BelongsTo
        +decidedBy() BelongsTo
        +dropRequests() HasMany
        +dropLog() HasOne
    }
    class DropLog {
        +enrollment() BelongsTo
        +student() BelongsTo
        +subject() BelongsTo
        +droppedBy() BelongsTo
    }
    class AuditLog {
        +user() BelongsTo
        +enrollment() BelongsTo
    }
    class DropRequest {
        +enrollment() BelongsTo
        +student() BelongsTo
        +teacher() BelongsTo
    }
    class EnrollmentStatus {
        <<enumeration>>
        Pending
        Enrolled
        Rejected
        Dropped
    }
    class SubjectPolicy {
        +viewAny(user) bool
        +view(user, subject) bool
        +create(user) bool
        +update(user, subject) bool
        +delete(user, subject) bool
    }
    class EnrollmentPolicy {
        +viewAny(user) bool
        +drop(user, enrollment) bool
        +dropAsTeacher(user, enrollment) bool
        +decide(user, enrollment) bool
    }
    class EnrollmentRuleInterface {
        <<interface>>
        +check(student, subject) void
    }
    class EnrollmentRule {
        +check(student, subject) void
        #checkRule(student, subject) void
        <<abstract>>
    }
    class ActiveSubjectRule
    class CapacityRule
    class DuplicateEnrollmentRule
    class PrerequisiteRule
    class ScheduleConflictRule
    class AcademicTermRule
    class SeatCounter {
        -capacity int
        -occupiedSeats int
        +reserveSeat() void
        +releaseSeat() void
    }
    class EnrollmentService {
        +request(student, subject) Enrollment
        +decide(teacher, enrollment, decision) Enrollment
    }
    class EnrollmentController {
        +teacherDrop(request, enrollment, dropService) RedirectResponse
    }
    class DashboardController {
        +index(request) View
    }
    class DropLogController {
        +index(request) View
    }
    class ReportController {
        +index(request, reportService) View
    }
    class ReportService {
        +enrollmentPerSubject(teacher) Collection
        +dropsByDateRange(teacher, from, to) Collection
    }
    class ProfileController {
        +edit(request) View
        +update(request) RedirectResponse
        +deactivate(request) RedirectResponse
    }
    class DropService {
        +drop(actor, enrollment, reason) bool
    }
    class EnsureUserHasRole {
        +handle(request, next, roles) Response
    }

    User "0..1" --> "0..*" Subject : teaches
    User "1" --> "0..*" Enrollment : requests
    User "0..1" --> "0..*" Enrollment : decides
    Subject "1" --> "0..*" Enrollment : receives
    Subject "0..*" --> "0..*" Subject : prerequisite relationship
    AcademicTerm "1" --> "0..*" Subject : offers
    Enrollment "1" --> "0..1" DropLog : completed drop
    User "1" --> "0..*" DropLog : dropped student
    User "0..1" --> "0..*" DropLog : drop actor
    Subject "1" --> "0..*" DropLog : dropped subject
    User "0..1" --> "0..*" AuditLog : actor
    Enrollment "1" --> "0..*" DropRequest : legacy requests
    User "1" --> "0..*" DropRequest : student
    User "0..1" --> "0..*" DropRequest : reviewer
    Enrollment --> EnrollmentStatus : status
    AuditLog ..> Enrollment : references approved enrollment
    EnrollmentRuleInterface <|.. EnrollmentRule
    EnrollmentRule <|-- ActiveSubjectRule
    EnrollmentRule <|-- CapacityRule
    EnrollmentRule <|-- DuplicateEnrollmentRule
    EnrollmentRule <|-- PrerequisiteRule
    EnrollmentRule <|-- ScheduleConflictRule
    EnrollmentRule <|-- AcademicTermRule
    EnrollmentService ..> EnrollmentRuleInterface : checks rules
    DashboardController ..> Enrollment : lists enrolled students
    DropLogController ..> DropLog : displays history
    ReportController ..> ReportService : generates reports
    ReportService ..> Subject : counts current enrollments
    ReportService ..> DropLog : filters by date and subject owner
    ProfileController ..> User : updates own profile
    EnrollmentController ..> DropService : teacher drop action
    DropService ..> DropLog : records actor and student
    CapacityRule ..> SeatCounter : reserves
    DropService ..> SeatCounter : releases
    SubjectPolicy ..> Subject
    EnrollmentPolicy ..> Enrollment
```
