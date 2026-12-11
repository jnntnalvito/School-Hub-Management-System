<?php

namespace Database\Seeders;

use App\Enums\RoleName;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;

class RolePermissionSeeder extends Seeder
{
    /** @var list<string> */
    private const PERMISSIONS = [
        'students.view', 'students.create', 'students.update', 'students.delete', 'students.import', 'students.export',
        'teachers.view', 'teachers.create', 'teachers.update', 'teachers.delete',
        'classes.view', 'classes.create', 'classes.update', 'classes.delete',
        'subjects.view', 'subjects.create', 'subjects.update', 'subjects.delete',
        'schedules.view', 'schedules.create', 'schedules.delete',
        'attendances.view', 'attendances.record',
        'grades.view', 'grades.create', 'grades.delete', 'grades.report',
        'events.view', 'events.create', 'events.update', 'events.delete',
        'announcements.view', 'announcements.create', 'announcements.update', 'announcements.delete',
    ];

    public function run(): void
    {
        app(PermissionRegistrar::class)->forgetCachedPermissions();

        foreach (self::PERMISSIONS as $name) {
            Permission::findOrCreate($name, 'web');
        }

        Role::findOrCreate(RoleName::Admin->value, 'web')->syncPermissions(Permission::all());

        // Teacher: works with the classes/subjects they teach. The data is limited in the
        // controllers (see App\Support\AccessScope); these permissions only open the pages.
        // No "teachers.view" (no list of colleagues) and no "grades.report" (report cards are for students).
        Role::findOrCreate(RoleName::Teacher->value, 'web')->syncPermissions([
            'students.view', 'classes.view', 'subjects.view', 'schedules.view',
            'attendances.view', 'attendances.record',
            'grades.view', 'grades.create',
            'events.view', 'announcements.view',
        ]);

        // Student: sees only their own class, teachers, grades and report card.
        Role::findOrCreate(RoleName::Student->value, 'web')->syncPermissions([
            'teachers.view', 'schedules.view',
            'grades.view', 'grades.report',
            'events.view', 'announcements.view',
        ]);

        app(PermissionRegistrar::class)->forgetCachedPermissions();
    }
}
