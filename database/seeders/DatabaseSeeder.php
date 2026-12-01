<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Employee;
use App\Models\Task;
use Carbon\Carbon;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     *
     * @return void
     */
    public function run()
    {
        $employees = [
            [
                'emp_code' => 'EMP-101',
                'name' => 'Aarav Patel',
                'email' => 'aarav.patel@company.com',
                'phone' => '+91 98765 43210',
                'department' => 'Software Engineering',
                'designation' => 'Senior Full Stack Developer',
                'status' => 'Active',
            ],
            [
                'emp_code' => 'EMP-102',
                'name' => 'Priya Sharma',
                'email' => 'priya.sharma@company.com',
                'phone' => '+91 98234 56789',
                'department' => 'UI/UX Design',
                'designation' => 'Lead Product Designer',
                'status' => 'Active',
            ],
            [
                'emp_code' => 'EMP-103',
                'name' => 'Rohan Mehta',
                'email' => 'rohan.mehta@company.com',
                'phone' => '+91 97123 45678',
                'department' => 'Quality Assurance',
                'designation' => 'Senior QA Automation Engineer',
                'status' => 'Active',
            ],
            [
                'emp_code' => 'EMP-104',
                'name' => 'Ananya Desai',
                'email' => 'ananya.desai@company.com',
                'phone' => '+91 96543 21098',
                'department' => 'Software Engineering',
                'designation' => 'Backend Specialist (Laravel/PHP)',
                'status' => 'Active',
            ],
            [
                'emp_code' => 'EMP-105',
                'name' => 'Kabir Joshi',
                'email' => 'kabir.joshi@company.com',
                'phone' => '+91 95432 10987',
                'department' => 'DevOps & Cloud',
                'designation' => 'Cloud Infrastructure Engineer',
                'status' => 'Active',
            ],
            [
                'emp_code' => 'EMP-106',
                'name' => 'Sneha Varma',
                'email' => 'sneha.varma@company.com',
                'phone' => '+91 94321 09876',
                'department' => 'Technical Documentation',
                'designation' => 'Technical Writer & Coordinator',
                'status' => 'Active',
            ],
        ];

        foreach ($employees as $empData) {
            Employee::updateOrCreate(['emp_code' => $empData['emp_code']], $empData);
        }

        $emp1 = Employee::where('emp_code', 'EMP-101')->first();
        $emp2 = Employee::where('emp_code', 'EMP-102')->first();
        $emp3 = Employee::where('emp_code', 'EMP-103')->first();
        $emp4 = Employee::where('emp_code', 'EMP-104')->first();
        $emp5 = Employee::where('emp_code', 'EMP-105')->first();
        $emp6 = Employee::where('emp_code', 'EMP-106')->first();

        $tasks = [
            [
                'task_code' => 'TSK-2026-001',
                'title' => 'Design Responsive Blade Layout & Navigation Bar',
                'description' => 'Develop the unified master layout template with modern CSS, responsive sidebar, navigation breadcrumbs, and notification badges for the Task Assignment portal.',
                'employee_id' => $emp2->id,
                'assigned_by' => 'Project Manager',
                'priority' => 'High',
                'status' => 'Completed',
                'category' => 'UI/UX Design',
                'due_date' => Carbon::now()->subDays(2)->format('Y-m-d'),
                'estimated_hours' => 12,
                'progress_percent' => 100,
                'completion_notes' => 'Master layout and header components completed and verified on mobile & desktop screens.',
                'completed_at' => Carbon::now()->subDays(2),
            ],
            [
                'task_code' => 'TSK-2026-002',
                'title' => 'Implement Task CRUD Controller & Validation Requests',
                'description' => 'Create resource routes and controller actions (index, create, store, show, edit, update, destroy) with server-side validation rules and flash session feedback.',
                'employee_id' => $emp4->id,
                'assigned_by' => 'Engineering Lead',
                'priority' => 'Urgent',
                'status' => 'Completed',
                'category' => 'Backend',
                'due_date' => Carbon::now()->subDays(1)->format('Y-m-d'),
                'estimated_hours' => 16,
                'progress_percent' => 100,
                'completion_notes' => 'Controllers and form validation rules created with appropriate error handling.',
                'completed_at' => Carbon::now()->subDays(1),
            ],
            [
                'task_code' => 'TSK-2026-003',
                'title' => 'Construct Interactive Task Assignment Modal & Forms',
                'description' => 'Build Blade forms with dynamic employee dropdowns, priority color tags, category picker, and live character counters with old input retention.',
                'employee_id' => $emp1->id,
                'assigned_by' => 'Project Manager',
                'priority' => 'High',
                'status' => 'In Progress',
                'category' => 'Frontend',
                'due_date' => Carbon::now()->addDays(2)->format('Y-m-d'),
                'estimated_hours' => 10,
                'progress_percent' => 70,
                'completion_notes' => null,
                'completed_at' => null,
            ],
            [
                'task_code' => 'TSK-2026-004',
                'title' => 'Automate Unit & Feature Tests for Assignment Workflow',
                'description' => 'Write automated PHPUnit test scenarios for task creation, employee reassignment, validation errors on empty fields, and task deletion cascades.',
                'employee_id' => $emp3->id,
                'assigned_by' => 'QA Lead',
                'priority' => 'Medium',
                'status' => 'In Progress',
                'category' => 'Testing',
                'due_date' => Carbon::now()->addDays(4)->format('Y-m-d'),
                'estimated_hours' => 14,
                'progress_percent' => 45,
                'completion_notes' => null,
                'completed_at' => null,
            ],
            [
                'task_code' => 'TSK-2026-005',
                'title' => 'Configure SQLite & MySQL Migration Pipelines',
                'description' => 'Set up database migrations with foreign key constraints, default values, indexed search columns, and seeders for seamless deployment.',
                'employee_id' => $emp5->id,
                'assigned_by' => 'DevOps Lead',
                'priority' => 'Medium',
                'status' => 'Completed',
                'category' => 'DevOps',
                'due_date' => Carbon::now()->subDays(3)->format('Y-m-d'),
                'estimated_hours' => 8,
                'progress_percent' => 100,
                'completion_notes' => 'All migration tables and database seeder confirmed working properly.',
                'completed_at' => Carbon::now()->subDays(3),
            ],
            [
                'task_code' => 'TSK-2026-006',
                'title' => 'Draft University Project Report according to BCA Guidelines',
                'description' => 'Generate complete academic documentation with Chapter 1 to 9, Flowcharts, DFD, ER diagram, Table Index, and Figure Index in Word .docx format.',
                'employee_id' => $emp6->id,
                'assigned_by' => 'Academic Coordinator',
                'priority' => 'Urgent',
                'status' => 'In Progress',
                'category' => 'Documentation',
                'due_date' => Carbon::now()->addDays(1)->format('Y-m-d'),
                'estimated_hours' => 20,
                'progress_percent' => 85,
                'completion_notes' => null,
                'completed_at' => null,
            ],
            [
                'task_code' => 'TSK-2026-007',
                'title' => 'Implement Search, Filter & Quick Status Toggle Features',
                'description' => 'Add real-time filter bar allowing managers to filter tasks by priority, status, category, employee, or search keywords with active query preservation.',
                'employee_id' => $emp1->id,
                'assigned_by' => 'Product Manager',
                'priority' => 'Medium',
                'status' => 'Pending',
                'category' => 'Frontend',
                'due_date' => Carbon::now()->addDays(5)->format('Y-m-d'),
                'estimated_hours' => 8,
                'progress_percent' => 0,
                'completion_notes' => null,
                'completed_at' => null,
            ],
            [
                'task_code' => 'TSK-2026-008',
                'title' => 'Security Audit: Form CSRF Protection & Input Sanitization',
                'description' => 'Review Blade templates for CSRF token inclusion, verify HTML escaping in user inputs, and ensure SQL injection prevention across search queries.',
                'employee_id' => $emp4->id,
                'assigned_by' => 'Security Officer',
                'priority' => 'High',
                'status' => 'Under Review',
                'category' => 'Backend',
                'due_date' => Carbon::now()->addDays(3)->format('Y-m-d'),
                'estimated_hours' => 6,
                'progress_percent' => 90,
                'completion_notes' => 'Initial scan passed; manual code audit in progress.',
                'completed_at' => null,
            ],
        ];

        foreach ($tasks as $taskData) {
            Task::updateOrCreate(['task_code' => $taskData['task_code']], $taskData);
        }
    }
}
