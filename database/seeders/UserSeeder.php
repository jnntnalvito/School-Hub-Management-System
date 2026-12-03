<?php

namespace Database\Seeders;

use App\Enums\RoleName;
use App\Models\Teacher;
use App\Models\User;
use Illuminate\Database\Seeder;

/**
 * Development accounts only. Change or remove them before going to production.
 */
class UserSeeder extends Seeder
{
    public function run(): void
    {
        $password = env('SEED_DEFAULT_PASSWORD', 'password');

        $admin = User::updateOrCreate(
            ['email' => 'admin@schoolhub.test'],
            ['name' => 'System Admin', 'password' => $password, 'gender' => 'male', 'is_active' => true],
        );
        $admin->forceFill(['email_verified_at' => now()])->save();
        $admin->syncRoles(RoleName::Admin->value);

        $teachers = [
            ['Alice Johnson', 'alice.johnson@schoolhub.test', 'female', 'T-0001', 'Mathematics', 'Room 101'],
            ['Brian Smith', 'brian.smith@schoolhub.test', 'male', 'T-0002', 'English', 'Room 102'],
            ['Carla Davis', 'carla.davis@schoolhub.test', 'female', 'T-0003', 'Science', 'Lab 1'],
        ];

        foreach ($teachers as [$name, $email, $gender, $employeeNumber, $specialization, $room]) {
            $user = User::updateOrCreate(
                ['email' => $email],
                ['name' => $name, 'password' => $password, 'gender' => $gender, 'is_active' => true],
            );
            $user->forceFill(['email_verified_at' => now()])->save();
            $user->syncRoles(RoleName::Teacher->value);

            Teacher::updateOrCreate(
                ['user_id' => $user->id],
                ['employee_number' => $employeeNumber, 'specialization' => $specialization, 'room' => $room],
            );
        }
    }
}
