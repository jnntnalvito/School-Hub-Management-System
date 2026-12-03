# Architecture

MVC + a Service Layer. No starter kit: authentication is a single small controller and all views
use plain Tailwind CSS utility classes.

```
Route (routes/web.php)
  -> controller middleware "can:<permission>"   (Spatie permissions through Laravel's Gate)
  -> Controller (validation, thin)
  -> Service (business rules, transactions)
  -> Model / Enum
  -> MySQL
```

## Folders

```
app/
  Enums/                       RoleName, Gender, DayOfWeek, AttendanceStatus, GradeType
  Exports/ Imports/            Excel (Maatwebsite)
  Http/Controllers/            one controller per module
    Auth/LoginController       login / logout
    Concerns/ChecksPermissions maps permissions to controller methods
  Models/                      Eloquent models (SchoolClass = table "classes")
  Services/                    Student, Teacher, Schedule, Attendance, Grade, Report, Dashboard
  Support/SmoothChart.php      pure PHP helper that builds the dashboard SVG chart
database/migrations, seeders   schema + demo data
resources/views/
  layouts/ components/         layout, sidebar, topbar, icon, button, field, select, stat-card
  <module>/                    index + form views per module
```

## Authorization

Every controller implements `HasMiddleware` and protects methods with `can:<permission>`:

| Role | Permissions |
|------|-------------|
| admin | everything |
| teacher | view students/teachers/classes/subjects/schedules, record attendance, add grades, report cards, view events and announcements |
| student | view schedules, events and announcements (a student portal for own grades/attendance is a next step) |

Permissions are created in `database/seeders/RolePermissionSeeder.php`.

## Conventions

- Controllers validate with `$request->validate()` and call a service for anything with more than one step.
- Use permission names in views too: `@can('students.create')`.
- New module: controller + routes + views + permissions in the seeder.
