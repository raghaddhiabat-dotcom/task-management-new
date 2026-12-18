<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\Company;
use App\Models\Department;
use App\Models\User;
use App\Models\Task;
use App\Models\TaskComment;
use App\Models\TaskActivity;

class TaskManagementSeeder extends Seeder
{
    public function run(): void
    {
        // Create two companies if they do not exist.
        $companies = collect();

        for ($i = 1; $i <= 2; $i++) {
            $companies->push(
                Company::firstOrCreate(
                    ['email' => "company$i@example.com"],
                    [
                        'name' => "Company $i",
                        'phone' => "079000000$i",
                        'address' => 'Jordan',
                    ]
                )
            );
        }

        // Create two departments per company.
        $departments = collect();

        foreach ($companies as $company) {
            for ($i = 1; $i <= 2; $i++) {
                $departments->push(
                    Department::firstOrCreate(
                        [
                            'company_id' => $company->id,
                            'name' => "Department $i - Company {$company->id}",
                        ],
                        ['description' => 'Department description']
                    )
                );
            }
        }

        // Administrator
        User::updateOrCreate(
            ['email' => 'admin@ionbit.test'],
            [
                'name' => 'System Admin',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'department_id' => null,
                'is_active' => true,
            ]
        );

        // Managers
        for ($i = 1; $i <= 2; $i++) {
            User::updateOrCreate(
                ['email' => "manager$i@ionbit.test"],
                [
                    'name' => "Manager $i",
                    'password' => Hash::make('password'),
                    'department_id' => $departments[$i - 1]->id,
                    'role' => 'manager',
                    'is_active' => true,
                ]
            );
        }

        // Ten active employees
        for ($i = 1; $i <= 10; $i++) {
            User::updateOrCreate(
                ['email' => "employee$i@ionbit.test"],
                [
                    'name' => "Employee $i",
                    'password' => Hash::make('password'),
                    'department_id' => $departments[($i - 1) % $departments->count()]->id,
                    'role' => 'employee',
                    'is_active' => true,
                ]
            );
        }

        // Inactive employee for login testing
        User::updateOrCreate(
            ['email' => 'inactive@ionbit.test'],
            [
                'name' => 'Inactive Employee',
                'password' => Hash::make('password'),
                'department_id' => $departments[0]->id,
                'role' => 'employee',
                'is_active' => false,
            ]
        );

        // Seed 30 tasks only when no tasks exist.
        if (Task::count() === 0) {
            $employees = User::where('role', 'employee')
                ->where('is_active', true)
                ->get();

            $creators = User::whereIn('role', ['admin', 'manager'])
                ->where('is_active', true)
                ->get();

            for ($i = 1; $i <= 30; $i++) {
                $creator = $creators->random();

                $task = Task::factory()->create([
                    'department_id' => $departments->random()->id,
                    'created_by' => $creator->id,
                    'assigned_to' => $employees->random()->id,
                    'user_id' => $creator->id,
                ]);

                for ($j = 0; $j < rand(0, 3); $j++) {
                    TaskComment::create([
                        'task_id' => $task->id,
                        'user_id' => $employees->random()->id,
                        'body' => fake()->sentence(),
                    ]);
                }

                TaskActivity::create([
                    'task_id' => $task->id,
                    'user_id' => $task->created_by,
                    'action' => 'created',
                ]);
            }
        }
    }
}
