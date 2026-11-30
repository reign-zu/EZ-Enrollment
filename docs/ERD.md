# EZ-Enroll Entity Relationship Diagram

This diagram reflects the current migrations. `drop_requests` is retained as a legacy table; enrollment approval uses the status and decision columns on `enrollments`, while completed drops are stored in `drop_logs`.

An editable draw.io version with complete fields and relationship notes is available in [EZ-Enroll-ERD.drawio](./EZ-Enroll-ERD.drawio).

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

The prerequisite join table uses `(subject_id, prerequisite_id)` as a composite primary key. One enrollment can have at most one completed-drop log; deleting its related enrollment is restricted so the history is retained. `drop_logs.dropped_by` identifies the actor (student or teacher), while `dropped_by_role` records that actor's role.

Each subject offering has an optional academic-term foreign key for compatibility with legacy rows; newly created subject offerings require a term. A term can be assigned to many subjects. Its active state and inclusive start/end dates determine whether enrollment is open.
