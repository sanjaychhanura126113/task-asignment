<?php

namespace App\Http\Controllers;

use App\Models\Employee;
use App\Models\Task;
use Carbon\Carbon;
use Illuminate\Http\Request;

class TaskController extends Controller
{
    /**
     * Display a listing of tasks with filtering, search, and pagination.
     */
    public function index(Request $request)
    {
        $filters = $request->only(['search', 'status', 'priority', 'category', 'employee_id']);
        
        $query = Task::with('employee')->filter($filters);

        // Sorting
        $sort = $request->get('sort', 'created_at');
        $direction = $request->get('direction', 'desc');
        
        if (in_array($sort, ['due_date', 'created_at', 'priority', 'progress_percent'])) {
            $query->orderBy($sort, $direction === 'asc' ? 'asc' : 'desc');
        } else {
            $query->latest();
        }

        $tasks = $query->paginate(8)->withQueryString();

        $employees = Employee::where('status', 'Active')->orderBy('name')->get();
        $categories = ['Development', 'UI/UX Design', 'Testing', 'Backend', 'Frontend', 'DevOps', 'Documentation', 'Security'];
        $priorities = ['Low', 'Medium', 'High', 'Urgent'];
        $statuses = ['Pending', 'In Progress', 'Under Review', 'Completed', 'Cancelled'];

        return view('tasks.index', compact('tasks', 'employees', 'categories', 'priorities', 'statuses', 'filters'));
    }

    /**
     * Show the form for creating a new task.
     */
    public function create()
    {
        $employees = Employee::where('status', 'Active')->orderBy('name')->get();
        $categories = ['Development', 'UI/UX Design', 'Testing', 'Backend', 'Frontend', 'DevOps', 'Documentation', 'Security'];
        $priorities = ['Low', 'Medium', 'High', 'Urgent'];

        return view('tasks.create', compact('employees', 'categories', 'priorities'));
    }

    /**
     * Store a newly created task in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|min:5|max:200',
            'description' => 'required|string|min:10',
            'employee_id' => 'required|exists:employees,id',
            'assigned_by' => 'required|string|max:100',
            'priority' => 'required|in:Low,Medium,High,Urgent',
            'status' => 'required|in:Pending,In Progress,Under Review,Completed,Cancelled',
            'category' => 'required|string|max:100',
            'due_date' => 'required|date|after_or_equal:today',
            'estimated_hours' => 'nullable|integer|min:1|max:500',
            'progress_percent' => 'nullable|integer|min:0|max:100',
        ], [
            'title.required' => 'Please provide a clear and descriptive task title.',
            'title.min' => 'The task title must contain at least 5 characters.',
            'description.required' => 'A detailed task description is required for the assignee.',
            'description.min' => 'Task description must be at least 10 characters long.',
            'employee_id.required' => 'Please select an employee to assign this task to.',
            'employee_id.exists' => 'Selected employee was not found in records.',
            'assigned_by.required' => 'Supervisor / assigner name is required.',
            'due_date.required' => 'Please assign a target deadline date for the task.',
            'due_date.after_or_equal' => 'Deadline cannot be set in the past.',
        ]);

        // Generate unique task code
        $latestId = Task::max('id') ?? 0;
        $validated['task_code'] = 'TSK-2026-' . str_pad($latestId + 1, 3, '0', STR_PAD_LEFT);
        $validated['estimated_hours'] = $request->input('estimated_hours', 8);
        $validated['progress_percent'] = $request->input('progress_percent', 0);

        if ($validated['status'] === 'Completed') {
            $validated['completed_at'] = Carbon::now();
            $validated['progress_percent'] = 100;
        }

        $task = Task::create($validated);

        return redirect()->route('tasks.show', $task)
            ->with('success', "Task {$task->task_code} has been assigned successfully to {$task->employee->name}!");
    }

    /**
     * Display the specified task.
     */
    public function show(Task $task)
    {
        $task->load('employee');
        $statuses = ['Pending', 'In Progress', 'Under Review', 'Completed', 'Cancelled'];

        return view('tasks.show', compact('task', 'statuses'));
    }

    /**
     * Show the form for editing the specified task.
     */
    public function edit(Task $task)
    {
        $employees = Employee::where('status', 'Active')->orderBy('name')->get();
        $categories = ['Development', 'UI/UX Design', 'Testing', 'Backend', 'Frontend', 'DevOps', 'Documentation', 'Security'];
        $priorities = ['Low', 'Medium', 'High', 'Urgent'];
        $statuses = ['Pending', 'In Progress', 'Under Review', 'Completed', 'Cancelled'];

        return view('tasks.edit', compact('task', 'employees', 'categories', 'priorities', 'statuses'));
    }

    /**
     * Update the specified task in storage.
     */
    public function update(Request $request, Task $task)
    {
        $validated = $request->validate([
            'title' => 'required|string|min:5|max:200',
            'description' => 'required|string|min:10',
            'employee_id' => 'required|exists:employees,id',
            'assigned_by' => 'required|string|max:100',
            'priority' => 'required|in:Low,Medium,High,Urgent',
            'status' => 'required|in:Pending,In Progress,Under Review,Completed,Cancelled',
            'category' => 'required|string|max:100',
            'due_date' => 'required|date',
            'estimated_hours' => 'nullable|integer|min:1|max:500',
            'progress_percent' => 'nullable|integer|min:0|max:100',
            'completion_notes' => 'nullable|string|max:1000',
        ], [
            'title.required' => 'Task title is mandatory.',
            'description.required' => 'Task description cannot be empty.',
            'employee_id.required' => 'Assignee employee must be designated.',
            'due_date.required' => 'Due date must be set.',
        ]);

        if ($validated['status'] === 'Completed' && $task->status !== 'Completed') {
            $validated['completed_at'] = Carbon::now();
            $validated['progress_percent'] = 100;
        } elseif ($validated['status'] !== 'Completed') {
            $validated['completed_at'] = null;
        }

        $task->update($validated);

        return redirect()->route('tasks.show', $task)
            ->with('success', "Task {$task->task_code} has been successfully updated!");
    }

    /**
     * Quick status update endpoint.
     */
    public function updateStatus(Request $request, Task $task)
    {
        $validated = $request->validate([
            'status' => 'required|in:Pending,In Progress,Under Review,Completed,Cancelled',
            'progress_percent' => 'nullable|integer|min:0|max:100',
            'completion_notes' => 'nullable|string|max:1000',
        ]);

        if ($validated['status'] === 'Completed') {
            $validated['completed_at'] = Carbon::now();
            $validated['progress_percent'] = 100;
        } elseif ($validated['status'] !== 'Completed' && $task->status === 'Completed') {
            $validated['completed_at'] = null;
        }

        $task->update($validated);

        return redirect()->back()
            ->with('success', "Status of {$task->task_code} updated to '{$task->status}'!");
    }

    /**
     * Remove the specified task from storage.
     */
    public function destroy(Task $task)
    {
        $code = $task->task_code;
        $task->delete();

        return redirect()->route('tasks.index')
            ->with('success', "Task {$code} was successfully deleted from system.");
    }
}
