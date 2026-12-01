@extends('layouts.app')

@section('title', $employee->name . ' - Member Profile')
@section('header_title', 'Employee Dossier: ' . $employee->name)

@section('content')

<div style="margin-bottom: 20px; display: flex; justify-content: space-between; align-items: center;">
    <a href="{{ route('employees.index') }}" class="btn-secondary" style="font-size: 13px; padding: 7px 14px;">
        <i class="bi bi-arrow-left"></i> Back to Team Directory
    </a>

    <div class="btn-action-group">
        <a href="{{ route('tasks.create') }}?employee_id={{ $employee->id }}" class="btn-create" style="font-size: 13px; padding: 8px 16px;">
            <i class="bi bi-plus-lg"></i> Assign Task to {{ explode(' ', $employee->name)[0] }}
        </a>
        <a href="{{ route('employees.edit', $employee) }}" class="btn-secondary" style="font-size: 13px; padding: 8px 14px;">
            <i class="bi bi-pencil"></i> Edit Profile
        </a>
    </div>
</div>

<!-- Employee Header Card -->
<div class="card" style="margin-bottom: 24px;">
    <div class="card-body">
        <div style="display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 20px;">
            <div style="display: flex; align-items: center; gap: 18px;">
                <div class="avatar" style="width: 72px; height: 72px; font-size: 26px; box-shadow: 0 4px 14px rgba(79,70,229,0.25);">
                    {{ substr($employee->name, 0, 2) }}
                </div>
                <div>
                    <div style="display: flex; align-items: center; gap: 8px;">
                        <h2 style="font-size: 22px; font-weight: 800; color: var(--dark);">{{ $employee->name }}</h2>
                        <span class="code-pill">{{ $employee->emp_code }}</span>
                    </div>
                    <div style="font-size: 14px; font-weight: 600; color: var(--text-muted); margin-top: 2px;">
                        {{ $employee->designation }} &bull; <span style="color: var(--primary);">{{ $employee->department }}</span>
                    </div>
                </div>
            </div>

            <div style="display: flex; gap: 24px;">
                <div>
                    <div style="font-size: 11px; text-transform: uppercase; color: var(--text-muted); font-weight: 700;">Email</div>
                    <div style="font-size: 13px; font-weight: 600; color: var(--dark);">{{ $employee->email }}</div>
                </div>
                <div>
                    <div style="font-size: 11px; text-transform: uppercase; color: var(--text-muted); font-weight: 700;">Phone</div>
                    <div style="font-size: 13px; font-weight: 600; color: var(--dark);">{{ $employee->phone ?? 'Not provided' }}</div>
                </div>
                <div>
                    <div style="font-size: 11px; text-transform: uppercase; color: var(--text-muted); font-weight: 700;">Status</div>
                    @if($employee->status === 'Active')
                        <span class="badge badge-completed"><i class="bi bi-check-circle"></i> Active</span>
                    @else
                        <span class="badge badge-cancelled">Inactive</span>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Assigned Tasks by this employee -->
<div class="card">
    <div class="card-header">
        <h3>
            <i class="bi bi-list-check text-primary"></i> 
            Tasks Assigned to {{ $employee->name }}
            <span style="font-size: 13px; font-weight: 500; color: var(--text-muted); margin-left: 6px;">
                ({{ $employee->tasks->count() }} total tasks)
            </span>
        </h3>
    </div>

    <div class="table-responsive">
        <table class="table">
            <thead>
                <tr>
                    <th>Code</th>
                    <th>Title & Category</th>
                    <th>Priority</th>
                    <th>Status</th>
                    <th>Deadline</th>
                    <th>Progress</th>
                    <th style="text-align: right;">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($employee->tasks as $t)
                    <tr>
                        <td>
                            <span class="code-pill">{{ $t->task_code }}</span>
                        </td>
                        <td>
                            <a href="{{ route('tasks.show', $t) }}" style="text-decoration: none; font-weight: 700; color: var(--dark);">
                                {{ $t->title }}
                            </a>
                            <div><span class="category-tag">{{ $t->category }}</span></div>
                        </td>
                        <td>
                            @if($t->priority === 'Urgent')
                                <span class="badge badge-urgent">Urgent</span>
                            @elseif($t->priority === 'High')
                                <span class="badge badge-high">High</span>
                            @elseif($t->priority === 'Medium')
                                <span class="badge badge-medium">Medium</span>
                            @else
                                <span class="badge badge-low">Low</span>
                            @endif
                        </td>
                        <td>
                            @if($t->status === 'Completed')
                                <span class="badge badge-completed">Completed</span>
                            @elseif($t->status === 'In Progress')
                                <span class="badge badge-in-progress">In Progress</span>
                            @elseif($t->status === 'Under Review')
                                <span class="badge badge-under-review">Under Review</span>
                            @else
                                <span class="badge badge-pending">Pending</span>
                            @endif
                        </td>
                        <td>
                            <div style="font-size: 13px; font-weight: 600;">{{ $t->due_date->format('M d, Y') }}</div>
                        </td>
                        <td>
                            <div class="progress-wrapper">
                                <div class="progress-bar">
                                    <div class="progress-fill" style="width: {{ $t->progress_percent }}%;"></div>
                                </div>
                                <span class="progress-text">{{ $t->progress_percent }}%</span>
                            </div>
                        </td>
                        <td style="text-align: right;">
                            <div class="btn-action-group" style="justify-content: flex-end;">
                                <a href="{{ route('tasks.show', $t) }}" class="btn-icon" title="View"><i class="bi bi-eye"></i></a>
                                <a href="{{ route('tasks.edit', $t) }}" class="btn-icon" title="Edit"><i class="bi bi-pencil"></i></a>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" style="text-align: center; padding: 36px; color: var(--text-muted);">
                            No tasks currently assigned to this employee.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

@endsection
