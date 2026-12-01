@extends('layouts.app')

@section('title', 'Edit Task ' . $task->task_code)
@section('header_title', 'Modify Task Assignment: ' . $task->task_code)

@section('content')

<div style="max-width: 860px; margin: 0 auto;">
    
    <div style="margin-bottom: 20px;">
        <a href="{{ route('tasks.show', $task) }}" class="btn-secondary" style="font-size: 13px; padding: 7px 14px;">
            <i class="bi bi-arrow-left"></i> Back to Task Dossier
        </a>
    </div>

    <div class="card">
        <div class="card-header">
            <h3><i class="bi bi-pencil-square text-primary"></i> Edit Task Assignment ({{ $task->task_code }})</h3>
            <span class="code-pill">{{ $task->task_code }}</span>
        </div>

        <div class="card-body">
            <form action="{{ route('tasks.update', $task) }}" method="POST">
                @csrf
                @method('PUT')

                <!-- Title -->
                <div class="form-group">
                    <label class="form-label">
                        Task Title <span class="required">*</span>
                    </label>
                    <input type="text" name="title" value="{{ old('title', $task->title) }}" 
                           class="form-control @error('title') is-invalid @enderror" required>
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
                            @foreach($employees as $emp)
                                <option value="{{ $emp->id }}" {{ old('employee_id', $task->employee_id) == $emp->id ? 'selected' : '' }}>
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
                                <option value="{{ $cat }}" {{ old('category', $task->category) == $cat ? 'selected' : '' }}>{{ $cat }}</option>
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
                                <option value="{{ $pri }}" {{ old('priority', $task->priority) == $pri ? 'selected' : '' }}>{{ $pri }}</option>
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
                        <input type="date" name="due_date" value="{{ old('due_date', $task->due_date->format('Y-m-d')) }}" 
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
                        <input type="number" name="estimated_hours" value="{{ old('estimated_hours', $task->estimated_hours) }}" min="1" max="500"
                               class="form-control @error('estimated_hours') is-invalid @enderror">
                        @error('estimated_hours')
                            <div class="invalid-feedback">
                                <i class="bi bi-exclamation-circle-fill"></i> {{ $message }}
                            </div>
                        @enderror
                    </div>
                </div>

                <!-- 3 Column Row: Status, Progress %, Assigned By -->
                <div style="display: grid; grid-template-columns: 1fr 1fr 1.2fr; gap: 20px;">
                    <div class="form-group">
                        <label class="form-label">
                            Current Status <span class="required">*</span>
                        </label>
                        <select name="status" class="form-select @error('status') is-invalid @enderror" required>
                            @foreach($statuses as $st)
                                <option value="{{ $st }}" {{ old('status', $task->status) == $st ? 'selected' : '' }}>{{ $st }}</option>
                            @endforeach
                        </select>
                        @error('status')
                            <div class="invalid-feedback">
                                <i class="bi bi-exclamation-circle-fill"></i> {{ $message }}
                            </div>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label class="form-label">
                            Progress Percentage (%)
                        </label>
                        <input type="number" name="progress_percent" value="{{ old('progress_percent', $task->progress_percent) }}" min="0" max="100"
                               class="form-control @error('progress_percent') is-invalid @enderror">
                        @error('progress_percent')
                            <div class="invalid-feedback">
                                <i class="bi bi-exclamation-circle-fill"></i> {{ $message }}
                            </div>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label class="form-label">
                            Assigned By <span class="required">*</span>
                        </label>
                        <input type="text" name="assigned_by" value="{{ old('assigned_by', $task->assigned_by) }}" 
                               class="form-control @error('assigned_by') is-invalid @enderror" required>
                        @error('assigned_by')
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
                              class="form-control @error('description') is-invalid @enderror" required>{{ old('description', $task->description) }}</textarea>
                    @error('description')
                        <div class="invalid-feedback">
                            <i class="bi bi-exclamation-circle-fill"></i> {{ $message }}
                        </div>
                    @enderror
                </div>

                <!-- Completion Notes -->
                <div class="form-group">
                    <label class="form-label">
                        Completion Remarks / Status Notes (Optional)
                    </label>
                    <textarea name="completion_notes" rows="3" 
                              class="form-control @error('completion_notes') is-invalid @enderror" 
                              placeholder="Notes on milestone delivery, links to pull requests, or completion verification...">{{ old('completion_notes', $task->completion_notes) }}</textarea>
                    @error('completion_notes')
                        <div class="invalid-feedback">
                            <i class="bi bi-exclamation-circle-fill"></i> {{ $message }}
                        </div>
                    @enderror
                </div>

                <!-- Action Buttons -->
                <div style="display: flex; gap: 14px; justify-content: flex-end; padding-top: 16px; border-top: 1px solid var(--border-color);">
                    <a href="{{ route('tasks.show', $task) }}" class="btn-secondary">
                        Cancel
                    </a>
                    <button type="submit" class="btn-create">
                        <i class="bi bi-save2-fill"></i> Update Task Assignment
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

@endsection
