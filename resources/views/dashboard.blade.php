@extends('layouts.app')

@section('title', 'Task Assignment Dashboard')
@section('header_title', 'Task Management Dashboard')

@section('styles')
<style>
    .metrics-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
        gap: 18px;
        margin-bottom: 24px;
    }

    .metric-card {
        background: #ffffff;
        border-radius: var(--radius-lg);
        padding: 20px;
        border: 1px solid var(--border-color);
        box-shadow: var(--shadow-sm);
        display: flex;
        align-items: center;
        justify-content: space-between;
    }

    .metric-info h3 {
        font-size: 26px;
        font-weight: 800;
        color: var(--dark);
        line-height: 1.1;
    }

    .metric-info p {
        font-size: 12.5px;
        font-weight: 600;
        color: var(--text-muted);
        margin-top: 4px;
    }

    .metric-icon-box {
        width: 48px;
        height: 48px;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .icon-primary { background: #eef2ff; color: #4338ca; }
    .icon-info { background: #e0f2fe; color: #0284c7; }
    .icon-success { background: #ecfdf5; color: #059669; }
    .icon-danger { background: #fef2f2; color: #dc2626; }

    .dashboard-grid {
        display: grid;
        grid-template-columns: 2.1fr 1fr;
        gap: 24px;
    }

    @media (max-width: 1100px) {
        .dashboard-grid {
            grid-template-columns: 1fr;
        }
    }

    .distribution-bar {
        display: flex;
        height: 12px;
        border-radius: 6px;
        overflow: hidden;
        margin: 16px 0 20px;
        background: #f1f5f9;
    }

    .dist-segment {
        height: 100%;
    }

    .dist-legend {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 12px;
    }

    .legend-item {
        display: flex;
        align-items: center;
        gap: 8px;
        font-size: 12.5px;
        font-weight: 600;
        color: var(--text-muted);
    }

    .legend-dot {
        width: 10px;
        height: 10px;
        border-radius: 50%;
    }
</style>
@endsection

@section('content')

    <!-- Top Primary KPI Cards -->
    <div class="metrics-grid">
        <div class="metric-card">
            <div class="metric-info">
                <h3>{{ $metrics['total_tasks'] }}</h3>
                <p>Total Assigned Tasks</p>
            </div>
            <div class="metric-icon-box icon-primary">
                <svg viewBox="0 0 24 24" width="24" height="24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path>
                    <polyline points="14 2 14 8 20 8"></polyline>
                    <line x1="16" y1="13" x2="8" y2="13"></line>
                    <line x1="16" y1="17" x2="8" y2="17"></line>
                    <polyline points="10 9 9 9 8 9"></polyline>
                </svg>
            </div>
        </div>

        <div class="metric-card">
            <div class="metric-info">
                <h3>{{ $metrics['in_progress_tasks'] }}</h3>
                <p>In Progress</p>
            </div>
            <div class="metric-icon-box icon-info">
                <svg viewBox="0 0 24 24" width="24" height="24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <polyline points="23 4 23 10 17 10"></polyline>
                    <polyline points="1 20 1 14 7 14"></polyline>
                    <path d="M3.51 9a9 9 0 0 1 14.85-3.36L23 10M1 14l4.64 4.36A9 9 0 0 0 20.49 15"></path>
                </svg>
            </div>
        </div>

        <div class="metric-card">
            <div class="metric-info">
                <h3>{{ $metrics['completed_tasks'] }} <small style="font-size: 13px; color: var(--success); font-weight: 700;">({{ $metrics['completion_rate'] }}%)</small></h3>
                <p>Completed Tasks</p>
            </div>
            <div class="metric-icon-box icon-success">
                <svg viewBox="0 0 24 24" width="24" height="24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"></path>
                    <polyline points="22 4 12 14.01 9 11.01"></polyline>
                </svg>
            </div>
        </div>

        <div class="metric-card">
            <div class="metric-info">
                <h3 style="color: #dc2626;">{{ $metrics['urgent_tasks'] }}</h3>
                <p>Urgent Active Tasks</p>
            </div>
            <div class="metric-icon-box icon-danger">
                <svg viewBox="0 0 24 24" width="24" height="24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <polygon points="13 2 3 14 12 14 11 22 21 10 12 10 13 2"></polygon>
                </svg>
            </div>
        </div>
    </div>

    <!-- Secondary Status Pills -->
    <div class="metrics-grid" style="grid-template-columns: repeat(auto-fit, minmax(170px, 1fr)); margin-bottom: 24px;">
        <div class="metric-card" style="padding: 12px 16px;">
            <div>
                <strong style="font-size: 18px; color: #d97706;">{{ $metrics['pending_tasks'] }}</strong>
                <div style="font-size: 11.5px; color: var(--text-muted); font-weight: 600;">Pending</div>
            </div>
            <span class="badge badge-pending">Queued</span>
        </div>

        <div class="metric-card" style="padding: 12px 16px;">
            <div>
                <strong style="font-size: 18px; color: #7c3aed;">{{ $metrics['under_review_tasks'] }}</strong>
                <div style="font-size: 11.5px; color: var(--text-muted); font-weight: 600;">Under Review</div>
            </div>
            <span class="badge badge-under-review">QA Audit</span>
        </div>

        <div class="metric-card" style="padding: 12px 16px;">
            <div>
                <strong style="font-size: 18px; color: #dc2626;">{{ $metrics['overdue_tasks'] }}</strong>
                <div style="font-size: 11.5px; color: var(--text-muted); font-weight: 600;">Overdue</div>
            </div>
            <span class="badge badge-urgent">Late</span>
        </div>

        <div class="metric-card" style="padding: 12px 16px;">
            <div>
                <strong style="font-size: 18px; color: #2563eb;">{{ $metrics['active_employees'] }}</strong>
                <div style="font-size: 11.5px; color: var(--text-muted); font-weight: 600;">Active Staff</div>
            </div>
            <span class="badge badge-medium">Available</span>
        </div>
    </div>

    <!-- Dashboard Content Columns -->
    <div class="dashboard-grid">
        
        <!-- Left Column: Recent Task Assignments -->
        <div class="card">
            <div class="card-header">
                <h3>
                    <svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="color: var(--primary);">
                        <circle cx="12" cy="12" r="10"></circle>
                        <polyline points="12 6 12 12 16 14"></polyline>
                    </svg>
                    Recent Task Assignments
                </h3>
                <a href="{{ route('tasks.index') }}" class="btn-secondary" style="font-size: 12px; padding: 5px 12px;">
                    View All &rarr;
                </a>
            </div>
            <div class="table-responsive">
                <table class="table">
                    <thead>
                        <tr>
                            <th>Code</th>
                            <th>Title & Category</th>
                            <th>Assignee</th>
                            <th>Priority</th>
                            <th>Status</th>
                            <th>Progress</th>
                            <th style="text-align: right;">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($recentTasks as $task)
                            <tr>
                                <td>
                                    <span class="code-pill">{{ $task->task_code }}</span>
                                </td>
                                <td>
                                    <div style="font-weight: 700; color: var(--dark);">
                                        <a href="{{ route('tasks.show', $task) }}" style="text-decoration: none; color: inherit;">
                                            {{ Str::limit($task->title, 26) }}
                                        </a>
                                    </div>
                                    <span class="category-tag">{{ $task->category }}</span>
                                </td>
                                <td>
                                    <div class="avatar-group">
                                        <div class="avatar" style="width: 28px; height: 28px; font-size: 10.5px;">
                                            {{ substr($task->employee->name, 0, 2) }}
                                        </div>
                                        <div class="avatar-info">
                                            <h4 style="font-size: 12px;">{{ $task->employee->name }}</h4>
                                            <span style="font-size: 10px;">{{ $task->employee->department }}</span>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    @if($task->priority === 'Urgent')
                                        <span class="badge badge-urgent">Urgent</span>
                                    @elseif($task->priority === 'High')
                                        <span class="badge badge-high">High</span>
                                    @elseif($task->priority === 'Medium')
                                        <span class="badge badge-medium">Medium</span>
                                    @else
                                        <span class="badge badge-low">Low</span>
                                    @endif
                                </td>
                                <td>
                                    @if($task->status === 'Completed')
                                        <span class="badge badge-completed">Completed</span>
                                    @elseif($task->status === 'In Progress')
                                        <span class="badge badge-in-progress">In Progress</span>
                                    @elseif($task->status === 'Under Review')
                                        <span class="badge badge-under-review">Under Review</span>
                                    @elseif($task->status === 'Cancelled')
                                        <span class="badge badge-cancelled">Cancelled</span>
                                    @else
                                        <span class="badge badge-pending">Pending</span>
                                    @endif
                                </td>
                                <td>
                                    <div class="progress-wrapper">
                                        <div class="progress-bar">
                                            <div class="progress-fill" style="width: {{ $task->progress_percent }}%;"></div>
                                        </div>
                                        <span class="progress-text">{{ $task->progress_percent }}%</span>
                                    </div>
                                </td>
                                <td style="text-align: right;">
                                    <div class="btn-action-group" style="justify-content: flex-end;">
                                        <a href="{{ route('tasks.show', $task) }}" class="btn-icon" title="View Details">
                                            <svg viewBox="0 0 24 24" width="15" height="15" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path>
                                                <circle cx="12" cy="12" r="3"></circle>
                                            </svg>
                                        </a>
                                        <a href="{{ route('tasks.edit', $task) }}" class="btn-icon" title="Edit Task">
                                            <svg viewBox="0 0 24 24" width="14" height="14" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                <path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"></path>
                                                <path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"></path>
                                            </svg>
                                        </a>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" style="text-align: center; padding: 40px; color: var(--text-muted);">
                                    No tasks recorded yet.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Right Column: Priority Distribution & Team Workload -->
        <div style="display: flex; flex-direction: column; gap: 24px;">
            
            <!-- Priority Distribution -->
            <div class="card">
                <div class="card-header">
                    <h3>
                        <svg viewBox="0 0 24 24" width="17" height="17" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="color: var(--primary);">
                            <path d="M21.21 15.89A10 10 0 1 1 8 2.83"></path>
                            <path d="M22 12A10 10 0 0 0 12 2v10z"></path>
                        </svg>
                        Priority Distribution
                    </h3>
                </div>
                <div class="card-body">
                    @php
                        $totalP = max(array_sum($priorityCounts), 1);
                        $urgentPct = round(($priorityCounts['Urgent'] / $totalP) * 100);
                        $highPct = round(($priorityCounts['High'] / $totalP) * 100);
                        $medPct = round(($priorityCounts['Medium'] / $totalP) * 100);
                        $lowPct = round(($priorityCounts['Low'] / $totalP) * 100);
                    @endphp

                    <div class="distribution-bar">
                        <div class="dist-segment" style="width: {{ $urgentPct }}%; background: #dc2626;" title="Urgent: {{ $priorityCounts['Urgent'] }}"></div>
                        <div class="dist-segment" style="width: {{ $highPct }}%; background: #f97316;" title="High: {{ $priorityCounts['High'] }}"></div>
                        <div class="dist-segment" style="width: {{ $medPct }}%; background: #4f46e5;" title="Medium: {{ $priorityCounts['Medium'] }}"></div>
                        <div class="dist-segment" style="width: {{ $lowPct }}%; background: #94a3b8;" title="Low: {{ $priorityCounts['Low'] }}"></div>
                    </div>

                    <div class="dist-legend">
                        <div class="legend-item">
                            <span class="legend-dot" style="background: #dc2626;"></span>
                            Urgent: <strong style="color: var(--dark);">{{ $priorityCounts['Urgent'] }}</strong>
                        </div>
                        <div class="legend-item">
                            <span class="legend-dot" style="background: #f97316;"></span>
                            High: <strong style="color: var(--dark);">{{ $priorityCounts['High'] }}</strong>
                        </div>
                        <div class="legend-item">
                            <span class="legend-dot" style="background: #4f46e5;"></span>
                            Medium: <strong style="color: var(--dark);">{{ $priorityCounts['Medium'] }}</strong>
                        </div>
                        <div class="legend-item">
                            <span class="legend-dot" style="background: #94a3b8;"></span>
                            Low: <strong style="color: var(--dark);">{{ $priorityCounts['Low'] }}</strong>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Team Workload Distribution -->
            <div class="card">
                <div class="card-header">
                    <h3>
                        <svg viewBox="0 0 24 24" width="17" height="17" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="color: var(--primary);">
                            <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path>
                            <circle cx="9" cy="7" r="4"></circle>
                            <path d="M23 21v-2a4 4 0 0 0-3-3.87"></path>
                            <path d="M16 3.13a4 4 0 0 1 0 7.75"></path>
                        </svg>
                        Team Workload
                    </h3>
                    <a href="{{ route('employees.index') }}" class="btn-secondary" style="font-size: 11.5px; padding: 4px 10px;">
                        Manage
                    </a>
                </div>
                <div class="card-body" style="padding: 14px 20px;">
                    <div style="display: flex; flex-direction: column; gap: 12px;">
                        @foreach($teamWorkload->take(5) as $member)
                            <div style="display: flex; align-items: center; justify-content: space-between;">
                                <div class="avatar-group">
                                    <div class="avatar" style="width: 30px; height: 30px; font-size: 11px;">
                                        {{ substr($member->name, 0, 2) }}
                                    </div>
                                    <div>
                                        <div style="font-size: 12.5px; font-weight: 700; color: var(--dark);">{{ $member->name }}</div>
                                        <div style="font-size: 10.5px; color: var(--text-muted);">{{ $member->designation }}</div>
                                    </div>
                                </div>
                                <div style="text-align: right;">
                                    <span class="badge {{ $member->pending_count > 2 ? 'badge-high' : 'badge-low' }}">
                                        {{ $member->pending_count }} Active
                                    </span>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>

        </div>
    </div>

@endsection
