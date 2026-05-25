@extends('layouts.app')

@section('title', 'Add Personnel')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1>Add Personnel</h1>
        <a href="{{ route('personnel.index') }}" class="btn btn-secondary">
            <i class="bi bi-arrow-left"></i> Back to Personnel
        </a>
    </div>

    <div class="row">
        <div class="col-lg-8">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">Personnel Information</h5>
                </div>
                <div class="card-body">
                    <form method="POST" action="{{ route('personnel.store') }}">
                        @csrf
                        <div class="row g-3">
                            <!-- Employee Information -->
                            <div class="col-12">
                                <h6 class="text-primary mb-3">Employee Information</h6>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">Employee ID <span class="text-danger">*</span></label>
                                <input type="text" name="employee_id" class="form-control @error('employee_id') is-invalid @enderror" 
                                       value="{{ old('employee_id') }}" required>
                                @error('employee_id')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">First Name <span class="text-danger">*</span></label>
                                <input type="text" name="first_name" class="form-control @error('first_name') is-invalid @enderror" 
                                       value="{{ old('first_name') }}" required>
                                @error('first_name')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">Last Name <span class="text-danger">*</span></label>
                                <input type="text" name="last_name" class="form-control @error('last_name') is-invalid @enderror" 
                                       value="{{ old('last_name') }}" required>
                                @error('last_name')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">Middle Name</label>
                                <input type="text" name="middle_name" class="form-control" value="{{ old('middle_name') }}">
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">Division <span class="text-danger">*</span></label>
                                <input type="text" name="division" class="form-control @error('division') is-invalid @enderror" 
                                       value="{{ old('division') }}" required>
                                @error('division')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">Position <span class="text-danger">*</span></label>
                                <input type="text" name="position" class="form-control @error('position') is-invalid @enderror" 
                                       value="{{ old('position') }}" required>
                                @error('position')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Contact Information -->
                            <div class="col-12">
                                <h6 class="text-primary mb-3 mt-4">Contact Information</h6>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Email <span class="text-danger">*</span></label>
                                <input type="email" name="email" class="form-control @error('email') is-invalid @enderror" 
                                       value="{{ old('email') }}" required>
                                @error('email')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Phone</label>
                                <input type="tel" name="phone" class="form-control @error('phone') is-invalid @enderror" 
                                       value="{{ old('phone') }}">
                                @error('phone')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-12">
                                <label class="form-label">Address</label>
                                <textarea name="address" class="form-control" rows="2">{{ old('address') }}</textarea>
                            </div>

                            <!-- Employment Information -->
                            <div class="col-12">
                                <h6 class="text-primary mb-3 mt-4">Employment Information</h6>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">Date Hired</label>
                                <input type="date" name="date_hired" class="form-control @error('date_hired') is-invalid @enderror" 
                                       value="{{ old('date_hired') }}">
                                @error('date_hired')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">Status <span class="text-danger">*</span></label>
                                <select name="status" class="form-select @error('status') is-invalid @enderror" required>
                                    <option value="active" {{ old('status') == 'active' ? 'selected' : '' }}>Active</option>
                                    <option value="inactive" {{ old('status') == 'inactive' ? 'selected' : '' }}>Inactive</option>
                                    <option value="terminated" {{ old('status') == 'terminated' ? 'selected' : '' }}>Terminated</option>
                                </select>
                                @error('status')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- User Account -->
                            <div class="col-12">
                                <h6 class="text-primary mb-3 mt-4">User Account</h6>
                            </div>
                            <div class="col-md-6">
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" name="create_user_account" id="createUserAccount" value="1">
                                    <label class="form-check-label" for="createUserAccount">
                                        Create user account for this personnel
                                    </label>
                                </div>
                            </div>
                            <div class="col-md-6" id="passwordField" style="display: none;">
                                <label class="form-label">Password <span class="text-danger">*</span></label>
                                <input type="password" name="password" class="form-control @error('password') is-invalid @enderror">
                                @error('password')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-6" id="passwordConfirmField" style="display: none;">
                                <label class="form-label">Confirm Password <span class="text-danger">*</span></label>
                                <input type="password" name="password_confirmation" class="form-control">
                            </div>

                            <!-- Submit Buttons -->
                            <div class="col-12">
                                <hr>
                                <div class="d-flex justify-content-end gap-2">
                                    <a href="{{ route('personnel.index') }}" class="btn btn-secondary">
                                        <i class="bi bi-x-circle"></i> Cancel
                                    </a>
                                    <button type="submit" class="btn btn-primary">
                                        <i class="bi bi-check-circle"></i> Save Personnel
                                    </button>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <!-- Help Sidebar -->
        <div class="col-lg-4">
            <div class="card">
                <div class="card-header">
                    <h6 class="mb-0"><i class="bi bi-info-circle"></i> Help</h6>
                </div>
                <div class="card-body">
                    <h6>Employee ID Format</h6>
                    <p class="text-muted small">Use a consistent format like EMP001, EMP002, etc.</p>

                    <h6>User Account</h6>
                    <p class="text-muted small">If you create a user account, the personnel will be able to:
                        <ul class="small mt-2">
                            <li>View their assigned items</li>
                            <li>Submit requests for equipment/supplies</li>
                            <li>Track their request status</li>
                        </ul>
                    </p>

                    <h6>Required Fields</h6>
                    <p class="text-muted small">Fields marked with <span class="text-danger">*</span> are required.</p>
                </div>
            </div>
        </div>
    </div>
</div>

@section('scripts')
<script>
    document.getElementById('createUserAccount').addEventListener('change', function() {
        const passwordField = document.getElementById('passwordField');
        const passwordConfirmField = document.getElementById('passwordConfirmField');
        
        if (this.checked) {
            passwordField.style.display = 'block';
            passwordConfirmField.style.display = 'block';
        } else {
            passwordField.style.display = 'none';
            passwordConfirmField.style.display = 'none';
        }
    });
</script>
@endsection
@endsection
