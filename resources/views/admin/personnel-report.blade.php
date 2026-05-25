@extends('layouts.app')

@section('title', 'Personnel Report')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1>Personnel Report</h1>
        <a href="{{ route('admin.personnel-report', array_merge(request()->all(), ['export' => 'pdf'])) }}" class="btn btn-outline-danger">
            <i class="bi bi-file-earmark-pdf"></i> Export PDF
        </a>
    </div>

    <!-- Filters -->
    <div class="card mb-4">
        <div class="card-body">
            <form method="GET" action="{{ route('admin.personnel-report') }}">
                    <div class="row g-3">
                        <div class="col-md-3">
                            <select name="employee_type" class="form-select">
                                <option value="">All Types</option>
                                <option value="regular" {{ request('employee_type') == 'regular' ? 'selected' : '' }}>Regular</option>
                                <option value="contractual" {{ request('employee_type') == 'contractual' ? 'selected' : '' }}>Contractual</option>
                            </select>
                        </div>
                        <div class="col-md-3">
                            <select name="status" class="form-select">
                                <option value="">All Status</option>
                                <option value="active" {{ request('status') == 'active' ? 'selected' : '' }}>Active</option>
                                <option value="inactive" {{ request('status') == 'inactive' ? 'selected' : '' }}>Inactive</option>
                                <option value="terminated" {{ request('status') == 'terminated' ? 'selected' : '' }}>Terminated</option>
                            </select>
                        </div>
                    <div class="col-md-2">
                        <button type="submit" class="btn btn-outline-primary w-100">
                            <i class="bi bi-search"></i> Filter
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <!-- Summary -->
    <div class="row mb-4">
        <div class="col-md-4">
            <div class="card stat-card h-100">
                <div class="card-body">
                    <div class="text-uppercase mb-1">Total Personnel</div>
                    <div class="h3 mb-0 font-weight-bold">{{ $personnel->total() }}</div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card stat-card success h-100">
                <div class="card-body">
                    <div class="text-uppercase mb-1">Active</div>
                    <div class="h3 mb-0 font-weight-bold">{{ $personnel->where('status', 'active')->count() }}</div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card stat-card warning h-100">
                <div class="card-body">
                    <div class="text-uppercase mb-1">Inactive</div>
                    <div class="h3 mb-0 font-weight-bold">{{ $personnel->where('status', 'inactive')->count() }}</div>
                </div>
            </div>
        </div>
    </div>

    <!-- Personnel Table -->
    <div class="card">
        <div class="card-header">
            <h5 class="mb-0">Personnel List</h5>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover datatable">
                    <thead>
                        <tr>
                            <th>Employee ID</th>
                            <th>Name</th>
                            <th>Type</th>
                            <th>Division</th>
                            <th>Position</th>
                            <th>Email</th>
                            <th>Phone</th>
                            <th>Date Hired</th>
                            <th>Status</th>
                            <th>Equipment</th>
                            <th>Supplies</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($personnel as $person)
                            <tr>
                                <td><span class="badge bg-secondary">{{ $person->employee_id }}</span></td>
                                <td>
                                    <div class="fw-bold">{{ $person->full_name }}</div>
                                </td>
                                <td><span class="badge bg-{{ $person->employee_type === 'regular' ? 'primary' : 'info' }}">{{ ucfirst($person->employee_type) }}</span></td>
                                <td>{{ $person->division }}</td>
                                <td>{{ $person->position }}</td>
                                <td>{{ $person->email }}</td>
                                <td>{{ $person->phone ?? 'N/A' }}</td>
                                <td>{{ $person->date_hired?->format('M d, Y') ?? 'N/A' }}</td>
                                <td>
                                    <span class="badge bg-{{ $person->status === 'active' ? 'success' : ($person->status === 'inactive' ? 'warning' : 'danger') }}">
                                        {{ ucfirst($person->status) }}
                                    </span>
                                </td>
                                <td><span class="badge bg-info">{{ $person->assigned_equipment_count }}</span></td>
                                <td><span class="badge bg-success">{{ $person->assigned_supplies_count }}</span></td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            
            <div class="d-flex justify-content-between align-items-center mt-3">
                <div class="text-muted">
                    Showing {{ $personnel->firstItem() ?? 0 }} to {{ $personnel->lastItem() ?? 0 }} of {{ $personnel->total() }} entries
                </div>
                {{ $personnel->links() }}
            </div>
        </div>
    </div>
</div>
@endsection
