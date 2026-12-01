@extends('layouts.app')

@section('title', 'Team Members & Staff Directory')
@section('header_title', 'Staff & Assignee Directory')

@section('content')

    <div class="card">
        <div class="card-header">
            <h3><i class="bi bi-people-fill text-primary"></i> Registered Team Members</h3>
            <a href="{{ route('employees.create') }}" class="btn-create" style="font-size: 13px; padding: 7px 16px;">
                <i class="bi bi-person-plus-fill"></i> Add Team Member
            </a>
        </div>

        <div class="table-responsive">
            <table class="table">
                <thead>
                    <tr>
                        <th>Code</th>
                        <th>Member Details</th>
                        <th>Department</th>
                        <th>Contact</th>
                        <th>Assigned Workload</th>
                        <th>Status</th>
                        <th style="text-align: right;">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($employees as $emp)
                        <tr>
                            <td>
                                <span class="code-pill">{{ $emp->emp_code }}</span>
                            </td>
                            <td>
                                <div class="avatar-group">
                                    <div class="avatar">
                                        {{ substr($emp->name, 0, 2) }}
                                    </div>
                                    <div class="avatar-info">
                                        <a href="{{ route('employees.show', $emp) }}" style="text-decoration: none; color: inherit; font-weight: 700;">
                                            {{ $emp->name }}
                                        </a>
                                        <div>{{ $emp->designation }}</div>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <span class="category-tag"><i class="bi bi-building"></i> {{ $emp->department }}</span>
                            </td>
                            <td>
                                <div style="font-size: 12.5px; font-weight: 600; color: var(--dark);">{{ $emp->email }}</div>
                                <div style="font-size: 11px; color: var(--text-muted);">{{ $emp->phone ?? 'No phone' }}</div>
                            </td>
                            <td>
                                <div style="display: flex; gap: 6px;">
                                    <span class="badge {{ $emp->active_tasks_count > 0 ? 'badge-high' : 'badge-low' }}" title="Active assigned tasks">
                                        {{ $emp->active_tasks_count }} Active
                                    </span>
                                    <span class="badge badge-completed" title="Completed tasks">
                                        {{ $emp->completed_tasks_count }} Done
                                    </span>
                                </div>
                            </td>
                            <td>
                                @if($emp->status === 'Active')
                                    <span class="badge badge-completed"><i class="bi bi-check-circle"></i> Active</span>
                                @else
                                    <span class="badge badge-cancelled">Inactive</span>
                                @endif
                            </td>
                            <td style="text-align: right;">
                                <div class="btn-action-group" style="justify-content: flex-end;">
                                    <a href="{{ route('employees.show', $emp) }}" class="btn-icon" title="View Assigned Tasks">
                                        <i class="bi bi-folder2-open"></i>
                                    </a>
                                    <a href="{{ route('employees.edit', $emp) }}" class="btn-icon" title="Edit Member">
                                        <i class="bi bi-pencil"></i>
                                    </a>
                                    <form action="{{ route('employees.destroy', $emp) }}" method="POST" style="display: inline;"
                                          onsubmit="return confirm('Remove employee {{ $emp->name }}? All associated task assignments will also be deleted.');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn-icon btn-icon-danger" title="Delete Member">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" style="text-align: center; padding: 40px; color: var(--text-muted);">
                                No employees found.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($employees->hasPages())
            <div class="card-body" style="padding: 16px 24px; border-top: 1px solid var(--border-color);">
                {{ $employees->links() }}
            </div>
        @endif
    </div>

@endsection
