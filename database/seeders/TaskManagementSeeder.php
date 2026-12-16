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
        // Create 2 companies
        $companies = collect();

        for ($i = 1; $i <= 2; $i++) {
            $companies->push(Company::create([
                'name' => "Company $i",
                'email' => "company$i@example.com",
                'phone' => "079000000$i",
                'address' => "Jordan",
            ]));
        }

        // Create 4 departments
        $departments = collect();

        foreach ($companies as $company) {
            for ($i = 1; $i <= 2; $i++) {
                $departments->push(Department::create([
                    'company_id' => $company->id,
                    'name' => "Department $i - Company {$company->id}",
                    'description' => "Department description",
                ]));
            }
        }

        // Create 1 admin
        User::create([
            'name' => 'System Admin',
            'email' => 'admin@taskflow.test',
            'password' => Hash::make('password123'),
            'role' => 'admin',
            'is_active' => true,
        ]);

        // Create 2 managers
        for ($i = 1; $i <= 2; $i++) {
            User::create([
                'name' => "Manager $i",
                'email' => "manager$i@taskflow.test",
                'password' => Hash::make('password123'),
                'department_id' => $departments[$i - 1]->id,
                'role' => 'manager',
                'is_active' => true,
            ]);
        }

        // Create 10 employees
        for ($i = 1; $i <= 10; $i++) {
            User::create([
                'name' => "Employee $i",
                'email' => "employee$i@taskflow.test",
                'password' => Hash::make('password123'),
                'department_id' => $departments->random()->id,
                'role' => 'employee',
                'is_active' => true,
            ]);
        }

        $employees = User::where('role', 'employee')->get();
        $creators = User::whereIn('role', ['admin', 'manager'])->get();

        // Create 30 tasks
        for ($i = 1; $i <= 30; $i++) {
            $task = Task::factory()->create([
                'department_id' => $departments->random()->id,
                'created_by' => $creators->random()->id,
                'assigned_to' => $employees->random()->id,
                'user_id' => $creators->random()->id,
            ]);

            // Add random comments
            for ($j = 0; $j < rand(0, 3); $j++) {
                TaskComment::create([
                    'task_id' => $task->id,
                    'user_id' => $employees->random()->id,
                    'body' => fake()->sentence(),
                ]);
            }

            // Add a sample activity
            TaskActivity::create([
                'task_id' => $task->id,
                'user_id' => $task->created_by,
                'action' => 'created',
            ]);
        }
    }
}
