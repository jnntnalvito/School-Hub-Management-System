# Entity Relationship Diagram

Roles and permissions come from **spatie/laravel-permission** (tables `roles`, `permissions`,
`model_has_roles`, `model_has_permissions`, `role_has_permissions`).
Users are linked to roles through `model_has_roles` (polymorphic: `model_type` = `App\Models\User`).

```mermaid
erDiagram
    users ||--o| teachers : "has profile"
    users ||--o| students : "has profile"
    users ||--o{ model_has_roles : "assigned"
    roles ||--o{ model_has_roles : "grants"
    roles ||--o{ role_has_permissions : "has"
    permissions ||--o{ role_has_permissions : "belongs to"
    users ||--o{ model_has_permissions : "direct"
    permissions ||--o{ model_has_permissions : "direct"

    teachers ||--o{ classes : "homeroom of"
    classes ||--o{ students : "enrolls"
    classes ||--o{ schedules : "has lessons"
    subjects ||--o{ schedules : "taught in"
    teachers ||--o{ schedules : "teaches"
    schedules ||--o{ attendances : "records"
    students ||--o{ attendances : "attends"
    users ||--o{ attendances : "recorded by"
    users ||--o{ announcements : "created by"
    users ||--o{ events : "created by"
    students ||--o{ grades : "receives"
    subjects ||--o{ grades : "for"
    teachers ||--o{ grades : "gives"

    users {
        bigint id PK
        string name
        string email UK
        string password
        string phone
        text address
        enum gender "male|female"
        boolean is_active
        timestamp email_verified_at
        timestamps created_updated
    }
    roles {
        bigint id PK
        string name
        string guard_name
    }
    permissions {
        bigint id PK
        string name
        string guard_name
    }
    model_has_roles {
        bigint role_id FK
        string model_type
        bigint model_id
    }
    role_has_permissions {
        bigint permission_id FK
        bigint role_id FK
    }
    model_has_permissions {
        bigint permission_id FK
        string model_type
        bigint model_id
    }
    teachers {
        bigint id PK
        bigint user_id FK "unique"
        string employee_number UK
        string specialization
        string room
    }
    classes {
        bigint id PK
        string name "unique with academic_year"
        tinyint level
        string academic_year
        bigint homeroom_teacher_id FK "nullable"
    }
    students {
        bigint id PK
        bigint user_id FK "unique"
        bigint class_id FK "nullable"
        string student_number UK
        date birth_date
    }
    subjects {
        bigint id PK
        string code UK
        string name
        text description
    }
    schedules {
        bigint id PK
        bigint class_id FK
        bigint subject_id FK
        bigint teacher_id FK
        enum day_of_week
        time start_time
        time end_time
        string room
    }
    attendances {
        bigint id PK
        bigint student_id FK
        bigint schedule_id FK
        date date
        enum status "present|late|sick|excused|absent"
        string notes
        bigint recorded_by FK "nullable, users.id"
    }
    announcements {
        bigint id PK
        string title
        text body
        string category
        timestamp published_at
        bigint created_by FK "nullable, users.id"
    }
    events {
        bigint id PK
        string title
        string location
        string category
        datetime starts_at
        datetime ends_at
        bigint created_by FK "nullable, users.id"
    }
    grades {
        bigint id PK
        bigint student_id FK
        bigint subject_id FK
        bigint teacher_id FK
        enum type "assignment|quiz|midterm|final"
        decimal score "0-100"
        tinyint semester
        string academic_year
        date graded_at
        string notes
    }
```

## Key constraints

| Table | Constraint | Purpose |
|-------|-----------|---------|
| `students` | `user_id` unique | one login account = one student profile |
| `teachers` | `user_id` unique | one login account = one teacher profile |
| `classes` | unique `(name, academic_year)` | no duplicate class names within a year |
| `schedules` | unique `(class_id, day_of_week, start_time)` | a class cannot have two lessons at the same time |
| `attendances` | unique `(student_id, schedule_id, date)` | one attendance record per student, lesson and day |
| `grades` | index `(student_id, academic_year, semester)` | fast report cards |

Deleting a `users` row cascades to its `students` / `teachers` profile.
