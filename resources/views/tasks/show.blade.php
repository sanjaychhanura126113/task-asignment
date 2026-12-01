@extends('layouts.app')

@section('title', $task->task_code . ' - ' . $task->title)
@section('header_title', 'Task Dossier: ' . $task->task_code)

@section('styles')
<style>
    .dossier-layout {
        display: grid;
        grid-template-columns: 2.2fr 1fr;
        gap: 24px;
    }

    @media (max-width: 992px) {
        .dossier-layout {
            grid-template-columns: 1fr;
        }
    }

    .info-list {
        display: flex;
        flex-direction: column;
        gap: 14px;
    }

    .info-item {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding-bottom: 12px;
        border-bottom: 1px solid var(--border-color);
        font-size: 13px;
    }

    .info-item:last-child {
        border-bottom: none;
        padding-bottom: 0;
    }

    .info-label {
        color: var(--text-muted);
        font-weight: 600;
    }

    .info-val {
        color: var(--dark);
        font-weight: 700;
    }
</style>
@endsection

@section('content')

<div style="margin-bottom: 20px; display: flex; justify-content: space-between; align-items: center;">
    <a href="{{ route('tasks.index') }}" class="btn-secondary" style="font-size: 13px; padding: 7px 14px;">
        <i class="bi bi-arrow-left"></i> Back to Task Listings
    </a>

    <div class="btn-action-group">
        <a href="{{ route('tasks.edit', $task) }}" class="btn-create" style="font-size: 13px; padding: 8px 16px;">
            <i class="bi bi-pencil-square"></i> Edit Task
        </a>
        <button type="button" class="btn-secondary" style="color: var(--danger); border-color: #fecaca;"
                onclick="document.getElementById('deleteForm').submit();">
            <i class="bi bi-trash"></i> Delete
        </button>
        <form id="deleteForm" method="POST" action="{{ route('tasks.destroy', $task) }}" style="display: none;"
              onsubmit="return confirm('Are you sure you want to delete this task?');">
            @csrf
            @method('DELETE')
        </form>
    </div>
</div>

<div class="dossier-layout">
    
    <!-- Left Column: Main Task Dossier -->
    <div style="display: flex; flex-direction: column; gap: 24px;">
        
        <!-- Task Header & Description Card -->
        <div class="card">
            <div class="card-header" style="background: #fbfcfe;">
                <div>
                    <div style="display: flex; gap: 8px; align-items: center; margin-bottom: 6px;">
                        <span class="code-pill">{{ $task->task_code }}</span>
                        <span class="category-tag">{{ $task->category }}</span>
                        @if($task->priority === 'Urgent')
                            <span class="badge badge-urgent"><i class="bi bi-lightning-fill"></i> Urgent</span>
                        @elseif($task->priority === 'High')
                            <span class="badge badge-high"><i class="bi bi-arrow-up"></i> High</span>
                        @elseif($task->priority === 'Medium')
                            <span class="badge badge-medium">Medium</span>
                        @else
                            <span class="badge badge-low">Low</span>
                        @endif
                    </div>
                    <h2 style="font-size: 20px; font-weight: 800; color: var(--dark); line-height: 1.3;">
                        {{ $task->title }}
                    </h2>
                </div>

                <div>
                    @if($task->status === 'Completed')
                        <span class="badge badge-completed" style="font-size: 13px; padding: 6px 14px;">
                            <i class="bi bi-check-circle-fill"></i> Completed
                        </span>
                    @elseif($task->status === 'In Progress')
                        <span class="badge badge-in-progress" style="font-size: 13px; padding: 6px 14px;">
                            <i class="bi bi-arrow-repeat"></i> In Progress
                        </span>
                    @elseif($task->status === 'Under Review')
                        <span class="badge badge-under-review" style="font-size: 13px; padding: 6px 14px;">
                            <i class="bi bi-search"></i> Under Review
                        </span>
                    @elseif($task->status === 'Cancelled')
                        <span class="badge badge-cancelled" style="font-size: 13px; padding: 6px 14px;">Cancelled</span>
                    @else
                        <span class="badge badge-pending" style="font-size: 13px; padding: 6px 14px;">
                            <i class="bi bi-hourglass-split"></i> Pending
                        </span>
                    @endif
                </div>
            </div>

            <div class="card-body">
                <h4 style="font-size: 13px; font-weight: 700; color: var(--text-muted); text-transform: uppercase; margin-bottom: 10px; letter-spacing: 0.5px;">
                    Task Description & Objectives
                </h4>
                <div style="font-size: 14.5px; line-height: 1.7; color: var(--text-main); white-space: pre-line; background: #f8fafc; padding: 18px; border-radius: var(--radius-md); border: 1px solid var(--border-color);">
                    {{ $task->description }}
                </div>

                @if($task->completion_notes)
                    <div style="margin-top: 20px;">
                        <h4 style="font-size: 13px; font-weight: 700; color: #065f46; text-transform: uppercase; margin-bottom: 8px; letter-spacing: 0.5px;">
                            <i class="bi bi-check2-all"></i> Completion Remarks / Outcome Notes
                        </h4>
                        <div style="font-size: 13.5px; line-height: 1.6; color: #065f46; background: #ecfdf5; padding: 14px 18px; border-radius: var(--radius-md); border: 1px solid #a7f3d0;">
                            {{ $task->completion_notes }}
                        </div>
                    </div>
                @endif
            </div>
        </div>

        <!-- Progress & Quick Status Update Card -->
        <div class="card">
            <div class="card-header">
                <h3><i class="bi bi-sliders text-primary"></i> Live Progress & Quick Status Update</h3>
                <span style="font-weight: 700; font-size: 14px; color: var(--primary);">{{ $task->progress_percent }}% Completed</span>
            </div>
            <div class="card-body">
                <div class="progress-bar" style="height: 10px; margin-bottom: 24px;">
                    <div class="progress-fill" style="width: {{ $task->progress_percent }}%;"></div>
                </div>

                <form action="{{ route('tasks.update-status', $task) }}" method="POST">
                    @csrf
                    @method('PATCH')

                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 16px; margin-bottom: 16px;">
                        <div>
                            <label class="form-label" style="font-size: 12px;">Change Status</label>
                            <select name="status" class="form-select">
                                @foreach($statuses as $st)
                                    <option value="{{ $st }}" {{ $task->status === $st ? 'selected' : '' }}>{{ $st }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div>
                            <label class="form-label" style="font-size: 12px;">Update Progress (%)</label>
                            <input type="number" name="progress_percent" value="{{ $task->progress_percent }}" min="0" max="100" class="form-control">
                        </div>
                    </div>

                    <div class="form-group">
                        <label class="form-label" style="font-size: 12px;">Add/Update Status Remarks (Optional)</label>
                        <input type="text" name="completion_notes" value="{{ $task->completion_notes }}" class="form-control" placeholder="Brief note on milestone progress...">
                    </div>

                    <div style="text-align: right;">
                        <button type="submit" class="btn-create" style="padding: 8px 16px; font-size: 13px;">
                            <i class="bi bi-arrow-repeat"></i> Update Status
                        </button>
                    </div>
                </form>
            </div>
        </div>

    </div>

    <!-- Right Column: Assignee Profile & Metadata -->
    <div style="display: flex; flex-direction: column; gap: 24px;">
        
        <!-- Assignee Card -->
        <div class="card">
            <div class="card-header">
                <h3><i class="bi bi-person-badge-fill text-primary"></i> Assigned Team Member</h3>
            </div>
            <div class="card-body" style="text-align: center;">
                <div class="avatar" style="width: 64px; height: 64px; font-size: 24px; margin: 0 auto 12px; box-shadow: 0 4px 12px rgba(99,102,241,0.25);">
                    {{ substr($task->employee->name, 0, 2) }}
                </div>
                <h3 style="font-size: 16px; font-weight: 800; color: var(--dark); margin-bottom: 4px;">
                    {{ $task->employee->name }}
                </h3>
                <p style="font-size: 12.5px; color: var(--text-muted); margin-bottom: 8px;">
                    {{ $task->employee->designation }}
                </p>
                <span class="badge badge-medium" style="margin-bottom: 20px;">
                    <i class="bi bi-building"></i> {{ $task->employee->department }}
                </span>

                <div class="info-list" style="text-align: left; background: #f8fafc; padding: 14px; border-radius: var(--radius-md); border: 1px solid var(--border-color);">
                    <div class="info-item">
                        <span class="info-label">Staff Code:</span>
                        <span class="code-pill">{{ $task->employee->emp_code }}</span>
                    </div>
                    <div class="info-item">
                        <span class="info-label">Email:</span>
                        <span class="info-val" style="font-size: 12px;">{{ $task->employee->email }}</span>
                    </div>
                    <div class="info-item">
                        <span class="info-label">Phone:</span>
                        <span class="info-val">{{ $task->employee->phone ?? 'N/A' }}</span>
                    </div>
                </div>

                <div style="margin-top: 16px;">
                    <a href="{{ route('employees.show', $task->employee) }}" class="btn-secondary" style="width: 100%; justify-content: center; font-size: 12.5px;">
                        <i class="bi bi-person-lines-fill"></i> View Member Dossier
                    </a>
                </div>
            </div>
        </div>

        <!-- Task Metadata Card -->
        <div class="card">
            <div class="card-header">
                <h3><i class="bi bi-info-circle-fill text-primary"></i> Assignment Details</h3>
            </div>
            <div class="card-body">
                <div class="info-list">
                    <div class="info-item">
                        <span class="info-label">Supervisor (Assigned By):</span>
                        <span class="info-val">{{ $task->assigned_by }}</span>
                    </div>
                    <div class="info-item">
                        <span class="info-label">Created At:</span>
                        <span class="info-val">{{ $task->created_at->format('M d, Y h:i A') }}</span>
                    </div>
                    <div class="info-item">
                        <span class="info-label">Target Due Date:</span>
                        <span class="info-val" style="{{ $task->status !== 'Completed' && $task->due_date < now() ? 'color: #dc2626;' : '' }}">
                            {{ $task->due_date->format('M d, Y') }}
                        </span>
                    </div>
                    <div class="info-item">
                        <span class="info-label">Estimated Effort:</span>
                        <span class="info-val">{{ $task->estimated_hours }} Hours</span>
                    </div>
                    @if($task->completed_at)
                        <div class="info-item">
                            <span class="info-label">Completed Date:</span>
                            <span class="info-val" style="color: #059669;">{{ $task->completed_at->format('M d, Y') }}</span>
                        </div>
                    @endif
                </div>
            </div>
        </div>

    </div>

</div>

@endsection
