@extends('layouts.app')

@section('title', 'Task Listings & Records')
@section('header_title', 'Task Assignment Records')

@section('styles')
<style>
    .filter-card {
        background: #ffffff;
        border-radius: var(--radius-lg);
        border: 1px solid var(--border-color);
        padding: 18px 22px;
        margin-bottom: 24px;
        box-shadow: var(--shadow-sm);
    }

    .filter-grid {
        display: grid;
        grid-template-columns: 2fr 1.1fr 1fr 1.2fr auto;
        gap: 14px;
        align-items: flex-end;
    }

    @media (max-width: 1024px) {
        .filter-grid {
            grid-template-columns: 1fr 1fr;
        }
    }

    @media (max-width: 600px) {
        .filter-grid {
            grid-template-columns: 1fr;
        }
    }

    .filter-btn-group {
        display: flex;
        gap: 8px;
    }

    .modal-backdrop {
        position: fixed;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: rgba(15, 23, 42, 0.6);
        display: none;
        align-items: center;
        justify-content: center;
        z-index: 1000;
    }

    .modal-box {
        background: #ffffff;
        border-radius: var(--radius-lg);
        max-width: 440px;
        width: 90%;
        padding: 28px;
        box-shadow: var(--shadow-lg);
        text-align: center;
    }

    .modal-icon {
        width: 56px;
        height: 56px;
        border-radius: 50%;
        background: #fef2f2;
        color: #dc2626;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 16px;
    }
</style>
@endsection

@section('content')

    <!-- Filter & Search Toolbar -->
    <div class="filter-card">
        <form action="{{ route('tasks.index') }}" method="GET">
            <div class="filter-grid">
                <div>
                    <label class="form-label">Search Tasks</label>
                    <div style="position: relative;">
                        <input type="text" name="search" value="{{ request('search') }}" 
                               class="form-control" placeholder="Search by title, code or assignee..." 
                               style="padding-left: 36px;">
                        <svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="position: absolute; left: 12px; top: 12px; color: var(--text-muted);">
                            <circle cx="11" cy="11" r="8"></circle>
                            <line x1="21" y1="21" x2="16.65" y2="16.65"></line>
                        </svg>
                    </div>
                </div>

                <div>
                    <label class="form-label">Filter Status</label>
                    <select name="status" class="form-select">
                        <option value="">All Statuses</option>
                        @foreach($statuses as $st)
                            <option value="{{ $st }}" {{ request('status') === $st ? 'selected' : '' }}>{{ $st }}</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="form-label">Priority</label>
                    <select name="priority" class="form-select">
                        <option value="">All Priorities</option>
                        @foreach($priorities as $pr)
                            <option value="{{ $pr }}" {{ request('priority') === $pr ? 'selected' : '' }}>{{ $pr }}</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="form-label">Assignee</label>
                    <select name="employee_id" class="form-select">
                        <option value="">All Assignees</option>
                        @foreach($employees as $emp)
                            <option value="{{ $emp->id }}" {{ request('employee_id') == $emp->id ? 'selected' : '' }}>
                                {{ $emp->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="filter-btn-group">
                    <button type="submit" class="btn-create" style="padding: 10px 16px;">
                        <svg viewBox="0 0 24 24" width="15" height="15" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <polygon points="22 3 2 3 10 12.46 10 19 14 21 14 12.46 22 3"></polygon>
                        </svg>
                        Filter
                    </button>
                    @if(request()->hasAny(['search', 'status', 'priority', 'employee_id', 'sort']))
                        <a href="{{ route('tasks.index') }}" class="btn-secondary" style="padding: 10px 14px;" title="Reset filters">
                            <svg viewBox="0 0 24 24" width="15" height="15" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <polyline points="1 4 1 10 7 10"></polyline>
                                <polyline points="23 20 23 14 17 14"></polyline>
                                <path d="M20.49 9A9 9 0 0 0 5.64 5.64L1 10m22 4l-4.64 4.36A9 9 0 0 1 3.51 15"></path>
                            </svg>
                        </a>
                    @endif
                </div>
            </div>
        </form>
    </div>

    <!-- Task Listings Table Card -->
    <div class="card">
        <div class="card-header">
            <h3>
                <svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="color: var(--primary);">
                    <line x1="8" y1="6" x2="21" y2="6"></line>
                    <line x1="8" y1="12" x2="21" y2="12"></line>
                    <line x1="8" y1="18" x2="21" y2="18"></line>
                    <line x1="3" y1="6" x2="3.01" y2="6"></line>
                    <line x1="3" y1="12" x2="3.01" y2="12"></line>
                    <line x1="3" y1="18" x2="3.01" y2="18"></line>
                </svg>
                All Task Assignments 
                <span style="font-size: 13px; font-weight: 500; color: var(--text-muted); margin-left: 6px;">
                    ({{ $tasks->total() }} records found)
                </span>
            </h3>

            <div style="display: flex; gap: 10px; align-items: center;">
                <span style="font-size: 12px; color: var(--text-muted); font-weight: 600;">Sort By:</span>
                <a href="{{ request()->fullUrlWithQuery(['sort' => 'due_date', 'direction' => request('direction') === 'asc' ? 'desc' : 'asc']) }}" 
                   class="btn-secondary" style="font-size: 12px; padding: 5px 10px;">
                    Due Date &uarr;&darr;
                </a>
                <a href="{{ route('tasks.create') }}" class="btn-create" style="font-size: 12.5px; padding: 6px 14px;">
                    <svg viewBox="0 0 24 24" width="14" height="14" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                        <line x1="12" y1="5" x2="12" y2="19"></line>
                        <line x1="5" y1="12" x2="19" y2="12"></line>
                    </svg>
                    New Task
                </a>
            </div>
        </div>

        <div class="table-responsive">
            <table class="table">
                <thead>
                    <tr>
                        <th>Code</th>
                        <th>Task Details</th>
                        <th>Assigned Staff</th>
                        <th>Priority</th>
                        <th>Status</th>
                        <th>Deadline</th>
                        <th>Progress</th>
                        <th style="text-align: right; min-width: 120px;">CRUD Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($tasks as $task)
                        @php
                            $isOverdue = $task->status !== 'Completed' && $task->due_date < now()->toDateString();
                        @endphp
                        <tr>
                            <td>
                                <span class="code-pill">{{ $task->task_code }}</span>
                            </td>
                            <td style="max-width: 280px;">
                                <a href="{{ route('tasks.show', $task) }}" style="text-decoration: none; font-weight: 700; color: var(--dark); display: block; margin-bottom: 2px;">
                                    {{ $task->title }}
                                </a>
                                <div style="display: flex; gap: 6px; align-items: center;">
                                    <span class="category-tag">{{ $task->category }}</span>
                                    <span style="font-size: 11px; color: var(--text-muted);">
                                        {{ $task->estimated_hours }}h effort
                                    </span>
                                </div>
                            </td>
                            <td>
                                <div class="avatar-group">
                                    <div class="avatar" style="width: 30px; height: 30px; font-size: 11px;">
                                        {{ substr($task->employee->name, 0, 2) }}
                                    </div>
                                    <div class="avatar-info">
                                        <a href="{{ route('employees.show', $task->employee) }}" style="text-decoration: none; color: inherit; font-size: 13px; font-weight: 600;">
                                            {{ $task->employee->name }}
                                        </a>
                                        <div style="font-size: 10.5px; color: var(--text-muted);">{{ $task->employee->designation }}</div>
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
                                <div style="font-size: 12.5px; font-weight: 700; {{ $isOverdue ? 'color: #dc2626;' : '' }}">
                                    {{ $task->due_date->format('M d, Y') }}
                                </div>
                                @if($isOverdue)
                                    <span style="font-size: 10.5px; font-weight: 700; color: #dc2626; text-transform: uppercase;">
                                        Overdue
                                    </span>
                                @else
                                    <span style="font-size: 11px; color: var(--text-muted);">
                                        {{ $task->due_date->diffForHumans() }}
                                    </span>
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
                                    <a href="{{ route('tasks.show', $task) }}" class="btn-icon" title="View Dossier">
                                        <svg viewBox="0 0 24 24" width="15" height="15" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                            <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path>
                                            <circle cx="12" cy="12" r="3"></circle>
                                        </svg>
                                    </a>
                                    <a href="{{ route('tasks.edit', $task) }}" class="btn-icon" title="Edit Assignment">
                                        <svg viewBox="0 0 24 24" width="14" height="14" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                            <path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"></path>
                                            <path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"></path>
                                        </svg>
                                    </a>
                                    <button type="button" class="btn-icon btn-icon-danger" 
                                            onclick="openDeleteModal('{{ $task->task_code }}', '{{ route('tasks.destroy', $task) }}')" 
                                            title="Delete Task">
                                        <svg viewBox="0 0 24 24" width="14" height="14" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                            <polyline points="3 6 5 6 21 6"></polyline>
                                            <path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"></path>
                                        </svg>
                                    </button>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" style="text-align: center; padding: 48px 20px; color: var(--text-muted);">
                                <h4 style="font-size: 15px; font-weight: 700; color: var(--dark); margin-bottom: 6px;">No Tasks Found</h4>
                                <p style="font-size: 13px;">No assignments match your search or filter criteria. Try clearing filters.</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($tasks->hasPages())
            <div class="card-body" style="padding: 16px 24px; border-top: 1px solid var(--border-color);">
                {{ $tasks->links() }}
            </div>
        @endif
    </div>

    <!-- Delete Confirmation Modal -->
    <div id="deleteModal" class="modal-backdrop">
        <div class="modal-box">
            <div class="modal-icon">
                <svg viewBox="0 0 24 24" width="28" height="28" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <polyline points="3 6 5 6 21 6"></polyline>
                    <path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"></path>
                </svg>
            </div>
            <h3 style="font-size: 18px; font-weight: 700; color: var(--dark); margin-bottom: 8px;">Delete Task Assignment</h3>
            <p style="font-size: 13.5px; color: var(--text-muted); margin-bottom: 24px;">
                Are you sure you want to permanently delete task <strong id="modalTaskCode" style="color: var(--dark);"></strong>? This action cannot be undone.
            </p>
            <form id="deleteForm" method="POST" action="">
                @csrf
                @method('DELETE')
                <div style="display: flex; gap: 12px; justify-content: center;">
                    <button type="button" class="btn-secondary" onclick="closeDeleteModal()">Cancel</button>
                    <button type="submit" class="btn-create" style="background: linear-gradient(135deg, #dc2626 0%, #b91c1c 100%);">
                        Confirm Delete
                    </button>
                </div>
            </form>
        </div>
    </div>

@endsection

@section('scripts')
<script>
    function openDeleteModal(taskCode, actionUrl) {
        document.getElementById('modalTaskCode').textContent = taskCode;
        document.getElementById('deleteForm').action = actionUrl;
        document.getElementById('deleteModal').style.display = 'flex';
    }

    function closeDeleteModal() {
        document.getElementById('deleteModal').style.display = 'none';
    }

    window.onclick = function(event) {
        var modal = document.getElementById('deleteModal');
        if (event.target == modal) {
            closeDeleteModal();
        }
    }
</script>
@endsection
