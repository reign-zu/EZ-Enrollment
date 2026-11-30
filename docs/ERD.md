# EZ Enroll — Entity Relationship Diagram

This ERD reflects the current migrations in `database/migrations/`. The editable draw.io version is [EZ-Enroll-ERD.drawio](./EZ-Enroll-ERD.drawio).

Business tables: `users`, `academic_terms`, `subjects`, `subject_prerequisites`, `enrollments`, `drop_logs`, `audit_logs`. The legacy `drop_requests` table is retained but unused. Laravel framework tables (`sessions`, `cache`, `jobs`, `password_reset_tokens`, `migrations`) are omitted.

```mermaid
erDiagram
    USERS {
        bigint id PK
        string name
        string email UK
        string role
        string course
        boolean is_active
    }
    SUBJECTS {
        bigint id PK
        string subject_code UK
        string subject_name
        smallint units
        smallint capacity
        string schedule_day
        time start_time
        time end_time
        bigint teacher_id FK
        bigint academic_term_id FK
        boolean is_active
    }
    ACADEMIC_TERMS {
        bigint id PK
        string academic_year
        string semester
        date start_date
        date end_date
        boolean is_active
    }
    SUBJECT_PREREQUISITES {
        bigint subject_id PK, FK
        bigint prerequisite_id PK, FK
    }
    ENROLLMENTS {
        bigint id PK
        bigint student_id FK
        bigint subject_id FK
        string status
        timestamp requested_at
        timestamp decided_at
        bigint decided_by FK
        timestamp enrolled_at
    }
    DROP_LOGS {
        bigint id PK
        bigint enrollment_id FK, UK
        bigint student_id FK
        bigint subject_id FK
        bigint dropped_by FK
        string dropped_by_role
        text reason
        timestamp dropped_at
    }
    AUDIT_LOGS {
        bigint id PK
        bigint user_id FK
        string action
        string entity_type
        bigint entity_id
        json details
        text description
        timestamp created_at
    }
    DROP_REQUESTS {
        bigint id PK
        bigint enrollment_id FK
        bigint student_id FK
        bigint reviewed_by FK
        text reason
        string status
        text teacher_remarks
        timestamp reviewed_at
    }

    USERS o|--o{ SUBJECTS : teaches
    ACADEMIC_TERMS ||--o{ SUBJECTS : offers
    USERS ||--o{ ENROLLMENTS : requests
    USERS o|--o{ ENROLLMENTS : decides
    SUBJECTS ||--o{ ENROLLMENTS : receives
    SUBJECTS ||--o{ SUBJECT_PREREQUISITES : requires
    SUBJECTS ||--o{ SUBJECT_PREREQUISITES : prerequisite
    ENROLLMENTS ||--o| DROP_LOGS : records
    USERS ||--o{ DROP_LOGS : is_dropped_student
    USERS o|--o{ DROP_LOGS : performs_drop
    SUBJECTS ||--o{ DROP_LOGS : is_dropped_subject
    USERS o|--o{ AUDIT_LOGS : performs
    ENROLLMENTS ||--o{ DROP_REQUESTS : has_legacy_requests
    USERS ||--o{ DROP_REQUESTS : requests
    USERS o|--o{ DROP_REQUESTS : reviews
```

## Entities, keys, and cardinalities

| Relationship | Cardinality | Foreign key | Meaning |
|---|---|---|---|
| `users` teaches `subjects` | 1 teacher : 0..N subjects | `subjects.teacher_id` (nullable, → `users.id`) | A teacher owns many offerings. |
| `academic_terms` offers `subjects` | 1 term : 0..N subjects | `subjects.academic_term_id` | Each offering belongs to one term (nullable only for legacy rows; required for new ones). |
| `subjects` ↔ `subjects` prerequisites | M : N | `subject_prerequisites.subject_id`, `.prerequisite_id` (composite PK) | A subject can require many subjects and be required by many. |
| `users` (student) requests `enrollments` | 1 : 0..N | `enrollments.student_id` | A student's requests. |
| `users` (teacher) decides `enrollments` | 0..1 : 0..N | `enrollments.decided_by` (nullable) | Set when approved or rejected. |
| `subjects` receives `enrollments` | 1 : 0..N | `enrollments.subject_id` | Requests for a subject. |
| `enrollments` records `drop_logs` | 1 : 0..1 | `drop_logs.enrollment_id` (unique) | At most one completed-drop log per enrollment. |
| `users` is dropped student in `drop_logs` | 1 : 0..N | `drop_logs.student_id` | |
| `users` performs drop in `drop_logs` | 0..1 : 0..N | `drop_logs.dropped_by` | Actor (student or teacher); `dropped_by_role` stores their role. |
| `subjects` in `drop_logs` | 1 : 0..N | `drop_logs.subject_id` | |
| `users` performs `audit_logs` | 0..1 : 0..N | `audit_logs.user_id` (nullable) | `entity_type` + `entity_id` form a polymorphic reference (e.g. `enrollment`, `user`). |

## Constraints and notes

- `users.email` and `subjects.subject_code` are unique. `academic_terms` has a unique (`academic_year`, `semester`) index.
- `enrollments.status` holds `pending`, `enrolled`, `rejected`, or `dropped` (the `EnrollmentStatus` enum). `requested_at`, `decided_at`, and `enrolled_at` record the lifecycle.
- Delete rules: `subjects.academic_term_id` is `RESTRICT` (a term in use cannot be deleted; `AcademicTermController::destroy()` also checks and shows a message); `drop_logs` foreign keys to enrollments, students, and subjects are `RESTRICT` so history is retained; `audit_logs.user_id`, `enrollments.decided_by`, and `subjects.teacher_id` are `SET NULL`; `enrollments.student_id` and `.subject_id` cascade.
- `drop_logs` has no `created_at`/`updated_at`; `dropped_at` is the event time.
- `audit_logs.details` is JSON.

The migrations in `database/migrations/` are the source of truth for exact column types.
