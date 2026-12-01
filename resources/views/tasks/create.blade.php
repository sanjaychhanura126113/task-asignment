@extends('layouts.app')

@section('title', 'Assign New Task')
@section('header_title', 'Task Assignment Form')

@section('content')

<div style="max-width: 860px; margin: 0 auto;">
    
    <div style="margin-bottom: 20px;">
        <a href="{{ route('tasks.index') }}" class="btn-secondary" style="font-size: 13px; padding: 7px 14px;">
            <i class="bi bi-arrow-left"></i> Back to Task Listings
        </a>
    </div>

    <div class="card">
        <div class="card-header">
            <h3><i class="bi bi-clipboard-plus-fill text-primary"></i> Assign New Task</h3>
            <span style="font-size: 12px; color: var(--text-muted);">All fields with <span class="required" style="color: var(--danger);">*</span> are required</span>
        </div>

        <div class="card-body">
            <form action="{{ route('tasks.store') }}" method="POST">
                @csrf

                <!-- Title -->
                <div class="form-group">
                    <label class="form-label">
                        Task Title <span class="required">*</span>
                    </label>
                    <input type="text" name="title" value="{{ old('title') }}" 
                           class="form-control @error('title') is-invalid @enderror" 
                           placeholder="e.g., Implement OAuth2 Authentication & Role Middleware" required>
                    @error('title')
                        <div class="invalid-feedback">
                            <i class="bi bi-exclamation-circle-fill"></i> {{ $message }}
                        </div>
                    @enderror
                </div>

                <!-- 2 Column Row: Assignee & Category -->
                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px;">
                    <div class="form-group">
                        <label class="form-label">
                            Assign To Employee / Team Member <span class="required">*</span>
                        </label>
                        <select name="employee_id" class="form-select @error('employee_id') is-invalid @enderror" required>
                            <option value="">-- Choose Assignee --</option>
                            @foreach($employees as $emp)
                                <option value="{{ $emp->id }}" {{ old('employee_id') == $emp->id ? 'selected' : '' }}>
                                    {{ $emp->name }} ({{ $emp->department }} - {{ $emp->designation }})
                                </option>
                            @endforeach
                        </select>
                        @error('employee_id')
                            <div class="invalid-feedback">
                                <i class="bi bi-exclamation-circle-fill"></i> {{ $message }}
                            </div>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label class="form-label">
                            Category / Domain <span class="required">*</span>
                        </label>
                        <select name="category" class="form-select @error('category') is-invalid @enderror" required>
                            @foreach($categories as $cat)
                                <option value="{{ $cat }}" {{ old('category') == $cat ? 'selected' : '' }}>{{ $cat }}</option>
                            @endforeach
                        </select>
                        @error('category')
                            <div class="invalid-feedback">
                                <i class="bi bi-exclamation-circle-fill"></i> {{ $message }}
                            </div>
                        @enderror
                    </div>
                </div>

                <!-- 3 Column Row: Priority, Due Date, Estimated Hours -->
                <div style="display: grid; grid-template-columns: 1fr 1fr 1fr; gap: 20px;">
                    <div class="form-group">
                        <label class="form-label">
                            Priority Level <span class="required">*</span>
                        </label>
                        <select name="priority" class="form-select @error('priority') is-invalid @enderror" required>
                            @foreach($priorities as $pri)
                                <option value="{{ $pri }}" {{ old('priority', 'Medium') == $pri ? 'selected' : '' }}>{{ $pri }}</option>
                            @endforeach
                        </select>
                        @error('priority')
                            <div class="invalid-feedback">
                                <i class="bi bi-exclamation-circle-fill"></i> {{ $message }}
                            </div>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label class="form-label">
                            Target Deadline (Due Date) <span class="required">*</span>
                        </label>
                        <input type="date" name="due_date" value="{{ old('due_date', date('Y-m-d', strtotime('+3 days'))) }}" 
                               class="form-control @error('due_date') is-invalid @enderror" required>
                        @error('due_date')
                            <div class="invalid-feedback">
                                <i class="bi bi-exclamation-circle-fill"></i> {{ $message }}
                            </div>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label class="form-label">
                            Estimated Effort (Hours)
                        </label>
                        <input type="number" name="estimated_hours" value="{{ old('estimated_hours', 8) }}" min="1" max="500"
                               class="form-control @error('estimated_hours') is-invalid @enderror">
                        @error('estimated_hours')
                            <div class="invalid-feedback">
                                <i class="bi bi-exclamation-circle-fill"></i> {{ $message }}
                            </div>
                        @enderror
                    </div>
                </div>

                <!-- 2 Column Row: Assigned By & Initial Status -->
                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px;">
                    <div class="form-group">
                        <label class="form-label">
                            Assigned By (Supervisor/Manager) <span class="required">*</span>
                        </label>
                        <input type="text" name="assigned_by" value="{{ old('assigned_by', 'Project Manager') }}" 
                               class="form-control @error('assigned_by') is-invalid @enderror" required>
                        @error('assigned_by')
                            <div class="invalid-feedback">
                                <i class="bi bi-exclamation-circle-fill"></i> {{ $message }}
                            </div>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label class="form-label">
                            Initial Status <span class="required">*</span>
                        </label>
                        <select name="status" class="form-select @error('status') is-invalid @enderror" required>
                            <option value="Pending" {{ old('status') == 'Pending' ? 'selected' : '' }}>Pending</option>
                            <option value="In Progress" {{ old('status') == 'In Progress' ? 'selected' : '' }}>In Progress</option>
                            <option value="Under Review" {{ old('status') == 'Under Review' ? 'selected' : '' }}>Under Review</option>
                            <option value="Completed" {{ old('status') == 'Completed' ? 'selected' : '' }}>Completed</option>
                        </select>
                        @error('status')
                            <div class="invalid-feedback">
                                <i class="bi bi-exclamation-circle-fill"></i> {{ $message }}
                            </div>
                        @enderror
                    </div>
                </div>

                <!-- Description -->
                <div class="form-group">
                    <label class="form-label">
                        Detailed Task Specification & Requirements <span class="required">*</span>
                    </label>
                    <textarea name="description" rows="5" 
                              class="form-control @error('description') is-invalid @enderror" 
                              placeholder="Detail the deliverables, acceptance criteria, documentation links, and specific requirements for the assignee..." required>{{ old('description') }}</textarea>
                    @error('description')
                        <div class="invalid-feedback">
                            <i class="bi bi-exclamation-circle-fill"></i> {{ $message }}
                        </div>
                    @enderror
                </div>

                <!-- Submit / Cancel Action Buttons -->
                <div style="display: flex; gap: 14px; justify-content: flex-end; padding-top: 16px; border-top: 1px solid var(--border-color);">
                    <a href="{{ route('tasks.index') }}" class="btn-secondary">
                        Cancel
                    </a>
                    <button type="submit" class="btn-create">
                        <i class="bi bi-send-check-fill"></i> Assign Task Now
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

@endsection
