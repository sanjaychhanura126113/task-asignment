<?php

namespace App\Http\Controllers;

use App\Models\Employee;
use App\Models\Task;
use Carbon\Carbon;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    /**
     * Display the task assignment dashboard.
     */
    public function index()
    {
        $today = Carbon::today()->format('Y-m-d');

        $metrics = [
            'total_tasks' => Task::count(),
            'pending_tasks' => Task::where('status', 'Pending')->count(),
            'in_progress_tasks' => Task::where('status', 'In Progress')->count(),
            'under_review_tasks' => Task::where('status', 'Under Review')->count(),
            'completed_tasks' => Task::where('status', 'Completed')->count(),
            'urgent_tasks' => Task::where('priority', 'Urgent')->where('status', '!=', 'Completed')->count(),
            'overdue_tasks' => Task::where('due_date', '<', $today)->where('status', '!=', 'Completed')->count(),
            'total_employees' => Employee::count(),
            'active_employees' => Employee::where('status', 'Active')->count(),
        ];

        // Completion Rate
        $metrics['completion_rate'] = $metrics['total_tasks'] > 0 
            ? round(($metrics['completed_tasks'] / $metrics['total_tasks']) * 100) 
            : 0;

        // Recent tasks
        $recentTasks = Task::with('employee')
            ->latest()
            ->take(6)
            ->get();

        // Tasks grouped by priority
        $priorityCounts = [
            'Urgent' => Task::where('priority', 'Urgent')->count(),
            'High' => Task::where('priority', 'High')->count(),
            'Medium' => Task::where('priority', 'Medium')->count(),
            'Low' => Task::where('priority', 'Low')->count(),
        ];

        // Team workload (active tasks assigned per employee)
        $teamWorkload = Employee::withCount([
            'tasks as pending_count' => function ($q) {
                $q->whereIn('status', ['Pending', 'In Progress', 'Under Review']);
            },
            'tasks as completed_count' => function ($q) {
                $q->where('status', 'Completed');
            }
        ])->get();

        return view('dashboard', compact('metrics', 'recentTasks', 'priorityCounts', 'teamWorkload'));
    }
}
