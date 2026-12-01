@extends('layouts.app')

@section('title', 'Add Team Member')
@section('header_title', 'Register New Team Member')

@section('content')

<div style="max-width: 720px; margin: 0 auto;">
    <div style="margin-bottom: 20px;">
        <a href="{{ route('employees.index') }}" class="btn-secondary" style="font-size: 13px; padding: 7px 14px;">
            <i class="bi bi-arrow-left"></i> Back to Team Directory
        </a>
    </div>

    <div class="card">
        <div class="card-header">
            <h3><i class="bi bi-person-plus-fill text-primary"></i> New Employee / Staff Profile</h3>
        </div>

        <div class="card-body">
            <form action="{{ route('employees.store') }}" method="POST">
                @csrf

                <div class="form-group">
                    <label class="form-label">Full Name <span class="required">*</span></label>
                    <input type="text" name="name" value="{{ old('name') }}" class="form-control @error('name') is-invalid @enderror" placeholder="e.g. Rahul Sharma" required>
                    @error('name')
                        <div class="invalid-feedback"><i class="bi bi-exclamation-circle-fill"></i> {{ $message }}</div>
                    @enderror
                </div>

                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px;">
                    <div class="form-group">
                        <label class="form-label">Email Address <span class="required">*</span></label>
                        <input type="email" name="email" value="{{ old('email') }}" class="form-control @error('email') is-invalid @enderror" placeholder="rahul@company.com" required>
                        @error('email')
                            <div class="invalid-feedback"><i class="bi bi-exclamation-circle-fill"></i> {{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label class="form-label">Phone Number</label>
                        <input type="text" name="phone" value="{{ old('phone') }}" class="form-control @error('phone') is-invalid @enderror" placeholder="+91 98765 43210">
                        @error('phone')
                            <div class="invalid-feedback"><i class="bi bi-exclamation-circle-fill"></i> {{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px;">
                    <div class="form-group">
                        <label class="form-label">Department <span class="required">*</span></label>
                        <select name="department" class="form-select @error('department') is-invalid @enderror" required>
                            @foreach($departments as $dept)
                                <option value="{{ $dept }}" {{ old('department') == $dept ? 'selected' : '' }}>{{ $dept }}</option>
                            @endforeach
                        </select>
                        @error('department')
                            <div class="invalid-feedback"><i class="bi bi-exclamation-circle-fill"></i> {{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label class="form-label">Job Title / Designation <span class="required">*</span></label>
                        <input type="text" name="designation" value="{{ old('designation') }}" class="form-control @error('designation') is-invalid @enderror" placeholder="e.g. Senior Software Engineer" required>
                        @error('designation')
                            <div class="invalid-feedback"><i class="bi bi-exclamation-circle-fill"></i> {{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="form-group">
                    <label class="form-label">Account Status <span class="required">*</span></label>
                    <select name="status" class="form-select @error('status') is-invalid @enderror" required>
                        <option value="Active" {{ old('status', 'Active') == 'Active' ? 'selected' : '' }}>Active (Available for Assignment)</option>
                        <option value="Inactive" {{ old('status') == 'Inactive' ? 'selected' : '' }}>Inactive</option>
                    </select>
                    @error('status')
                        <div class="invalid-feedback"><i class="bi bi-exclamation-circle-fill"></i> {{ $message }}</div>
                    @enderror
                </div>

                <div style="display: flex; gap: 14px; justify-content: flex-end; padding-top: 16px; border-top: 1px solid var(--border-color);">
                    <a href="{{ route('employees.index') }}" class="btn-secondary">Cancel</a>
                    <button type="submit" class="btn-create">
                        <i class="bi bi-person-check-fill"></i> Save Member Profile
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

@endsection
