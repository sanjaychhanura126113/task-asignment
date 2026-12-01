<?php

namespace App\Http\Controllers;

use App\Models\Employee;
use Illuminate\Http\Request;

class EmployeeController extends Controller
{
    /**
     * Display a listing of employees.
     */
    public function index()
    {
        $employees = Employee::withCount([
            'tasks as total_tasks_count',
            'tasks as active_tasks_count' => function ($q) {
                $q->whereIn('status', ['Pending', 'In Progress', 'Under Review']);
            },
            'tasks as completed_tasks_count' => function ($q) {
                $q->where('status', 'Completed');
            }
        ])->orderBy('name')->paginate(10);

        return view('employees.index', compact('employees'));
    }

    /**
     * Show the form for creating a new employee.
     */
    public function create()
    {
        $departments = ['Software Engineering', 'UI/UX Design', 'Quality Assurance', 'DevOps & Cloud', 'Technical Documentation', 'Project Management', 'Human Resources'];
        return view('employees.create', compact('departments'));
    }

    /**
     * Store a newly created employee in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|min:3|max:100',
            'email' => 'required|email|unique:employees,email|max:150',
            'phone' => 'nullable|string|max:25',
            'department' => 'required|string|max:100',
            'designation' => 'required|string|max:100',
            'status' => 'required|in:Active,Inactive',
        ], [
            'name.required' => 'Employee full name is mandatory.',
            'email.required' => 'Work email address is required.',
            'email.unique' => 'An employee with this email already exists.',
            'department.required' => 'Please select the assigned department.',
            'designation.required' => 'Please enter the official job title / designation.',
        ]);

        $latestId = Employee::max('id') ?? 100;
        $validated['emp_code'] = 'EMP-' . ($latestId + 1);

        $employee = Employee::create($validated);

        return redirect()->route('employees.index')
            ->with('success', "Team member {$employee->name} ({$employee->emp_code}) added successfully!");
    }

    /**
     * Display the specified employee profile and assigned tasks.
     */
    public function show(Employee $employee)
    {
        $employee->load(['tasks' => function ($q) {
            $q->latest();
        }]);

        return view('employees.show', compact('employee'));
    }

    /**
     * Show the form for editing the specified employee.
     */
    public function edit(Employee $employee)
    {
        $departments = ['Software Engineering', 'UI/UX Design', 'Quality Assurance', 'DevOps & Cloud', 'Technical Documentation', 'Project Management', 'Human Resources'];
        return view('employees.edit', compact('employee', 'departments'));
    }

    /**
     * Update the specified employee in storage.
     */
    public function update(Request $request, Employee $employee)
    {
        $validated = $request->validate([
            'name' => 'required|string|min:3|max:100',
            'email' => 'required|email|unique:employees,email,' . $employee->id . '|max:150',
            'phone' => 'nullable|string|max:25',
            'department' => 'required|string|max:100',
            'designation' => 'required|string|max:100',
            'status' => 'required|in:Active,Inactive',
        ]);

        $employee->update($validated);

        return redirect()->route('employees.index')
            ->with('success', "Employee record for {$employee->name} has been updated!");
    }

    /**
     * Remove the specified employee from storage.
     */
    public function destroy(Employee $employee)
    {
        $name = $employee->name;
        $employee->delete();

        return redirect()->route('employees.index')
            ->with('success', "Employee {$name} removed successfully.");
    }
}
