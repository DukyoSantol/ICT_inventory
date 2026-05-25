@extends('layouts.app')

@section('title', 'Edit Personnel - ' . $personnel->full_name)

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1>Edit Personnel</h1>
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
                    <form method="POST" action="{{ route('personnel.update', $personnel) }}">
                        @csrf
                        @method('PUT')
                        <div class="row g-3">
                            <div class="col-12">
                                <h6 class="text-primary mb-3">Employee Information</h6>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">Employee ID <span class="text-danger">*</span></label>
                                <input type="text" name="employee_id" class="form-control @error('employee_id') is-invalid @enderror" 
                                       value="{{ old('employee_id', $personnel->employee_id) }}" required>
                                @error('employee_id')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">First Name <span class="text-danger">*</span></label>
                                <input type="text" name="first_name" class="form-control @error('first_name') is-invalid @enderror" 
                                       value="{{ old('first_name', $personnel->first_name) }}" required>
                                @error('first_name')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">Last Name <span class="text-danger">*</span></label>
                                <input type="text" name="last_name" class="form-control @error('last_name') is-invalid @enderror" 
                                       value="{{ old('last_name', $personnel->last_name) }}" required>
                                @error('last_name')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">Middle Name</label>
                                <input type="text" name="middle_name" class="form-control" value="{{ old('middle_name', $personnel->middle_name) }}">
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">Division <span class="text-danger">*</span></label>
                                <input type="text" name="division" class="form-control @error('division') is-invalid @enderror" 
                                       value="{{ old('division', $personnel->division) }}" required>
                                @error('division')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">Position <span class="text-danger">*</span></label>
                                <input type="text" name="position" class="form-control @error('position') is-invalid @enderror" 
                                       value="{{ old('position', $personnel->position) }}" required>
                                @error('position')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-12">
                                <h6 class="text-primary mb-3 mt-4">Contact Information</h6>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Email <span class="text-danger">*</span></label>
                                <input type="email" name="email" class="form-control @error('email') is-invalid @enderror" 
                                       value="{{ old('email', $personnel->email) }}" required>
                                @error('email')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Phone</label>
                                <input type="tel" name="phone" class="form-control @error('phone') is-invalid @enderror" 
                                       value="{{ old('phone', $personnel->phone) }}">
                                @error('phone')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-12">
                                <label class="form-label">Address</label>
                                <textarea name="address" class="form-control" rows="2">{{ old('address', $personnel->address) }}</textarea>
                            </div>

                            <div class="col-12">
                                <h6 class="text-primary mb-3 mt-4">Employment Information</h6>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">Date Hired</label>
                                <input type="date" name="date_hired" class="form-control @error('date_hired') is-invalid @enderror" 
                                       value="{{ old('date_hired', $personnel->date_hired?->format('Y-m-d')) }}">
                                @error('date_hired')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">Status <span class="text-danger">*</span></label>
                                <select name="status" class="form-select @error('status') is-invalid @enderror" required>
                                    <option value="active" {{ old('status', $personnel->status) === 'active' ? 'selected' : '' }}>Active</option>
                                    <option value="inactive" {{ old('status', $personnel->status) === 'inactive' ? 'selected' : '' }}>Inactive</option>
                                    <option value="terminated" {{ old('status', $personnel->status) === 'terminated' ? 'selected' : '' }}>Terminated</option>
                                </select>
                                @error('status')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-12">
                                <hr>
                                <div class="d-flex justify-content-end gap-2">
                                    <a href="{{ route('personnel.index') }}" class="btn btn-secondary">
                                        <i class="bi bi-x-circle"></i> Cancel
                                    </a>
                                    <button type="submit" class="btn btn-primary">
                                        <i class="bi bi-check-circle"></i> Update Personnel
                                    </button>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="card">
                <div class="card-header">
                    <h6 class="mb-0"><i class="bi bi-info-circle"></i> Personnel Summary</h6>
                </div>
                <div class="card-body">
                    <table class="table table-borderless">
                        <tr>
                            <td class="text-muted">Equipment Assigned:</td>
                            <td><span class="badge bg-info">{{ $personnel->assigned_equipment_count }}</span></td>
                        </tr>
                        <tr>
                            <td class="text-muted">Supplies Assigned:</td>
                            <td><span class="badge bg-success">{{ $personnel->assigned_supplies_count }}</span></td>
                        </tr>
                        <tr>
                            <td class="text-muted">User Account:</td>
                            <td>
                                @if($personnel->user)
                                    <span class="badge bg-{{ $personnel->user->is_active ? 'success' : 'warning' }}">
                                        {{ $personnel->user->is_active ? 'Active' : 'Inactive' }}
                                    </span>
                                @else
                                    <span class="badge bg-secondary">None</span>
                                @endif
                            </td>
                        </tr>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
