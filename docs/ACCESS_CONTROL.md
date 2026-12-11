# Role based data access

Spatie permissions decide **which pages** a role may open. The data inside a page is then limited
by `App\Support\AccessScope` (admin = all, teacher = what they teach, student = own class / own records).

## Where a teaching assignment is stored

No extra table is needed: a row in **`schedules`** (`teacher_id` + `class_id` + `subject_id`) says
"this teacher teaches this subject to this class". Every filter is derived from it.

```
teachers 1 ─── * schedules * ─── 1 classes 1 ─── * students
                     │ *
                     └── 1 subjects
```

| Question | Query |
|---|---|
| Classes a teacher teaches | `SchoolClass::taughtBy($teacher)` |
| Subjects a teacher teaches | `Subject::taughtBy($teacher)` |
| Students a teacher teaches | `Student::taughtBy($teacher)` |
| Does teacher X teach subject Y in class Z? | `$teacher->teaches($classId, $subjectId)` |
| Teachers of a class (student view) | `Teacher::teachingClass($classId)` |
| Lessons of a teacher / of a class | `Schedule::forTeacher($t)` / `Schedule::forClass($id)` |
| Grades a user may see | `Grade::visibleTo($user)` |

Relations on the models: `Teacher::taughtClasses()`, `Teacher::taughtSubjects()`,
`SchoolClass::teachers()`, `SchoolClass::subjects()` (all `belongsToMany` through `schedules`).

## Rules

| Area | Admin | Teacher | Student |
|---|---|---|---|
| Students | all | students of the classes they teach | no access |
| Classes / Subjects | all | only those they teach | no access |
| Teachers | all | no access (menu hidden) | only teachers of their class |
| Schedules | all (filter by class) | own lessons | own class lessons |
| Grades | all | only their subject, in the classes they teach (view + enter) | own grades (view) |
| Report card PDF | any student | no access (menu hidden) | own report card |
| Attendance | all | own lessons | no access |
| Information Hub | view + manage | view | view |

## When you need more than schedules

If a teacher must be assigned to a class/subject **before** a timetable exists, add a
`teaching_assignments` table (`teacher_id`, `class_id`, `subject_id`, `academic_year`, unique on
the first three) and point the scopes above to it instead of `schedules`. Only the scope methods
change; controllers and views stay as they are.
